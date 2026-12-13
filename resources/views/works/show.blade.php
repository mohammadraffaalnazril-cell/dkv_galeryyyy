@extends('layouts.app', ['title' => $work->judul . ' - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Breadcrumb / Back -->
    <div class="mb-3">
        <a href="{{ route('works.index') }}" class="dkv-back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Karya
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
                <img src="{{ media_url($work->file_karya) }}" alt="{{ $work->judul }}" class="img-fluid" style="max-height: 580px; width: auto; object-fit: contain; cursor: zoom-in;" onclick="openLightbox(this.src)">
            @endif
        </div>
    </div>

    @if ($work->images->count() > 0)
        <div class="dkv-surface p-3 d-flex flex-wrap gap-2 mb-4">
            @foreach ($work->images as $image)
                <img src="{{ media_thumb_url($image->image_path, 300) }}" alt="{{ $work->judul }}" class="rounded-3 border" style="width: 110px; height: 80px; object-fit: cover; cursor: zoom-in;" loading="lazy" decoding="async" onclick="openLightbox('{{ media_url($image->image_path) }}')">
            @endforeach
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="dkv-surface p-4 p-md-5 h-100">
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
                            <a href="{{ route('works.index', ['tag' => $tag->nama_tag]) }}" class="badge bg-light text-secondary border px-3 py-2 fw-medium rounded-pill text-decoration-none">
                                #{{ $tag->nama_tag }}
                            </a>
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

                @auth
                    @if ($work->status === 'published')
                        <button class="btn {{ $userBookmarked ? 'btn-warning' : 'btn-light border' }} d-flex align-items-center gap-2 px-4 py-2" id="btn-bookmark" onclick="toggleBookmark({{ $work->id }})">
                            <i class="bi {{ $userBookmarked ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i>
                            <span id="btn-bookmark-text">{{ $userBookmarked ? 'Tersimpan' : 'Simpan' }}</span>
                        </button>
                    @endif
                @endauth

                <button class="btn btn-light border d-flex align-items-center gap-2 px-4 py-2" onclick="copyShareLink()">
                    <i class="bi bi-share"></i> <span id="share-text">Bagikan</span>
                </button>

                @if (Auth::check() && (Auth::id() === $work->user_id || Auth::user()->role === 'admin'))
                    <a href="{{ route('works.edit', $work->id) }}" class="btn btn-light border text-primary d-flex align-items-center gap-2 px-4 py-2">
                        <i class="bi bi-pencil"></i> Edit Karya
                    </a>
                @endif
            </div>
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
                    @if ($work->user->behance)
                        <a href="{{ str_starts_with($work->user->behance, 'http') ? $work->user->behance : 'https://behance.net/' . $work->user->behance }}" target="_blank" class="btn btn-sm btn-light border rounded-circle text-dark p-2" title="Behance">
                            <i class="bi bi-behance"></i>
                        </a>
                    @endif
                    @if ($work->user->website)
                        <a href="{{ $work->user->website }}" target="_blank" rel="noopener" class="btn btn-sm btn-light border rounded-circle text-secondary p-2" title="Website">
                            <i class="bi bi-globe"></i>
                        </a>
                    @endif
                </div>

                <a href="{{ route('profile.public', $work->user->username) }}" class="btn btn-purple-outline w-100 py-2 btn-sm">
                    Lihat Portofolio Kreator
                </a>
            </div>
        </div>
    </div>

    <!-- Comments -->
    <div class="row mt-4">
        <div class="col-12 col-lg-8">
            <div class="dkv-surface p-4 p-md-5">
            <h5 class="fw-bold text-dark mb-3">Komentar & Umpan Balik ({{ $work->comments_count }})</h5>

            @auth
                <form action="{{ route('comments.store', $work->id) }}" method="POST" class="mb-4">
                    @csrf
                    <textarea name="body" rows="3" maxlength="1000" required class="form-control rounded-3 mb-2 @error('body') is-invalid @enderror" placeholder="Tulis komentar atau masukan untuk karya ini...">{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                    @enderror
                    <button type="submit" class="btn btn-purple btn-sm px-4">Kirim Komentar</button>
                </form>
            @else
                <div class="alert alert-light border rounded-3 small">
                    <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Masuk</a> untuk memberikan komentar atau umpan balik.
                </div>
            @endauth

            @forelse ($comments as $comment)
                <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                    <img src="{{ $comment->user->foto_profil ? media_url($comment->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->nama_lengkap) . '&background=4f46e5&color=fff' }}" alt="{{ $comment->user->nama_lengkap }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <a href="{{ route('profile.public', $comment->user->username) }}" class="fw-bold text-dark text-decoration-none small">{{ $comment->user->nama_lengkap }}</a>
                                <span class="text-muted small ms-2">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            @if (Auth::check() && (Auth::id() === $comment->user_id || Auth::id() === $work->user_id || Auth::user()->role === 'admin'))
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </div>
                        <p class="text-secondary small mb-0 mt-1" style="white-space: pre-line;">{{ $comment->body }}</p>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada komentar. Jadilah yang pertama memberi masukan.</p>
            @endforelse
            @if ($comments->hasPages())
                <div class="d-flex justify-content-center mt-4 dkv-pagination">
                    {{ $comments->links('pagination::bootstrap-5') }}
                </div>
            @endif
            </div>
        </div>
    </div>

    <!-- Related Works -->
    @if ($relatedWorks->count() > 0)
        <div class="mt-5">
            <div class="dkv-surface px-4 py-3 mb-3">
                <h5 class="fw-bold text-dark mb-0">Karya Terkait</h5>
            </div>
            <div class="row g-4">
                @foreach ($relatedWorks as $related)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <a href="{{ route('works.show', $related->id) }}" class="text-decoration-none">
                            <div class="work-card">
                                <div class="work-card-img-wrapper">
                                    @if (str_starts_with($related->thumbnail ?? '', 'sample_'))
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #4338ca 0%, #1e1b4b 100%);">
                                            <i class="bi bi-palette fs-1"></i>
                                        </div>
                                    @elseif ($related->thumbnail)
                                        <img src="{{ media_thumb_url($related->thumbnail) }}" alt="{{ $related->judul }}" class="work-card-img" loading="lazy" decoding="async">
                                    @endif
                                </div>
                                <div class="p-3">
                                    <span class="category-tag-badge">{{ $related->category->nama_category ?? 'DKV' }}</span>
                                    <h6 class="fw-bold text-dark text-truncate mt-2 mb-0">{{ $related->judul }}</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- Lightbox -->
<div id="lightbox" onclick="closeLightbox()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 2000; align-items: center; justify-content: center; cursor: zoom-out;">
    <img id="lightbox-img" src="" alt="Preview" style="max-width: 92vw; max-height: 92vh; object-fit: contain;">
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

    function toggleBookmark(workId) {
        fetch(`/works/${workId}/bookmark`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            const btn = document.getElementById('btn-bookmark');
            const btnText = document.getElementById('btn-bookmark-text');
            if (data.saved) {
                btn.classList.remove('btn-light', 'border');
                btn.classList.add('btn-warning');
                btn.querySelector('i').className = 'bi bi-bookmark-fill';
                btnText.innerText = 'Tersimpan';
            } else {
                btn.classList.remove('btn-warning');
                btn.classList.add('btn-light', 'border');
                btn.querySelector('i').className = 'bi bi-bookmark';
                btnText.innerText = 'Simpan';
            }
        })
        .catch(err => console.error(err));
    }

    function copyShareLink() {
        const shareText = document.getElementById('share-text');
        const done = () => {
            shareText.innerText = 'Tersalin!';
            setTimeout(() => { shareText.innerText = 'Bagikan'; }, 2000);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(window.location.href).then(done).catch(() => fallbackCopy(done));
        } else {
            fallbackCopy(done);
        }
    }

    function fallbackCopy(done) {
        const input = document.createElement('input');
        input.value = window.location.href;
        document.body.appendChild(input);
        input.select();
        try {
            document.execCommand('copy');
            done();
        } catch (e) {
            alert('Salin manual tautan ini: ' + window.location.href);
        }
        document.body.removeChild(input);
    }

    function openLightbox(src) {
        const box = document.getElementById('lightbox');
        document.getElementById('lightbox-img').src = src;
        box.style.display = 'flex';
    }

    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
    }
</script>
@endpush
@endsection
