@extends('layouts.app', ['title' => 'Dashboard User - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header Welcome -->
    <div class="dkv-surface p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="fw-bold text-dark mb-1" style="font-size: 2.1rem; color: #1e1b4b;">
                Dashboard Kreator, {{ $user->nama_lengkap }}
            </h1>
            <p class="text-secondary mb-0" style="font-size: 0.98rem;">
                Pantau statistik karya pribadimu, kelola portofolio, dan bagikan karya terbaru.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('works.my') }}" class="btn btn-purple-outline">
                <i class="bi bi-images me-1"></i> Kelola Karya
            </a>
            <a href="{{ route('works.create') }}" class="btn btn-purple">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Karya
            </a>
        </div>
    </div>

    <!-- User Stats Cards -->
    <div class="row g-3 mb-5">
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #4f46e5; width: 54px; height: 54px;">
                    <i class="bi bi-images fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Karya Saya</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $myWorksCount }}</h3>
                    <small class="text-muted">{{ $myPublishedCount }} Terbit · {{ $myDraftCount }} Draft</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #ec4899; width: 54px; height: 54px;">
                    <i class="bi bi-heart-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Total Suka</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $myTotalLikes }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #06b6d4; width: 54px; height: 54px;">
                    <i class="bi bi-eye-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Total Kunjungan</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $myTotalViews }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #10b981; width: 54px; height: 54px;">
                    <i class="bi bi-download fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Total Unduhan</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $myTotalDownloads }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Works -->
    <div class="dkv-surface px-4 py-3 d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark fs-4 mb-0">Karya Terbaru Saya</h3>
        <a href="{{ route('works.my') }}" class="text-decoration-none fw-semibold small text-primary">
            Lihat Semua Karya Saya <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-4 mb-5">
        @forelse ($myRecentWorks as $work)
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="work-card">
                    <div class="work-card-img-wrapper position-relative">
                        <span class="position-absolute top-0 end-0 m-2 badge {{ $work->status === 'published' ? 'bg-success' : 'bg-warning text-dark' }} shadow-sm">
                            {{ ucfirst($work->status) }}
                        </span>
                        @if (str_starts_with($work->thumbnail, 'sample_'))
                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 text-white"
                                 style="background: linear-gradient(135deg, #4338ca 0%, #1e1b4b 100%);">
                                <i class="bi bi-palette fs-1 mb-2 opacity-75"></i>
                                <span class="fw-bold small text-center text-white">{{ $work->judul }}</span>
                            </div>
                        @elseif ($work->thumbnail)
                            <img src="{{ media_thumb_url($work->thumbnail) }}" alt="{{ $work->judul }}" class="work-card-img" loading="lazy" decoding="async">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="category-tag-badge">{{ $work->category->nama_category ?? 'Umum' }}</span>
                            <span class="text-muted small"><i class="bi bi-heart me-1"></i> {{ $work->likes_count }}</span>
                        </div>
                        <h6 class="fw-bold text-dark text-truncate mb-3" title="{{ $work->judul }}">
                            {{ $work->judul }}
                        </h6>
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top border-light-subtle">
                            <a href="{{ route('works.show', $work->id) }}" class="btn btn-sm btn-light border text-secondary">
                                <i class="bi bi-eye"></i> Lihat
                            </a>
                            <a href="{{ route('works.edit', $work->id) }}" class="btn btn-sm btn-light border text-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 bg-white rounded-4 border border-light-subtle">
                <p class="text-muted mb-3">Kamu belum mengunggah karya apa pun.</p>
                <a href="{{ route('works.create') }}" class="btn btn-purple">Unggah Karya Pertama</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
