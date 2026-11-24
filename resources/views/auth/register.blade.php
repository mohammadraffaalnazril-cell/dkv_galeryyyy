@extends('layouts.app', ['noNavbar' => true, 'title' => 'Daftar - DKV Gallery'])

@section('content')
<div class="container-fluid p-0 min-vh-100 d-flex flex-column flex-md-row">
    <!-- Left Column: Form -->
    <div class="col-12 col-md-6 col-lg-5 p-4 p-lg-5 d-flex flex-column justify-content-center bg-white">
        <div style="max-width: 440px; margin: 0 auto; width: 100%;">
            <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center mb-3">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
            </a>

            <h2 class="fw-bold text-dark mb-1">Daftar</h2>
            <p class="text-secondary small mb-3">Mulai pamerkan portofolio terbaikmu sekarang.</p>

            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger py-2 small rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold text-dark mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="form-control rounded-3" placeholder="Masukkan nama lengkap Anda">
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-semibold text-dark mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="form-control rounded-3" placeholder="Masukkan alamat email aktif">
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-semibold text-dark mb-1">Username (4-8 karakter)</label>
                    <input type="text" name="username" value="{{ old('username') }}" minlength="4" maxlength="8" required class="form-control rounded-3" placeholder="Buat username unik">
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-semibold text-dark mb-1">Password (8-15 karakter)</label>
                    <input type="password" name="password" minlength="8" maxlength="15" required class="form-control rounded-3" placeholder="Buat password aman">
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-semibold text-dark mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" minlength="8" maxlength="15" required class="form-control rounded-3" placeholder="Ulangi password Anda">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark mb-1">Peran</label>
                    <select name="role" required class="form-select rounded-3">
                        <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa DKV</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin / Guru</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-purple w-100 py-2 fs-6 mb-3">Daftar Akun Baru</button>

                <div class="text-center small text-secondary">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-primary">Masuk di Sini</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Visual Hero Banner -->
    <div class="col-12 col-md-6 col-lg-7 d-none d-md-flex align-items-center justify-content-center position-relative p-5 text-white" 
         style="background: linear-gradient(135deg, #3b28cc 0%, #4338ca 40%, #1e1b4b 100%); overflow: hidden;">
        <div style="position: absolute; width: 450px; height: 450px; background: radial-gradient(circle, rgba(124,58,237,0.35) 0%, transparent 70%); top: -50px; right: -50px;"></div>
        <div style="position: absolute; width: 350px; height: 350px; background: radial-gradient(circle, rgba(59,130,246,0.3) 0%, transparent 70%); bottom: -30px; left: -30px;"></div>

        <div class="text-center position-relative" style="max-width: 480px; z-index: 2;">
            <div class="bg-white text-primary rounded-4 d-inline-flex p-3 shadow-lg mb-4">
                <i class="bi bi-stars fs-1" style="color: #4f46e5;"></i>
            </div>
            <h2 class="fw-bold display-6 mb-3" style="font-weight: 800;">Bergabung dengan Ribuan Desainer Muda Nusantara</h2>
            <p class="text-light opacity-75 fs-6" style="line-height: 1.7;">
                Tunjukkan karyamu kepada dunia, bangun koneksi kreatif, dan dapatkan umpan balik dari para guru profesional.
            </p>
        </div>
    </div>
</div>
@endsection
