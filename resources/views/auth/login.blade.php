@extends('layouts.app', ['noNavbar' => true, 'title' => 'Masuk - DKV Gallery'])


@section('content')

<div class="container-fluid p-0 min-vh-100 d-flex flex-column flex-md-row">

    {{-- Bagian kiri: Form Login --}}
    <div class="col-12 col-md-6 col-lg-5 p-4 p-lg-5 d-flex flex-column justify-content-center bg-white">

        <div style="max-width: 440px; margin: 0 auto; width: 100%;">

            <a href="{{ route('home') }}"
               class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center mb-4">
                <i class="bi bi-arrow-left me-2"></i>
                Kembali ke Beranda
            </a>

            <h2 class="fw-bold text-dark mb-1">Masuk</h2>

            <p class="text-secondary small mb-4">
                Mulai pamerkan portofolio terbaikmu sekarang.
            </p>

            {{-- Pesan Error --}}
            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger py-2 small rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Login --}}
            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">
                        Email atau Username
                    </label>

                    <input
                        type="text"
                        name="login"
                        value="{{ old('login') }}"
                        required
                        class="form-control form-control-lg fs-6 rounded-3"
                        placeholder="Masukkan alamat email atau username">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="form-control form-control-lg fs-6 rounded-3"
                        placeholder="Masukkan password">
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label small text-secondary" for="remember">Ingat Saya</label>
                </div>

                <button type="submit" class="btn btn-purple w-100 py-2 fs-6 mb-3">
                    Masuk ke Akun
                </button>

                <div class="text-center small text-secondary">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}"
                       class="text-decoration-none fw-bold text-primary">
                        Daftar di Sini
                    </a>
                </div>

            </form>

        </div>
    </div>

   
{{-- Bagian kanan: Foto DKV --}}
<div class="col-12 col-md-6 col-lg-7 d-none d-md-flex align-items-center justify-content-center p-0 position-relative"
     style="
        min-height: 100vh;
        overflow: hidden;
     ">

     <img src="{{ asset('images/dkv-login.jpg') }}" alt="" aria-hidden="true"
            class="position-absolute w-100 h-100"
            style="object-fit: cover; object-position: center 35%;">

    {{-- Overlay ungu --}}
    <div style="
        position: absolute;
        inset: 0;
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
            Ekspresikan Kreativitasmu.
        </h2>

        <p style="
            font-size: 15px;
            line-height: 1.7;
            max-width: 450px;
            margin-bottom: 0;
            color: rgba(255,255,255,0.9);
        ">
            Temukan inspirasi, tampilkan karya, dan bagikan kreativitasmu
            bersama komunitas DKV Gallery.
        </p>

    </div>

</div>

@endsection
