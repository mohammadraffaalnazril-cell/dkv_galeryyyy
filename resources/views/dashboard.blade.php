@extends('layouts.app', ['title' => 'Dashboard - DKV Gallery'])

@section('content')
<style>
    .dashboard-bg .work-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 3px solid rgba(224, 231, 255, 0.95);
        border-radius: 20px;
        padding: 8px;
        box-shadow: 0 10px 26px -10px rgba(30, 27, 75, 0.16), 0 0 0 1px rgba(79, 70, 229, 0.12);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .dashboard-bg .work-card:hover {
        transform: translateY(-5px);
        border-color: #a5b4fc;
        box-shadow: 0 18px 34px -12px rgba(79, 70, 229, 0.28), 0 0 0 2px rgba(99, 102, 241, 0.2);
    }

    .dashboard-bg .work-card-img-wrapper {
        border-radius: 14px;
        border: 2px solid rgba(224, 231, 255, 0.9);
    }

    .dashboard-bg .work-card-img-wrapper::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 12px;
        box-shadow: inset 0 -22px 26px -16px rgba(30, 27, 75, 0.2), inset 0 0 14px rgba(79, 70, 229, 0.1);
        pointer-events: none;
    }
</style>
<div class="position-relative dashboard-bg" style="
    background-image: url('{{ asset('images/wikrama-bg.jpg') }}');
    background-size: cover;
    background-position: center top;
    background-repeat: no-repeat;
    background-attachment: fixed;
    min-height: 100%;
">
<div class="container py-4 position-relative" style="z-index: 1;">
    <!-- Header Welcome -->
    <div class="dkv-surface p-4 mb-4">
        <h1 class="fw-bold text-dark mb-1" style="font-size: 2.1rem; color: #1e1b4b;">
            Selamat Datang Kembali, {{ Auth::check() ? Auth::user()->nama_lengkap : 'Tamu Kreatif' }}
        </h1>
        <p class="text-secondary mb-0" style="font-size: 0.98rem;">
            Eksplorasi tren desain terbaru minggu ini dan unggah karya andalan barumu untuk menginspirasi rekan sejawatmu.
        </p>
    </div>

    <div class="dkv-surface p-3 p-md-4 mb-4">
        <form action="{{ route('works.index') }}" method="GET">
            <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white border border-light-subtle">
                <span class="input-group-text bg-transparent border-0 ps-4 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control border-0 py-3 ps-2 pe-4" placeholder="Cari karya desain berdasarkan judul atau kata kunci..." aria-label="Cari karya">
                <button class="btn btn-purple px-4 me-2 my-2 rounded-pill" type="submit">Cari</button>
            </div>
        </form>
    </div>

    <!-- Kategori Populer Filter Bar -->
    <div class="dkv-surface p-4 mb-4">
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
    <div class="dkv-surface px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 mt-4">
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
            <div class="col-12">
                <div class="dkv-surface text-center p-5">
                    <p class="text-muted mb-3">Belum ada karya yang diunggah.</p>
                    <a href="{{ route('works.create') }}" class="btn btn-purple">Unggah Karya Sekarang</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
</div>
@endsection
