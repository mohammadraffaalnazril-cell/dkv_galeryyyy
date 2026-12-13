@extends('layouts.app', ['title' => 'Karya Tersimpan - DKV Gallery'])

@section('content')
<div class="container py-4">
    <div class="dkv-surface p-4 mb-4">
        <h1 class="fw-bold text-dark mb-1" style="font-size: 2.1rem; color: #1e1b4b;">Karya Tersimpan</h1>
        <p class="text-secondary small mb-0">Karya yang kamu simpan untuk dilihat kembali nanti.</p>
    </div>

    <div class="row g-4 mb-5">
        @forelse ($bookmarks as $bookmark)
            @php $work = $bookmark->work; @endphp
            @if ($work)
                <div class="col-12 col-sm-6 col-lg-4">
                    <a href="{{ route('works.show', $work->id) }}" class="text-decoration-none">
                        <div class="work-card">
                            <div class="work-card-img-wrapper">
                                @if (str_starts_with($work->thumbnail ?? '', 'sample_'))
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
                                <h6 class="fw-bold text-dark text-truncate mb-3" title="{{ $work->judul }}">{{ $work->judul }}</h6>
                                <div class="d-flex justify-content-between align-items-center text-muted small mt-auto pt-2 border-top border-light-subtle">
                                    <span><i class="bi bi-heart me-1"></i> {{ $work->likes_count }}</span>
                                    <span><i class="bi bi-eye me-1"></i> {{ $work->views_count }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
        @empty
            <div class="col-12">
                <div class="dkv-surface text-center p-5">
                    <div class="text-muted mb-3"><i class="bi bi-bookmark fs-1"></i></div>
                    <h5 class="fw-bold text-dark">Belum ada karya tersimpan</h5>
                    <p class="text-secondary small">Tekan tombol "Simpan" pada halaman karya untuk menyimpannya di sini.</p>
                    <a href="{{ route('works.index') }}" class="btn btn-purple">Jelajahi Karya</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center dkv-pagination">
        {{ $bookmarks->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
