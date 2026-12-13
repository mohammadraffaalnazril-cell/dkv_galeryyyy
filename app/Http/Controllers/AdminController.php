<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Work;
use App\Services\CloudinaryService;
use App\Services\SimpleXlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = Cache::remember('admin_stats', now()->addMinutes(2), function () {
            $workStats = Work::selectRaw('COUNT(*) as total')
                ->selectRaw("SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published")
                ->selectRaw("SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft")
                ->first();

            return [
                'total_works' => (int) $workStats->total,
                'published_works' => (int) $workStats->published,
                'draft_works' => (int) $workStats->draft,
                'total_siswa' => User::where('role', 'siswa')->count(),
                'total_categories' => Category::count(),
            ];
        });

        $recentWorks = Work::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $topWorks = Work::published()
            ->with(['user', 'category'])
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $uploadCountsByDay = Work::query()
            ->selectRaw('DATE(created_at) as upload_date, COUNT(*) as upload_total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupByRaw('DATE(created_at)')
            ->pluck('upload_total', 'upload_date');

        $weekdayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $uploadsByDay = collect(range(6, 0))->map(function (int $daysAgo) use ($uploadCountsByDay, $weekdayNames): array {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $weekdayNames[$date->dayOfWeek],
                'date' => $date->format('d/m'),
                'total' => (int) $uploadCountsByDay->get($date->toDateString(), 0),
            ];
        });

        $maxUploadCount = max(1, (int) $uploadsByDay->max('total'));
        $uploadsByDay = $uploadsByDay->map(function (array $day) use ($maxUploadCount): array {
            $day['percentage'] = $day['total'] > 0
                ? max(6, (int) round($day['total'] / $maxUploadCount * 100))
                : 0;

            return $day;
        });

        return view('admin.dashboard', compact('stats', 'recentWorks', 'topWorks', 'uploadsByDay'));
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

        $works = $query->latest()->get();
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

    public function showCategory($id)
    {
        $category = Category::withCount('works')->findOrFail($id);
        $works = Work::with(['user', 'category'])
            ->where('category_id', $category->id)
            ->latest()
            ->get();

        return view('admin.categories.show', compact('category', 'works'));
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

        $users = $query->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function exportUsers(Request $request, SimpleXlsxExporter $exporter)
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

        $users = $query->latest()->get();

        $headers = [
            'No',
            'Nama Lengkap',
            'Username',
            'Email',
            'Role',
            'Sekolah',
            'Jumlah Karya',
            'Tanggal Daftar',
        ];

        $rows = [];
        foreach ($users as $index => $user) {
            $rows[] = [
                $index + 1,
                $user->nama_lengkap,
                $user->username,
                $user->email,
                ucfirst($user->role),
                $user->sekolah ?? '-',
                (int) $user->works_count,
                $user->created_at ? $user->created_at->format('d/m/Y H:i') : '-',
            ];
        }

        $label = $request->role === 'siswa' ? 'data-siswa' : 'data-pengguna';
        $sheetName = $request->role === 'siswa' ? 'Data Siswa' : 'Data Pengguna';
        $filename = $label . '-' . now()->format('Y-m-d') . '.xlsx';
        $tempPath = $exporter->createTempFile($headers, $rows, $sheetName);

        return response()->download(
            $tempPath,
            $filename,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        )->deleteFileAfterSend(true);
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
        $user = User::with('works.images')->findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $cloudinary = app(CloudinaryService::class);

        foreach ($user->works as $work) {
            $cloudinary->delete($work->file_karya);
            if ($work->thumbnail !== $work->file_karya) {
                $cloudinary->delete($work->thumbnail);
            }
            foreach ($work->images as $image) {
                $cloudinary->delete($image->image_path);
            }
        }

        if ($user->foto_profil) {
            $cloudinary->delete($user->foto_profil);
        }

        $user->delete();
        Cache::forget('admin_stats');

        return back()->with('success', "Pengguna {$user->nama_lengkap} berhasil dihapus.");
    }
}
