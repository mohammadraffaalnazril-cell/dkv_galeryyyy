@extends('layouts.app', ['title' => 'Edit Profil - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="dkv-surface p-4 mb-4">
        <h2 class="fw-bold text-dark mb-1">Edit Profil</h2>
        <p class="text-secondary small mb-0">Sesuaikan detail informasi publik dan akun desainer Anda.</p>
    </div>

    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger py-2 small rounded-3 mb-4">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <!-- Left: Foto Profil Card -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 rounded-4 p-4 shadow-sm bg-white text-center">
                    <h6 class="fw-bold text-dark text-start mb-4">Foto Profil</h6>

                    <div class="mb-3 position-relative d-inline-block mx-auto">
                        <img src="{{ $user->foto_profil ? media_url($user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->nama_lengkap) . '&background=4f46e5&color=fff&size=200' }}" 
                             alt="Avatar" id="avatar-preview" class="rounded-circle border border-3 border-light-subtle shadow-sm" style="width: 140px; height: 140px; object-fit: cover;">
                    </div>

                    <div class="mb-3 d-flex justify-content-center gap-2">
                        <label for="foto-input" class="btn btn-purple-outline btn-sm px-4 rounded-3 fw-semibold">
                            Ganti Foto
                        </label>
                        <input type="file" name="foto_profil" id="foto-input" accept="image/png, image/jpeg, image/jpg" class="d-none">
                        @if ($user->foto_profil)
                            <button type="button" id="remove-foto-btn" class="btn btn-light border btn-sm rounded-3 text-danger">Hapus Foto</button>
                        @endif
                    </div>
                    <input type="hidden" name="remove_foto" id="remove-foto" value="0">

                    <p class="text-secondary small mb-0" style="font-size: 0.8rem;">
                        Rekomendasi ukuran square 600×600 px. (Maks. 2MB)
                    </p>
                </div>
            </div>

            <!-- Right: Biodata & Social Links -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 rounded-4 p-4 shadow-sm bg-white mb-4">
                    <h5 class="fw-bold text-dark mb-4">Informasi Biodata</h5>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" minlength="3" required class="form-control rounded-3 py-2">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Username</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" minlength="4" required class="form-control rounded-3 py-2">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Bio Singkat (Maks. 160 karakter)</label>
                        <textarea name="bio" rows="3" maxlength="160" class="form-control rounded-3" placeholder="Fokus pada bidang desain poster, branding kit, dan ilustrasi digital bertema budaya nusantara.">{{ old('bio', $user->bio) }}</textarea>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control rounded-3 py-2">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Sekolah / Institusi</label>
                            <input type="text" name="sekolah" value="{{ old('sekolah', $user->sekolah ?? 'SMK Wikrama Bogor') }}" required class="form-control rounded-3 py-2" placeholder="Contoh: SMK Wikrama Bogor">
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark mb-3 pt-3 border-top">Tautan Media Sosial</h5>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark"><i class="bi bi-instagram me-1 text-danger"></i> Instagram</label>
                        <input type="text" name="instagram" value="{{ old('instagram', $user->instagram) }}" class="form-control rounded-3 py-2" placeholder="instagram.com/username">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark"><i class="bi bi-github me-1 text-dark"></i> GitHub</label>
                        <input type="text" name="github" value="{{ old('github', $user->github) }}" class="form-control rounded-3 py-2" placeholder="github.com/username">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark"><i class="bi bi-linkedin me-1 text-primary"></i> LinkedIn</label>
                        <input type="text" name="linkedin" value="{{ old('linkedin', $user->linkedin) }}" class="form-control rounded-3 py-2" placeholder="linkedin.com/in/username">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark"><i class="bi bi-behance me-1"></i> Behance</label>
                        <input type="text" name="behance" value="{{ old('behance', $user->behance) }}" class="form-control rounded-3 py-2" placeholder="behance.net/username">
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-dark"><i class="bi bi-globe me-1"></i> Website</label>
                        <input type="url" name="website" value="{{ old('website', $user->website) }}" class="form-control rounded-3 py-2" placeholder="https://portofolio-anda.com">
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2">
                        <a href="{{ route('profile.show') }}" class="btn btn-light border px-4 py-2 fw-semibold">Batalkan</a>
                        <button type="submit" class="btn btn-purple px-4 py-2">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const fotoInput = document.getElementById('foto-input');
    const avatarPreview = document.getElementById('avatar-preview');
    fotoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            document.getElementById('remove-foto').value = '0';
            const reader = new FileReader();
            reader.onload = function(evt) {
                avatarPreview.src = evt.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    const removeFotoBtn = document.getElementById('remove-foto-btn');
    if (removeFotoBtn) {
        removeFotoBtn.addEventListener('click', function() {
            document.getElementById('remove-foto').value = '1';
            avatarPreview.src = 'https://ui-avatars.com/api/?name={{ urlencode($user->nama_lengkap) }}&background=4f46e5&color=fff&size=200';
        });
    }
</script>
@endpush
@endsection
