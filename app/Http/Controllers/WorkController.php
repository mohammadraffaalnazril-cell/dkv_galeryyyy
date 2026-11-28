<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Models\Category;
use App\Models\Tag;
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
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $works = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('works.index', compact('works', 'categories'));
    }

    public function show($id)
    {
        $work = Work::with(['user', 'category', 'tags', 'images'])->findOrFail($id);

        if ($work->status !== 'published') {
            if (!Auth::check() || (Auth::id() !== $work->user_id && Auth::user()->role !== 'admin')) {
                abort(403, 'Karya ini masih berstatus draft dan tidak dapat diakses.');
            }
        }

        // Track view
        WorkView::create([
            'work_id' => $work->id,
            'user_id' => Auth::id(),
            'viewed_at' => now(),
        ]);
        $work->increment('views_count');

        $userLiked = Auth::check() ? $work->likes()->where('user_id', Auth::id())->exists() : false;

        return view('works.show', compact('work', 'userLiked'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('works.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file_karya' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'judul' => 'required|string|min:4|max:150',
            'deskripsi' => 'required|string|min:15',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|string',
        ]);

        $filePath = $this->cloudinary->upload($request->file('file_karya'), 'works');

        $work = Work::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_karya' => $filePath,
            'thumbnail' => $filePath,
            'status' => $request->has('draft') ? 'draft' : 'published',
        ]);

        // Handle tags
        if ($request->filled('tags')) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            $tagIds = [];
            foreach ($tagNames as $name) {
                if (!empty($name)) {
                    $tag = Tag::firstOrCreate(['nama_tag' => $name]);
                    $tagIds[] = $tag->id;
                }
            }
            $work->tags()->sync($tagIds);
        }

        return redirect()->route('works.my')->with('success', 'Karya berhasil diunggah!');
    }

    public function myWorks(Request $request)
    {
        $query = Work::where('user_id', Auth::id())->with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $sort = $request->get('sort', 'terbaru');
        if ($sort === 'terpopuler') {
            $query->orderByDesc('likes_count');
        } else {
            $query->latest();
        }

        $works = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('works.my', compact('works', 'categories'));
    }

    public function edit($id)
    {
        $work = Work::with('tags')->findOrFail($id);
        $this->authorizeOwnerOrAdmin($work);
        $categories = Category::all();
        return view('works.edit', compact('work', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $work = Work::findOrFail($id);
        $this->authorizeOwnerOrAdmin($work);

        $request->validate([
            'file_karya' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'judul' => 'required|string|min:4|max:150',
            'deskripsi' => 'required|string|min:15',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|string',
        ]);

        if ($request->hasFile('file_karya')) {
            $this->cloudinary->delete($work->file_karya);
            $filePath = $this->cloudinary->upload($request->file('file_karya'), 'works');
            $work->file_karya = $filePath;
            $work->thumbnail = $filePath;
        }

        $work->judul = $request->judul;
        $work->deskripsi = $request->deskripsi;
        $work->category_id = $request->category_id;
        $work->status = $request->has('draft') ? 'draft' : 'published';
        $work->save();

        if ($request->filled('tags')) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            $tagIds = [];
            foreach ($tagNames as $name) {
                if (!empty($name)) {
                    $tag = Tag::firstOrCreate(['nama_tag' => $name]);
                    $tagIds[] = $tag->id;
                }
            }
            $work->tags()->sync($tagIds);
        } else {
            $work->tags()->detach();
        }

        $redirectRoute = (Auth::user()->role === 'admin' && Auth::id() !== $work->user_id)
            ? 'admin.works.index'
            : 'works.my';

        return redirect()->route($redirectRoute)->with('success', 'Karya berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $work = Work::findOrFail($id);
        $this->authorizeOwnerOrAdmin($work);
        $isAdminManagingOther = Auth::user()->role === 'admin' && Auth::id() !== $work->user_id;

        $this->cloudinary->delete($work->file_karya);
        $work->delete();

        $redirectRoute = $isAdminManagingOther ? 'admin.works.index' : 'works.my';
        return redirect()->route($redirectRoute)->with('success', 'Karya berhasil dihapus!');
    }

    public function download($id)
    {
        $work = Work::findOrFail($id);

        if ($work->status !== 'published' && Auth::id() !== $work->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Karya draft tidak dapat diunduh.');
        }

        $work->increment('downloads_count');
        // For Cloudinary URLs, download directly
        return redirect($work->file_karya);
    }

    protected function authorizeOwnerOrAdmin(Work $work): void
    {
        if (Auth::id() !== $work->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk mengelola karya ini.');
        }
    }
}
