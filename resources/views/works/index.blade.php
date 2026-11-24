@extends('layouts.app', ['title' => 'Daftar Karya - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Search Bar -->
    <div class="row justify-content-center mb-4">
        <div class="col-12 col-md-10 col-lg-8">
            <form action="{{ route('works.index') }}" method="GET" class="position-relative">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white border border-light-subtle">
                    <span class="input-group-text bg-transparent border-0 ps-4 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-0 py-3 ps-2 pe-4" placeholder="Cari karya desain berdasarkan judul atau kata kunci...">
                    <button class="btn btn-purple px-4 me-2 my-2 rounded-pill" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Filter Pills -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="{{ route('works.index', array_merge(request()->except('category', 'page'))) }}" 
           class="category-pill {{ !request('category') ? 'active' : '' }}">
            Semua
        </a>
        @foreach ($categories as $cat)
            <a href="{{ route('works.index', array_merge(request()->except('page'), ['category' => $cat->id])) }}" 
               class="category-pill {{ request('category') == $cat->id ? 'active' : '' }}">
                {{ $cat->nama_category }}
            </a>
        @endforeach
    </div>

    @if (request('search'))
        <div class="mb-4">
            <h5 class="fw-semibold text-secondary">
                Menampilkan hasil untuk <span class="text-dark fw-bold">"{{ request('search') }}"</span>
            </h5>
        </div>
    @endif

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
                <div class="text-muted mb-3">
                    <i class="bi bi-search fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark">Tidak ada karya yang cocok</h5>
                <p class="text-secondary small">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="{{ route('works.index') }}" class="btn btn-purple-outline">Reset Filter</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $works->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
