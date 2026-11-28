@extends('layouts.app', ['title' => $work->judul . ' - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Breadcrumb / Back -->
    <div class="mb-3">
        <a href="{{ route('works.index') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Karya
        </a>
    </div>

    <!-- Main Visual Container -->
    <div class="card border-0 rounded-4 overflow-hidden shadow-sm mb-4 bg-dark text-center">
        <div style="max-height: 580px; min-height: 360px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #0f172a;">
            @if (str_starts_with($work->file_karya, 'sample_'))
                <div class="py-5 px-4 text-white">
                    <i class="bi bi-palette fs-1 mb-3 text-indigo-400"></i>
                    <h2 class="fw-bold">{{ $work->judul }}</h2>
                    <p class="text-light opacity-75 small">Kategori: {{ $work->category->nama_category ?? 'DKV' }}</p>
                </div>
            @elseif ($work->file_karya)
                <img src="{{ media_url($work->file_karya) }}" alt="{{ $work->judul }}" class="img-fluid" style="max-height: 580px; width: auto; object-fit: contain;">
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <!-- Creator info -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('profile.public', $work->user->username) }}" class="text-decoration-none">
                        <img src="{{ $work->user->foto_profil ? media_url($work->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($work->user->nama_lengkap) . '&background=4f46e5&color=fff' }}" 
                             alt="{{ $work->user->nama_lengkap }}" class="rounded-circle border" style="width: 46px; height: 46px; object-fit: cover;">
                    </a>
                    <div>
                        <a href="{{ route('profile.public', $work->user->username) }}" class="text-decoration-none text-dark">
                            <h6 class="fw-bold mb-0">{{ $work->user->nama_lengkap }}</h6>
                        </a>
                        <span class="text-secondary small">Diunggah pada {{ $work->created_at->format('d F Y') }}</span>
                    </div>
                </div>
                <span class="category-tag-badge fs-6">{{ $work->category->nama_category ?? 'DKV' }}</span>
            </div>

            <div class="d-flex align-items-center gap-2 mb-2">
                <h2 class="fw-bold text-dark mb-0">{{ $work->judul }}</h2>
                @if ($work->status === 'draft')
                    <span class="badge bg-warning text-dark">Draft</span>
                @endif
                @if ($work->is_featured)
                    <span class="badge bg-primary">Karya Pilihan</span>
                @endif
            </div>

            <!-- Stats Bar -->
            <div class="d-flex align-items-center gap-4 text-secondary small mb-4 pb-3 border-bottom">
                <span><i class="bi bi-eye me-1"></i> <strong class="text-dark">{{ $work->views_count }}</strong> Kali Dilihat</span>
                <span><i class="bi bi-heart-fill text-danger me-1"></i> <strong class="text-dark" id="likes-count">{{ $work->likes_count }}</strong> Menyukai</span>
                <span><i class="bi bi-download me-1"></i> <strong class="text-dark">{{ $work->downloads_count }}</strong> Unduhan</span>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <h5 class="fw-bold text-dark mb-2">Tentang Karya Ini</h5>
                <p class="text-secondary" style="line-height: 1.8; white-space: pre-line;">
                    {{ $work->deskripsi }}
                </p>
            </div>

            <!-- Tags -->
            @if ($work->tags->count() > 0)
                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-2">Tag Terkait:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($work->tags as $tag)
                            <span class="badge bg-light text-secondary border px-3 py-2 fw-medium rounded-pill">
                                #{{ $tag->nama_tag }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="d-flex flex-wrap gap-2 pt-3">
                @auth
                    <button class="btn {{ $userLiked ? 'btn-danger' : 'btn-purple-outline' }} d-flex align-items-center gap-2 px-4 py-2" id="btn-like" onclick="toggleLike({{ $work->id }})">
                        <i class="bi {{ $userLiked ? 'bi-heart-fill' : 'bi-heart' }}"></i> 
                        <span id="btn-like-text">{{ $userLiked ? 'Disukai' : 'Suka Karya Ini' }}</span>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="btn btn-purple-outline d-flex align-items-center gap-2 px-4 py-2">
                        <i class="bi bi-heart"></i> Suka Karya Ini
                    </a>
                @endauth

                <a href="{{ route('works.download', $work->id) }}" class="btn btn-purple d-flex align-items-center gap-2 px-4 py-2">
                    <i class="bi bi-download"></i> Unduh Resolusi Tinggi
                </a>

                <button class="btn btn-light border d-flex align-items-center gap-2 px-4 py-2" onclick="copyShareLink()">
                    <i class="bi bi-share"></i> Bagikan
                </button>

                @if (Auth::check() && (Auth::id() === $work->user_id || Auth::user()->role === 'admin'))
                    <a href="{{ route('works.edit', $work->id) }}" class="btn btn-light border text-primary d-flex align-items-center gap-2 px-4 py-2">
                        <i class="bi bi-pencil"></i> Edit Karya
                    </a>
                @endif
            </div>
        </div>

        <!-- Creator Profile Card Sidebar -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 rounded-4 p-4 shadow-sm bg-white">
                <h6 class="fw-bold text-dark mb-3">Tentang Kreator</h6>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ $work->user->foto_profil ? media_url($work->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($work->user->nama_lengkap) . '&background=4f46e5&color=fff' }}" 
                         alt="{{ $work->user->nama_lengkap }}" class="rounded-circle" style="width: 58px; height: 58px; object-fit: cover;">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $work->user->nama_lengkap }}</h6>
                        <span class="text-secondary small">{{ '@' . $work->user->username }}</span>
                        <div class="badge bg-indigo-subtle text-primary border rounded-pill mt-1">{{ ucfirst($work->user->role) }}</div>
                    </div>
                </div>

                <p class="text-secondary small mb-3">
                    {{ $work->user->bio ?? 'Siswa berbakat di bidang Desain Komunikasi Visual.' }}
                </p>

                @if ($work->user->sekolah)
                    <div class="small text-muted mb-3">
                        <i class="bi bi-mortarboard me-2"></i> {{ $work->user->sekolah }}
                    </div>
                @endif

                <div class="d-flex gap-2 mb-3">
                    @if ($work->user->instagram)
                        <a href="{{ str_starts_with($work->user->instagram, 'http') ? $work->user->instagram : 'https://instagram.com/' . $work->user->instagram }}" target="_blank" class="btn btn-sm btn-light border rounded-circle text-danger p-2" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                    @if ($work->user->github)
                        <a href="{{ str_starts_with($work->user->github, 'http') ? $work->user->github : 'https://github.com/' . $work->user->github }}" target="_blank" class="btn btn-sm btn-light border rounded-circle text-dark p-2" title="GitHub">
                            <i class="bi bi-github"></i>
                        </a>
                    @endif
                    @if ($work->user->linkedin)
                        <a href="{{ str_starts_with($work->user->linkedin, 'http') ? $work->user->linkedin : 'https://linkedin.com/in/' . $work->user->linkedin }}" target="_blank" class="btn btn-sm btn-light border rounded-circle text-primary p-2" title="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    @endif
                </div>

                <a href="{{ route('profile.public', $work->user->username) }}" class="btn btn-purple-outline w-100 py-2 btn-sm">
                    Lihat Portofolio Kreator
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleLike(workId) {
        fetch(`/works/${workId}/like`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            const btn = document.getElementById('btn-like');
            const btnText = document.getElementById('btn-like-text');
            const likesCount = document.getElementById('likes-count');

            likesCount.innerText = data.likes_count;
            if (data.liked) {
                btn.classList.remove('btn-purple-outline');
                btn.classList.add('btn-danger');
                btn.querySelector('i').className = 'bi bi-heart-fill';
                btnText.innerText = 'Disukai';
            } else {
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-purple-outline');
                btn.querySelector('i').className = 'bi bi-heart';
                btnText.innerText = 'Suka Karya Ini';
            }
        })
        .catch(err => console.error(err));
    }

    function copyShareLink() {
        navigator.clipboard.writeText(window.location.href);
        alert('Tautan karya berhasil disalin ke clipboard!');
    }
</script>
@endpush
@endsection
