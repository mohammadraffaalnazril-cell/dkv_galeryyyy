@extends('layouts.app', ['title' => 'Karya Saya - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="fw-bold text-dark mb-1" style="font-size: 2.1rem; color: #1e1b4b;">Karya saya</h1>
            <p class="text-secondary small mb-0">Kelola dan pantau seluruh karya yang telah Anda unggah.</p>
        </div>
        <a href="{{ route('works.create') }}" class="btn btn-purple d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah karya
        </a>
    </div>

    <!-- Category Filter Pills -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('works.my') }}" class="category-pill {{ !request('category') ? 'active' : '' }}">Semua</a>
        @foreach ($categories as $cat)
            <a href="{{ route('works.my', ['category' => $cat->id]) }}" class="category-pill {{ request('category') == $cat->id ? 'active' : '' }}">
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
            <div class="col-12 text-center py-5">
                <div class="text-muted mb-3">
                    <i class="bi bi-folder2-open fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark">Belum ada karya yang diunggah</h5>
                <p class="text-secondary small">Mulai portofoliomu dengan mengunggah karya pertamamu sekarang!</p>
                <a href="{{ route('works.create') }}" class="btn btn-purple rounded-pill px-4">Tambah karya sekarang</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $works->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
