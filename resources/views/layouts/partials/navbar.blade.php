<nav class="navbar navbar-expand-lg navbar-dkv sticky-top">
    <div class="container">
        <a class="navbar-brand-logo" href="{{ route('home') }}">
            <img src="{{ asset('images/dkv-logo.png') }}" alt="" class="logo-image">
            <span>DKV <span style="color: #4f46e5;">Gallery</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-dkv-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Dashboard</a>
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
                                <li><a class="dropdown-item py-2" href="{{ route('works.my') }}"><i class="bi bi-images me-2"></i> Karya Saya</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('bookmarks.index') }}"><i class="bi bi-bookmark me-2"></i> Karya Tersimpan</a></li>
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
