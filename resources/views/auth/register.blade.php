@extends('layouts.app', ['noNavbar' => true, 'title' => 'Daftar - DKV Gallery'])

@section('content')
<div class="container-fluid p-0 min-vh-100 d-flex flex-column flex-md-row">
    <!-- Left Column: Form -->
    <div class="col-12 col-md-6 col-lg-5 p-4 p-lg-5 d-flex flex-column justify-content-center bg-white">
        <div style="max-width: 440px; margin: 0 auto; width: 100%;">
            <a href="{{ route('home') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center mb-3">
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
                    <label class="form-label small fw-semibold text-dark mb-1">Username (4-20 karakter)</label>
                    <input type="text" name="username" value="{{ old('username') }}" minlength="4" maxlength="20" required class="form-control rounded-3" placeholder="Buat username unik">
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-semibold text-dark mb-1">Password (minimal 8 karakter)</label>
                    <input type="password" name="password" minlength="8" required class="form-control rounded-3" placeholder="Buat password aman">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" minlength="8" required class="form-control rounded-3" placeholder="Ulangi password Anda">
                </div>

                <button type="submit" class="btn btn-purple w-100 py-2 fs-6 mb-3">Daftar Akun Baru</button>

                <div class="text-center small text-secondary">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-primary">Masuk di Sini</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Visual Hero Banner -->
    <div class="col-12 col-md-6 col-lg-7 d-none d-md-flex align-items-center justify-content-center p-0 position-relative"
         style="
            background-image: url('{{ asset('images/dkv-login.jpg') }}');
            background-size: cover;
            background-position: center 35%;
            background-repeat: no-repeat;
            min-height: 100vh;
            overflow: hidden;
         ">
        {{-- Overlay ungu --}}
        <div style="
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: linear-gradient(
                180deg,
                rgba(79, 70, 229, 0.10) 0%,
                rgba(30, 27, 75, 0.20) 100%
            );
        "></div>

        {{-- Tulisan di bagian bawah foto --}}
        <div style="
            position: absolute;
            bottom: 60px;
            left: 50px;
            right: 50px;
            z-index: 2;
            color: white;
        ">
            <div style="
                width: 45px;
                height: 4px;
                background: #A78BFA;
                border-radius: 10px;
                margin-bottom: 20px;
            "></div>

            <h2 style="
                font-size: 32px;
                font-weight: 700;
                margin-bottom: 12px;
            ">
                Bergabung dengan Desainer Muda Nusantara.
            </h2>

            <p style="
                font-size: 15px;
                line-height: 1.7;
                max-width: 480px;
                margin-bottom: 0;
                color: rgba(255,255,255,0.9);
            ">
                Tunjukkan karyamu kepada dunia, bangun koneksi kreatif, dan dapatkan umpan balik dari para guru profesional.
            </p>
        </div>
    </div>
</div>
@endsection
