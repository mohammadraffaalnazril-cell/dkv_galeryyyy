<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DKV Gallery - Ruang Apresiasi Karya Kreatif Siswa' }}</title>
    <!-- Google Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons & Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --primary-purple: #4f46e5;
            --primary-dark: #1e1b4b;
            --accent-purple: #6366f1;
            --soft-purple: #eef2ff;
            --dark-footer: #18113c;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-dkv {
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            padding: 14px 0;
        }

        .navbar-brand-logo {
            font-weight: 800;
            font-size: 1.35rem;
            color: #1e1b4b;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-box {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.1rem;
        }

        .nav-dkv-link {
            color: #64748b;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 8px 16px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .nav-dkv-link:hover, .nav-dkv-link.active {
            color: #4f46e5;
        }

        .avatar-img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e0e7ff;
        }

        .btn-purple {
            background-color: #4f46e5;
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 22px;
            border: none;
            transition: all 0.2s;
        }

        .btn-purple:hover {
            background-color: #4338ca;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
        }

        .btn-purple-outline {
            background-color: transparent;
            color: #4f46e5;
            border: 1.5px solid #4f46e5;
            font-weight: 600;
            border-radius: 10px;
            padding: 9px 20px;
            transition: all 0.2s;
        }

        .btn-purple-outline:hover {
            background-color: #eef2ff;
            color: #4338ca;
        }

        .category-pill {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 50px;
            background: #ffffff;
            color: #64748b;
            font-weight: 600;
            font-size: 0.88rem;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            transition: all 0.2s;
        }

        .category-pill:hover, .category-pill.active {
            background: #1e1b4b;
            color: #ffffff;
            border-color: #1e1b4b;
        }

        .work-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .work-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.08);
        }

        .work-card-img-wrapper {
            position: relative;
            aspect-ratio: 16/10;
            background: #f1f5f9;
            overflow: hidden;
        }

        .work-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .category-tag-badge {
            background: #eef2ff;
            color: #4f46e5;
            font-weight: 700;
            font-size: 0.72rem;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: capitalize;
            display: inline-block;
        }

        .footer-dkv {
            background-color: var(--dark-footer);
            color: #94a3b8;
            margin-top: auto;
            padding-top: 50px;
            padding-bottom: 25px;
        }

        .footer-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 18px;
        }

        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .footer-link:hover {
            color: #ffffff;
        }
    </style>
</head>
<body>

    @if (!isset($noNavbar))
    <nav class="navbar navbar-expand-lg navbar-dkv sticky-top">
        <div class="container">
            <a class="navbar-brand-logo" href="{{ route('home') }}">
                <div class="logo-box">D</div>
                <span>DKV <span style="color: #4f46e5;">Gallery</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-dkv-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-dkv-link {{ request()->routeIs('works.index', 'works.show') ? 'active' : '' }}" href="{{ route('works.index') }}">Daftar Karya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-dkv-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                    </li>
                    @auth
                        @if (Auth::user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-dkv-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-dkv-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-dkv-link {{ request()->routeIs('works.my') ? 'active' : '' }}" href="{{ route('works.my') }}">Karya Saya</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-3">
                    @auth
                        <a href="{{ route('works.create') }}" class="btn btn-sm btn-purple d-none d-md-flex align-items-center gap-2">
                            <i class="bi bi-cloud-arrow-up-fill"></i> Unggah Karya
                        </a>

                        <div class="dropdown">
                            <a class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle text-dark fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                                <img src="{{ Auth::user()->foto_profil ? media_url(Auth::user()->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->nama_lengkap) . '&background=4f46e5&color=fff' }}" alt="Profile" class="avatar-img">
                                <span class="d-none d-sm-inline">{{ Auth::user()->nama_lengkap }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                                @if (Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item py-2 fw-semibold text-primary" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard Admin</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.works.index') }}"><i class="bi bi-collection me-2"></i> Kelola Karya</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags me-2"></i> Kelola Kategori</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.users.index') }}"><i class="bi bi-people me-2"></i> Kelola Pengguna</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @else
                                    <li><a class="dropdown-item py-2 fw-semibold text-primary" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard User</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('works.my') }}"><i class="bi bi-images me-2"></i> Karya Saya</a></li>
                                @endif
                                <li><a class="dropdown-item py-2" href="{{ route('profile.show') }}"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="bi bi-pencil me-2"></i> Edit Profil</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i> Pengaturan Akun</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-purple-outline">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-purple">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    @endif

    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @if (!isset($noNavbar))
    <footer class="footer-dkv">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="logo-box">D</div>
                        <span class="text-white fw-bold fs-5">DKV <span style="color: #818cf8;">Gallery</span></span>
                    </div>
                    <p style="color: #cbd5e1; max-width: 420px; font-size: 0.9rem; line-height: 1.6;">
                        Platform apresiasi digital eksklusif untuk memamerkan dan melestarikan hasil karya orisinal siswa Desain Komunikasi Visual (DKV).
                    </p>
                </div>
                <div class="col-6 col-lg-3 offset-lg-1">
                    <h5 class="footer-title">Navigasi</h5>
                    <a href="{{ route('home') }}" class="footer-link">Beranda</a>
                    <a href="{{ route('works.index') }}" class="footer-link">Daftar Karya</a>
                    <a href="{{ route('categories.index') }}" class="footer-link">Kategori</a>
                    <a href="#" class="footer-link">Syarat & Ketentuan</a>
                </div>
                <div class="col-6 col-lg-3">
                    <h5 class="footer-title">Kontak & Media</h5>
                    <a href="#" class="footer-link"><i class="bi bi-envelope me-1"></i> Hubungi Kami</a>
                    <a href="https://instagram.com" target="_blank" class="footer-link"><i class="bi bi-instagram me-1"></i> Instagram</a>
                    <a href="https://youtube.com" target="_blank" class="footer-link"><i class="bi bi-youtube me-1"></i> YouTube</a>
                    <a href="#" class="footer-link"><i class="bi bi-building me-1"></i> Direktorat SMK</a>
                </div>
            </div>
            <div class="pt-4 border-top border-secondary border-opacity-25 text-center text-secondary small">
                © 2026 DKV Gallery. Hak Cipta Dilindungi. Ruang Apresiasi Karya Kreatif Siswa.
            </div>
        </div>
    </footer>
    @endif

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
