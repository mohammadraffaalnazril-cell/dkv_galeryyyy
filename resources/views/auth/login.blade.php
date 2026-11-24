@extends('layouts.app', ['noNavbar' => true, 'title' => 'Masuk - DKV Gallery'])

@section('content')
<div class="container-fluid p-0 min-vh-100 d-flex flex-column flex-md-row">
    <!-- Left Column: Form -->
    <div class="col-12 col-md-6 col-lg-5 p-4 p-lg-5 d-flex flex-column justify-content-center bg-white">
        <div style="max-width: 440px; margin: 0 auto; width: 100%;">
            <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center mb-4">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
            </a>

            <h2 class="fw-bold text-dark mb-1">Masuk</h2>
            <p class="text-secondary small mb-4">Mulai pamerkan portofolio terbaikmu sekarang.</p>

            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger py-2 small rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Email atau Username</label>
                    <input type="text" name="login" value="{{ old('login') }}" required class="form-control form-control-lg fs-6 rounded-3" placeholder="Masukkan alamat email atau username">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-dark">Password</label>
                    <input type="password" name="password" required class="form-control form-control-lg fs-6 rounded-3" placeholder="Buat password aman">
                </div>

                <button type="submit" class="btn btn-purple w-100 py-2 fs-6 mb-3">Masuk ke Akun</button>

                <div class="text-center small text-secondary">
                    Belum memiliki akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-primary">Daftar di Sini</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Visual Hero Banner -->
    <div class="col-12 col-md-6 col-lg-7 d-none d-md-flex align-items-center justify-content-center position-relative p-5 text-white" 
         style="background: linear-gradient(135deg, #3b28cc 0%, #4338ca 40%, #1e1b4b 100%); overflow: hidden;">
        <!-- Geometric Accent Circles -->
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
