<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Like;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_works'     => Work::count(),
            'published_works' => Work::published()->count(),
            'draft_works'     => Work::where('status', 'draft')->count(),
            'featured_works'  => Work::featured()->count(),
            'total_users'     => User::count(),
            'total_siswa'     => User::where('role', 'siswa')->count(),
            'total_admin'     => User::where('role', 'admin')->count(),
            'total_categories'=> Category::count(),
            'total_likes'     => Like::count(),
            'total_views'     => WorkView::count(),
            'total_downloads' => Work::sum('downloads_count'),
        ];

        $recentWorks = Work::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $topWorks = Work::published()
            ->with(['user', 'category'])
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentWorks', 'topWorks'));
    }

    public function works(Request $request)
    {
        $query = Work::with(['user', 'category']);

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('featured')) {
            $query->where('is_featured', $request->featured === '1');
        }

        $works = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.works.index', compact('works', 'categories'));
    }

    public function toggleFeatured($id)
    {
        $work = Work::findOrFail($id);
        $work->is_featured = !$work->is_featured;
        $work->save();

        $message = $work->is_featured
            ? "Karya \"{$work->judul}\" ditandai sebagai Karya Pilihan."
            : "Karya \"{$work->judul}\" dihapus dari Karya Pilihan.";

        return back()->with('success', $message);
    }

    public function toggleStatus($id)
    {
        $work = Work::findOrFail($id);
        $work->status = $work->status === 'published' ? 'draft' : 'published';
        $work->save();

        return back()->with('success', "Status karya \"{$work->judul}\" diubah menjadi {$work->status}.");
    }

    public function categories()
    {
        $categories = Category::withCount('works')->orderBy('nama_category')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'nama_category' => 'required|string|max:100|unique:categories,nama_category',
        ]);

        Category::create([
            'nama_category' => $request->nama_category,
            'slug'          => Str::slug($request->nama_category),
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'nama_category' => 'required|string|max:100|unique:categories,nama_category,' . $category->id,
        ]);

        $category->update([
            'nama_category' => $request->nama_category,
            'slug'          => Str::slug($request->nama_category),
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory($id)
    {
        $category = Category::withCount('works')->findOrFail($id);

        if ($category->works_count > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki karya terkait.');
        }

        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function users(Request $request)
    {
        $query = User::withCount('works');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function updateUserRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $request->validate([
            'role' => 'required|in:admin,siswa',
        ]);

        $user->role = $request->role;
        $user->save();

        return back()->with('success', "Role pengguna {$user->nama_lengkap} diperbarui menjadi {$user->role}.");
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return back()->with('success', "Pengguna {$user->nama_lengkap} berhasil dihapus.");
    }
}
