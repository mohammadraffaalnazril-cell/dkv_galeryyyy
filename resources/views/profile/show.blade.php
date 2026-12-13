@extends('layouts.app', ['title' => 'Profil Saya - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Profile Card Header -->
    <div class="card border-0 rounded-4 p-4 p-md-5 shadow-sm bg-white mb-5">
        <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-4">
            <img src="{{ $user->foto_profil ? media_url($user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->nama_lengkap) . '&background=4f46e5&color=fff&size=200' }}" 
                 alt="{{ $user->nama_lengkap }}" class="rounded-circle border border-4 border-light-subtle shadow-xs" style="width: 120px; height: 120px; object-fit: cover;">
            
            <div class="flex-grow-1 text-center text-md-start">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mb-2">
                    <div>
                        <h2 class="fw-bold text-dark mb-0">{{ $user->nama_lengkap }}</h2>
                        <span class="text-secondary small">{{ '@' . $user->username }}</span>
                        <span class="badge bg-indigo-subtle text-primary border rounded-pill ms-2">{{ ucfirst($user->role) }}</span>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-purple-outline btn-sm d-flex align-items-center gap-2">
                        <i class="bi bi-pencil"></i> Edit Profil
                    </a>
                </div>

                <p class="text-secondary mb-3" style="max-width: 600px;">
                    {{ $user->bio ?? 'Belum ada deskripsi profil.' }}
                </p>

                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-4 text-secondary small mb-3">
                    @if ($user->sekolah)
                        <span><i class="bi bi-mortarboard me-1 text-primary"></i> {{ $user->sekolah }}</span>
                    @endif
                    <span><i class="bi bi-envelope me-1 text-secondary"></i> {{ $user->email }}</span>
                    <span><i class="bi bi-images me-1 text-info"></i> {{ $works->count() }} Karya</span>
                </div>

                <div class="d-flex gap-2 justify-content-center justify-content-md-start">
                    @if ($user->instagram)
                        <a href="{{ str_starts_with($user->instagram, 'http') ? $user->instagram : 'https://instagram.com/' . $user->instagram }}" target="_blank" class="btn btn-light border btn-sm rounded-pill text-danger px-3">
                            <i class="bi bi-instagram me-1"></i> Instagram
                        </a>
                    @endif
                    @if ($user->github)
                        <a href="{{ str_starts_with($user->github, 'http') ? $user->github : 'https://github.com/' . $user->github }}" target="_blank" class="btn btn-light border btn-sm rounded-pill text-dark px-3">
                            <i class="bi bi-github me-1"></i> GitHub
                        </a>
                    @endif
                    @if ($user->linkedin)
                        <a href="{{ str_starts_with($user->linkedin, 'http') ? $user->linkedin : 'https://linkedin.com/in/' . $user->linkedin }}" target="_blank" class="btn btn-light border btn-sm rounded-pill text-primary px-3">
                            <i class="bi bi-linkedin me-1"></i> LinkedIn
                        </a>
                    @endif
                    @if ($user->behance)
                        <a href="{{ str_starts_with($user->behance, 'http') ? $user->behance : 'https://behance.net/' . $user->behance }}" target="_blank" class="btn btn-light border btn-sm rounded-pill text-dark px-3">
                            <i class="bi bi-behance me-1"></i> Behance
                        </a>
                    @endif
                    @if ($user->website)
                        <a href="{{ $user->website }}" target="_blank" rel="noopener" class="btn btn-light border btn-sm rounded-pill text-secondary px-3">
                            <i class="bi bi-globe me-1"></i> Website
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- User Works -->
    <div class="dkv-surface px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="fw-bold text-dark mb-0">Galeri Portofolio Saya</h4>
        <a href="{{ route('works.create') }}" class="btn btn-purple btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Karya Baru
        </a>
    </div>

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
                            <h6 class="fw-bold text-dark text-truncate mb-2" title="{{ $work->judul }}">
                                {{ $work->judul }}
                            </h6>
                            <div class="d-flex justify-content-between align-items-center text-muted small mt-auto pt-2 border-top border-light-subtle">
                                <span><i class="bi bi-eye me-1"></i> {{ $work->views_count }}</span>
                                <span class="badge {{ $work->status === 'published' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($work->status) }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="dkv-surface text-center p-5">
                    <p class="text-muted mb-3">Anda belum memiliki karya yang dipublikasikan.</p>
                    <a href="{{ route('works.create') }}" class="btn btn-purple">Mulai Unggah Karya</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mb-5 dkv-pagination">
        {{ $works->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
