<aside class="admin-sidebar" id="adminSidebar" data-panel-sidebar aria-label="Navigasi administrator">
    <div class="admin-sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand-link">
            <img src="{{ asset('images/dkv-logo.png') }}" alt="" class="logo-image">
            <span>DKV <strong>Gallery</strong></span>
        </a>
        <button type="button" class="admin-sidebar-close d-lg-none" id="adminSidebarClose" data-panel-sidebar-close aria-label="Tutup menu admin">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="admin-sidebar-user">
        <img src="{{ Auth::user()->foto_profil ? media_url(Auth::user()->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->nama_lengkap) . '&background=4f46e5&color=fff' }}" alt="" class="admin-user-avatar">
        <div class="admin-sidebar-user-details">
            <div class="admin-user-name text-truncate">{{ Auth::user()->nama_lengkap }}</div>
            <div class="admin-user-role">Administrator</div>
        </div>
    </div>

    <nav class="admin-sidebar-nav" aria-label="Menu admin">
        <div class="admin-nav-heading">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.works.index') }}" class="admin-nav-link {{ request()->routeIs('admin.works.*', 'works.show', 'works.edit', 'works.create') ? 'active' : '' }}">
            <i class="bi bi-images"></i>
            <span>Manajemen Karya</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            <span>Kategori</span>
        </a>
        <a href="{{ route('admin.users.index', ['role' => 'siswa']) }}" class="admin-nav-link {{ request()->routeIs('admin.users.*', 'profile.public') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Data Siswa</span>
        </a>

        <div class="admin-nav-heading admin-nav-heading-spaced">Pengaturan</div>
        <a href="{{ route('settings.index') }}" class="admin-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Pengaturan Akun</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="admin-nav-sub-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i>
            <span>Profil Admin</span>
        </a>
    </nav>

    <div class="admin-sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="admin-logout-button">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>

<button type="button" class="admin-sidebar-backdrop" data-panel-sidebar-backdrop="adminSidebar" aria-label="Tutup menu admin"></button>
