<aside class="student-sidebar" id="studentSidebar" data-panel-sidebar aria-label="Navigasi siswa">
    <div class="admin-sidebar-brand">
        <a href="{{ route('home') }}" class="admin-brand-link">
            <img src="{{ asset('images/dkv-logo.png') }}" alt="" class="logo-image">
            <span>DKV <strong>Gallery</strong></span>
        </a>
        <button type="button" class="admin-sidebar-close d-lg-none" id="studentSidebarClose" data-panel-sidebar-close aria-label="Tutup menu siswa">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="admin-sidebar-user">
        <img src="{{ Auth::user()->foto_profil ? media_url(Auth::user()->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->nama_lengkap) . '&background=4f46e5&color=fff' }}" alt="" class="admin-user-avatar">
        <div class="admin-sidebar-user-details">
            <div class="admin-user-name text-truncate">{{ Auth::user()->nama_lengkap }}</div>
            <div class="admin-user-role">Siswa · Kreator</div>
        </div>
    </div>

    <nav class="admin-sidebar-nav" aria-label="Menu siswa">
        <div class="admin-nav-heading">Menu Utama</div>
        <a href="{{ route('home') }}" class="admin-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="bi bi-house"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('works.index') }}" class="admin-nav-link {{ request()->routeIs('works.index', 'works.show') ? 'active' : '' }}">
            <i class="bi bi-images"></i>
            <span>Jelajahi Karya</span>
        </a>
        <a href="{{ route('categories.index') }}" class="admin-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            <span>Kategori</span>
        </a>

        <div class="admin-nav-heading admin-nav-heading-spaced">Karya Saya</div>
        <a href="{{ route('works.my') }}" class="admin-nav-link {{ request()->routeIs('works.my', 'works.edit') ? 'active' : '' }}">
            <i class="bi bi-collection"></i>
            <span>Kelola Karya</span>
        </a>
        <a href="{{ route('works.create') }}" class="admin-nav-link {{ request()->routeIs('works.create') ? 'active' : '' }}">
            <i class="bi bi-cloud-arrow-up"></i>
            <span>Unggah Karya</span>
        </a>
        <a href="{{ route('bookmarks.index') }}" class="admin-nav-link {{ request()->routeIs('bookmarks.*') ? 'active' : '' }}">
            <i class="bi bi-bookmark"></i>
            <span>Karya Tersimpan</span>
        </a>

        <div class="admin-nav-heading admin-nav-heading-spaced">Akun</div>
        <a href="{{ route('profile.show') }}" class="admin-nav-link {{ request()->routeIs('profile.show', 'profile.public') ? 'active' : '' }}">
            <i class="bi bi-person"></i>
            <span>Profil Saya</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="admin-nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i>
            <span>Edit Profil</span>
        </a>
        <a href="{{ route('settings.index') }}" class="admin-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Pengaturan Akun</span>
        </a>
    </nav>

    <div class="admin-sidebar-bottom">
        <a href="{{ route('profile.public', Auth::user()->username) }}" class="sidebar-website-link">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>Lihat Profil Publik</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="admin-logout-button">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>

<button type="button" class="admin-sidebar-backdrop" data-panel-sidebar-backdrop="studentSidebar" aria-label="Tutup menu siswa"></button>
