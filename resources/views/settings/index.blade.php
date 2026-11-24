@extends('layouts.app', ['title' => 'Pengaturan Akun - DKV Gallery'])

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-12 col-md-3">
            <div class="card border-0 rounded-4 p-3 shadow-sm bg-white">
                <div class="nav flex-column nav-pills gap-1">
                    <a href="{{ route('settings.index') }}" class="nav-link active bg-indigo text-white fw-semibold rounded-3 py-2 px-3" style="background-color: #4f46e5;">
                        <i class="bi bi-shield-lock me-2"></i> Akun
                    </a>
                    <a href="{{ route('profile.edit') }}" class="nav-link text-secondary fw-semibold rounded-3 py-2 px-3">
                        <i class="bi bi-pencil me-2"></i> Edit profil
                    </a>
                    <a href="{{ route('works.my') }}" class="nav-link text-secondary fw-semibold rounded-3 py-2 px-3">
                        <i class="bi bi-collection me-2"></i> Karya saya
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-12 col-md-9">
            <!-- Informasi Akun (Read-only) -->
            <div class="card border-0 rounded-4 p-4 p-lg-5 shadow-sm bg-white mb-4">
                <h5 class="fw-bold text-dark mb-4">Informasi Akun</h5>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-dark mb-0">Email</label>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small">
                            <i class="bi bi-check-circle-fill me-1"></i> Terverifikasi
                        </span>
                    </div>
                    <input type="email" value="{{ $user->email }}" disabled class="form-control rounded-3 bg-light text-muted py-2">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Username</label>
                    <input type="text" value="{{ $user->username }}" disabled class="form-control rounded-3 bg-light text-muted py-2">
                </div>

                <div class="mb-0">
                    <label class="form-label small fw-semibold text-dark">Peran Pengguna</label>
                    <input type="text" value="{{ ucfirst($user->role) }}" disabled class="form-control rounded-3 bg-light text-muted py-2">
                </div>
            </div>

            <!-- Ubah Password Form -->
            <div class="card border-0 rounded-4 p-4 p-lg-5 shadow-sm bg-white">
                <h5 class="fw-bold text-dark mb-4">Ubah Password</h5>

                @if (isset($errors) && $errors->any())
                    <div class="alert alert-danger py-2 small rounded-3 mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('settings.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Password Lama</label>
                        <input type="password" name="current_password" required class="form-control rounded-3 py-2" placeholder="Masukkan password saat ini">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Password Baru (Minimal 8 karakter)</label>
                        <input type="password" name="password" minlength="8" required class="form-control rounded-3 py-2" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-dark">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" minlength="8" required class="form-control rounded-3 py-2" placeholder="Ulangi password baru Anda">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-purple px-4 py-2">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
