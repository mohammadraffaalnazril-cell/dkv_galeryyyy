<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Work;
use App\Models\Category;
use App\Models\Tag;
use App\Models\WorkImage;
use App\Models\WorkView;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class WorkController extends Controller
{
    protected CloudinaryService $cloudinary;

    public function __construct(CloudinaryService $cloudinary)
    {
        $this->cloudinary = $cloudinary;
    }

    public function index(Request $request)
    {
        $query = Work::published()->with(['user', 'category']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    })
                    ->orWhereHas('tags', function ($t) use ($search) {
                        $t->where('nama_tag', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('tag')) {
            $tagName = $request->tag;
            $query->whereHas('tags', function ($t) use ($tagName) {
                $t->where('nama_tag', $tagName);
            });
        }

        $this->applySort($query, $request->get('sort', 'terbaru'));

        $works = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('works.index', compact('works', 'categories'));
    }

    public function show($id)
    {
        $work = Work::with(['user', 'category', 'tags', 'images'])
            ->withCount('comments')
            ->findOrFail($id);

        if ($work->status !== 'published') {
            if (! Auth::check() || (Auth::id() !== $work->user_id && Auth::user()->role !== 'admin')) {
                abort(403, 'Karya ini masih berstatus draft dan tidak dapat diakses.');
            }
        }

        // Track view once per session to avoid inflating counts on refresh.
        $viewed = session('viewed_works', []);
        if (! in_array($work->id, $viewed, true)) {
            WorkView::create([
                'work_id'   => $work->id,
                'user_id'   => Auth::id(),
                'viewed_at' => now(),
            ]);
            $work->increment('views_count');
            $viewed[] = $work->id;
            session(['viewed_works' => $viewed]);
        }

        $userLiked = Auth::check() ? $work->likes()->where('user_id', Auth::id())->exists() : false;
        $userBookmarked = Auth::check() ? Bookmark::where('user_id', Auth::id())->where('work_id', $work->id)->exists() : false;
        $comments = $work->comments()->with('user')->latest()->paginate(10);

        $relatedWorks = Work::published()
            ->where('category_id', $work->category_id)
            ->where('id', '!=', $work->id)
            ->with(['user', 'category'])
            ->orderByDesc('views_count')
            ->take(3)
            ->get();

        return view('works.show', compact('work', 'userLiked', 'userBookmarked', 'relatedWorks', 'comments'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('works.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file_karya'     => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'judul'          => 'required|string|min:4|max:150',
            'deskripsi'      => 'required|string|min:15',
            'category_id'    => 'required|exists:categories,id',
            'tags'           => 'nullable|string',
            'images'         => 'nullable|array|max:6',
            'images.*'       => 'image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $file = $request->file('file_karya');
        $filePath = $this->cloudinary->upload($file, 'works');
        $thumbPath = $this->cloudinary->createLocalThumbnail($file) ?? $filePath;

        $work = Work::create([
            'user_id'     => Auth::id(),
            'category_id' => $request->category_id,
            'judul'       => $request->judul,
            'deskripsi'   => $request->deskripsi,
            'file_karya'  => $filePath,
            'thumbnail'   => $thumbPath,
            'status'      => $request->has('draft') ? 'draft' : 'published',
        ]);

        $this->syncTags($work, $request->input('tags'));
        $this->storeExtraImages($work, $request);

        return redirect()->route('works.my')->with('success', 'Karya berhasil diunggah!');
    }

    public function myWorks(Request $request)
    {
        $query = Work::where('user_id', Auth::id())->with('category');
        $myStats = Work::where('user_id', Auth::id())
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(likes_count), 0) as likes')
            ->selectRaw('COALESCE(SUM(views_count), 0) as views')
            ->first();

        $myWorksCount = (int) $myStats->total;
        $myTotalLikes = (int) $myStats->likes;
        $myTotalViews = (int) $myStats->views;

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $this->applySort($query, $request->get('sort', 'terbaru'));

        $works = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('works.my', compact(
            'works',
            'categories',
            'myWorksCount',
            'myTotalLikes',
            'myTotalViews'
        ));
    }

    public function edit($id)
    {
        $work = Work::with(['tags', 'images'])->findOrFail($id);
        $this->authorizeOwnerOrAdmin($work);
        $categories = Category::all();
        return view('works.edit', compact('work', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $work = Work::with('images')->findOrFail($id);
        $this->authorizeOwnerOrAdmin($work);

        $request->validate([
            'file_karya'     => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'judul'          => 'required|string|min:4|max:150',
            'deskripsi'      => 'required|string|min:15',
            'category_id'    => 'required|exists:categories,id',
            'tags'           => 'nullable|string',
            'images'         => 'nullable|array|max:6',
            'images.*'       => 'image|mimes:jpg,jpeg,png|max:5120',
            'delete_images'  => 'nullable|array',
            'delete_images.*'=> 'integer',
        ]);

        if ($request->hasFile('file_karya')) {
            $this->cloudinary->delete($work->file_karya);
            if ($work->thumbnail !== $work->file_karya) {
                $this->cloudinary->delete($work->thumbnail);
            }
            $file = $request->file('file_karya');
            $filePath = $this->cloudinary->upload($file, 'works');
            $work->file_karya = $filePath;
            $work->thumbnail = $this->cloudinary->createLocalThumbnail($file) ?? $filePath;
        }

        $work->judul = $request->judul;
        $work->deskripsi = $request->deskripsi;
        $work->category_id = $request->category_id;
        $work->status = $request->has('draft') ? 'draft' : 'published';
        $work->save();

        $this->syncTags($work, $request->input('tags'));
        $this->deleteExtraImages($work, $request->input('delete_images', []));
        $this->storeExtraImages($work, $request);

        $redirectRoute = (Auth::user()->role === 'admin' && Auth::id() !== $work->user_id)
            ? 'admin.works.index'
            : 'works.my';

        return redirect()->route($redirectRoute)->with('success', 'Karya berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $work = Work::with('images')->findOrFail($id);
        $this->authorizeOwnerOrAdmin($work);
        $isAdminManagingOther = Auth::user()->role === 'admin' && Auth::id() !== $work->user_id;

        $this->deleteWorkFiles($work);
        $work->delete();

        $redirectRoute = $isAdminManagingOther ? 'admin.works.index' : 'works.my';
        return redirect()->route($redirectRoute)->with('success', 'Karya berhasil dihapus!');
    }

    public function download($id)
    {
        $work = Work::findOrFail($id);

        if ($work->status !== 'published' && (! Auth::check() || (Auth::id() !== $work->user_id && Auth::user()->role !== 'admin'))) {
            abort(403, 'Karya draft tidak dapat diunduh.');
        }

        $work->increment('downloads_count');

        $path = $work->file_karya;

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'sample_')) {
            return redirect(media_url($path));
        }

        if (! Storage::disk('public')->exists($path)) {
            abort(404, 'File karya tidak ditemukan.');
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'jpg';
        $filename = str($work->judul)->slug() . '.' . $extension;

        return Storage::disk('public')->download($path, $filename);
    }

    protected function authorizeOwnerOrAdmin(Work $work): void
    {
        if (Auth::id() !== $work->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk mengelola karya ini.');
        }
    }

    protected function applySort($query, string $sort): void
    {
        match ($sort) {
            'terpopuler' => $query->orderByDesc('likes_count')->latest(),
            'terbanyak'  => $query->orderByDesc('views_count')->latest(),
            default      => $query->latest(),
        };
    }

    protected function syncTags(Work $work, ?string $tags): void
    {
        if (blank($tags)) {
            $work->tags()->detach();
            return;
        }

        $tagNames = array_map('trim', explode(',', $tags));
        $tagIds = [];
        foreach ($tagNames as $name) {
            if ($name !== '') {
                $tag = Tag::firstOrCreate(['nama_tag' => mb_substr($name, 0, 50)]);
                $tagIds[] = $tag->id;
            }
        }

        $work->tags()->sync($tagIds);
    }

    protected function storeExtraImages(Work $work, Request $request): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $startOrder = (int) $work->images()->max('urutan') + 1;

        foreach ($request->file('images') as $index => $image) {
            $path = $this->cloudinary->upload($image, 'works');
            WorkImage::create([
                'work_id'    => $work->id,
                'image_path' => $path,
                'urutan'     => $startOrder + $index,
            ]);
        }
    }

    protected function deleteExtraImages(Work $work, array $imageIds): void
    {
        if (empty($imageIds)) {
            return;
        }

        $images = $work->images()->whereIn('id', $imageIds)->get();
        foreach ($images as $image) {
            $this->cloudinary->delete($image->image_path);
            $image->delete();
        }
    }

    protected function deleteWorkFiles(Work $work): void
    {
        $this->cloudinary->delete($work->file_karya);
        if ($work->thumbnail !== $work->file_karya) {
            $this->cloudinary->delete($work->thumbnail);
        }

        foreach ($work->images as $image) {
            $this->cloudinary->delete($image->image_path);
        }
    }
}
