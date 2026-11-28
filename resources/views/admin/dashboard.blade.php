@extends('layouts.app', ['title' => 'Dashboard Admin - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <span class="badge bg-indigo-subtle text-primary border rounded-pill mb-2 px-3 py-1">Panel Administrator</span>
            <h1 class="fw-bold text-dark mb-1" style="font-size: 2.1rem; color: #1e1b4b;">
                Dashboard Admin
            </h1>
            <p class="text-secondary mb-0" style="font-size: 0.98rem;">
                Kelola seluruh karya, kategori, pengguna, dan pantau statistik DKV Gallery.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.works.index') }}" class="btn btn-purple-outline btn-sm px-3 py-2">
                <i class="bi bi-collection me-1"></i> Kelola Karya
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-purple-outline btn-sm px-3 py-2">
                <i class="bi bi-tags me-1"></i> Kelola Kategori
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-purple btn-sm px-3 py-2">
                <i class="bi bi-people me-1"></i> Kelola Pengguna
            </a>
        </div>
    </div>

    <!-- Website-Wide Statistics -->
    <div class="row g-3 mb-5">
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #4f46e5; width: 54px; height: 54px;">
                    <i class="bi bi-images fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Total Karya</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $stats['total_works'] }}</h3>
                    <small class="text-muted">{{ $stats['published_works'] }} Terbit · {{ $stats['draft_works'] }} Draft</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #7c3aed; width: 54px; height: 54px;">
                    <i class="bi bi-star-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Karya Pilihan</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $stats['featured_works'] }}</h3>
                    <small class="text-muted">{{ $stats['total_categories'] }} Kategori</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #06b6d4; width: 54px; height: 54px;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Total Pengguna</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $stats['total_users'] }}</h3>
                    <small class="text-muted">{{ $stats['total_siswa'] }} Siswa · {{ $stats['total_admin'] }} Admin</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #ec4899; width: 54px; height: 54px;">
                    <i class="bi bi-bar-chart-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Interaksi Total</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $stats['total_views'] }}</h3>
                    <small class="text-muted">{{ $stats['total_likes'] }} Suka · {{ $stats['total_downloads'] }} Unduh</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Works -->
        <div class="col-12 col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm bg-white p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">Karya Terbaru</h5>
                    <a href="{{ route('admin.works.index') }}" class="text-decoration-none small fw-semibold text-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="small">Judul</th>
                                <th class="small">Kreator</th>
                                <th class="small">Status</th>
                                <th class="small text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentWorks as $work)
                                <tr>
                                    <td class="fw-semibold text-dark text-truncate" style="max-width: 180px;">{{ $work->judul }}</td>
                                    <td class="text-secondary small">{{ $work->user->nama_lengkap ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $work->status === 'published' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ ucfirst($work->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('works.show', $work->id) }}" class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada karya.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Works -->
        <div class="col-12 col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm bg-white p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">Karya Terpopuler</h5>
                    <a href="{{ route('admin.works.index') }}" class="text-decoration-none small fw-semibold text-primary">Atur Pilihan</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="small">Judul</th>
                                <th class="small">Views</th>
                                <th class="small">Likes</th>
                                <th class="small text-end">Pilihan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topWorks as $work)
                                <tr>
                                    <td class="fw-semibold text-dark text-truncate" style="max-width: 180px;">{{ $work->judul }}</td>
                                    <td class="text-secondary small">{{ $work->views_count }}</td>
                                    <td class="text-secondary small">{{ $work->likes_count }}</td>
                                    <td class="text-end">
                                        @if ($work->is_featured)
                                            <span class="badge bg-primary"><i class="bi bi-star-fill"></i> Pilihan</span>
                                        @else
                                            <span class="badge bg-light text-secondary border">Reguler</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada karya terbit.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
