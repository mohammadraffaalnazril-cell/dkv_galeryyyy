@extends('layouts.app', ['title' => 'Beranda - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header Welcome -->
    <div class="mb-4">
        <h1 class="fw-bold text-dark mb-1" style="font-size: 2.1rem; color: #1e1b4b;">
            Selamat Datang Kembali, {{ Auth::check() ? Auth::user()->nama_lengkap : 'Tamu Kreatif' }}
        </h1>
        <p class="text-secondary" style="font-size: 0.98rem;">
            Eksplorasi tren desain terbaru minggu ini dan unggah karya andalan barumu untuk menginspirasi rekan sejawatmu.
        </p>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-5">
        <div class="col-12 col-md-4">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #4f46e5; width: 54px; height: 54px;">
                    <i class="bi bi-images fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Total Karya</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalKarya ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #ec4899; width: 54px; height: 54px;">
                    <i class="bi bi-heart-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Apresiasi Suka</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalLikes ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #06b6d4; width: 54px; height: 54px;">
                    <i class="bi bi-eye-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Total Kunjungan</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalViews ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Populer Filter Bar -->
    <div class="mb-4">
        <h6 class="fw-bold text-dark mb-3">Kategori Populer</h6>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('works.index') }}" class="category-pill active">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('works.index', ['category' => $cat->id]) }}" class="category-pill">
                    {{ $cat->nama_category }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Section: Karya Pilihan dari Rekan DKV-mu -->
    <div class="d-flex justify-content-between align-items-center mb-4 mt-5">
        <h3 class="fw-bold text-dark fs-4 mb-0">Karya Pilihan dari Rekan DKV-mu</h3>
        <a href="{{ route('works.index') }}" class="text-decoration-none fw-semibold small text-primary d-flex align-items-center gap-1">
            Saring Berdasarkan Terbaru <i class="bi bi-arrow-down-short fs-5"></i>
        </a>
    </div>

    <!-- Grid Karya Cards -->
    <div class="row g-4 mb-5">
        @forelse ($latestWorks as $work)
            <div class="col-12 col-sm-6 col-lg-4">
                <a href="{{ route('works.show', $work->id) }}" class="text-decoration-none">
                    <div class="work-card">
                        <div class="work-card-img-wrapper">
                            @if (str_starts_with($work->thumbnail, 'sample_'))
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 text-white" 
                                     style="background: linear-gradient(135deg, #4338ca 0%, #1e1b4b 100%);">
                                    <i class="bi bi-palette fs-1 mb-2 opacity-75"></i>
                                    <span class="fw-bold small text-center text-white">{{ $work->judul }}</span>
                                </div>
                            @elseif ($work->thumbnail)
                                <img src="{{ asset('storage/' . $work->thumbnail) }}" alt="{{ $work->judul }}" class="work-card-img">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="category-tag-badge">{{ $work->category->nama_category ?? 'Umum' }}</span>
                                <span class="text-muted small fw-medium">{{ $work->user->nama_lengkap ?? 'Kreator' }}</span>
                            </div>
                            <h6 class="fw-bold text-dark text-truncate mb-3" title="{{ $work->judul }}">
                                {{ $work->judul }}
                            </h6>
                            <div class="d-flex justify-content-between align-items-center text-muted small mt-auto pt-2 border-top border-light-subtle">
                                <span><i class="bi bi-heart me-1"></i> {{ $work->likes_count }}</span>
                                <span><i class="bi bi-eye me-1"></i> {{ $work->views_count }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada karya yang diunggah.</p>
                <a href="{{ route('works.create') }}" class="btn btn-purple">Unggah Karya Sekarang</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
