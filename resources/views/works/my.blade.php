@extends('layouts.app', ['title' => 'Karya Saya - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="dkv-surface p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="fw-bold text-dark mb-1" style="font-size: 2.1rem; color: #1e1b4b;">Karya saya</h1>
            <p class="text-secondary small mb-0">Kelola dan pantau seluruh karya yang telah Anda unggah.</p>
        </div>
        <a href="{{ route('works.create') }}" class="btn btn-purple d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah karya
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #4f46e5; width: 54px; height: 54px;">
                    <i class="bi bi-images fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Total Karya</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $myWorksCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="p-3 bg-white rounded-4 border border-light-subtle d-flex align-items-center gap-3 shadow-xs">
                <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background: #ec4899; width: 54px; height: 54px;">
                    <i class="bi bi-heart-fill fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold">Apresiasi</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $myTotalLikes }}</h3>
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
                    <h3 class="fw-bold mb-0 text-dark">{{ $myTotalViews }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <form action="{{ route('works.my') }}" method="GET" class="card border-0 rounded-4 shadow-sm bg-white p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-3" placeholder="Cari judul karya saya...">
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select rounded-3">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="sort" class="form-select rounded-3">
                    <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="terpopuler" {{ request('sort') === 'terpopuler' ? 'selected' : '' }}>Paling Banyak Disukai</option>
                    <option value="terbanyak" {{ request('sort') === 'terbanyak' ? 'selected' : '' }}>Paling Banyak Dilihat</option>
                </select>
            </div>
            <div class="col-12 col-md-1 d-grid">
                <button type="submit" class="btn btn-purple">Cari</button>
            </div>
        </div>
    </form>

    <!-- Category Filter Pills -->
    <div class="dkv-surface p-3 d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('works.my', request()->except('category', 'page')) }}" class="category-pill {{ !request('category') ? 'active' : '' }}">Semua</a>
        @foreach ($categories as $cat)
            <a href="{{ route('works.my', array_merge(request()->except('page'), ['category' => $cat->id])) }}" class="category-pill {{ request('category') == $cat->id ? 'active' : '' }}">
                {{ $cat->nama_category }}
            </a>
        @endforeach
    </div>

    <!-- Grid Karya -->
    <div class="row g-4 mb-5">
        @forelse ($works as $work)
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

                        <!-- Manage Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top border-light-subtle">
                            <a href="{{ route('works.show', $work->id) }}" class="btn btn-sm btn-light border text-secondary" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </a>
                            <div class="d-flex gap-2">
                                <a href="{{ route('works.edit', $work->id) }}" class="btn btn-sm btn-light border text-primary" title="Edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('works.destroy', $work->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus karya ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="dkv-surface text-center p-5">
                    <div class="text-muted mb-3">
                        <i class="bi bi-folder2-open fs-1"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Belum ada karya yang diunggah</h5>
                    <p class="text-secondary small">Mulai portofoliomu dengan mengunggah karya pertamamu sekarang!</p>
                    <a href="{{ route('works.create') }}" class="btn btn-purple rounded-pill px-4">Tambah karya sekarang</a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center dkv-pagination">
        {{ $works->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
