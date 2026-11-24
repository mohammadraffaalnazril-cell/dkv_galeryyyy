@extends('layouts.app', ['title' => 'Kategori: ' . $category->nama_category . ' - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Back to categories -->
    <div class="mb-3">
        <a href="{{ route('categories.index') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Semua Kategori
        </a>
    </div>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h2 class="fw-bold text-dark mb-1">{{ $category->nama_category }}</h2>
            <p class="text-secondary small mb-0">Menampilkan karya siswa dalam rumpun {{ $category->nama_category }}.</p>
        </div>
        <a href="{{ route('works.create') }}" class="btn btn-purple btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i> Unggah di Kategori Ini
        </a>
    </div>

    <!-- Grid Karya -->
    <div class="row g-4 mb-5">
        @forelse ($works as $work)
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
                                <span class="category-tag-badge">{{ $category->nama_category }}</span>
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
                <p class="text-muted">Belum ada karya pada kategori ini.</p>
                <a href="{{ route('works.create') }}" class="btn btn-purple">Unggah Karya Pertama</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $works->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
