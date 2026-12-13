<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DKV Gallery - Ruang Apresiasi Karya Kreatif Siswa' }}</title>
    <!-- Google Font Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('layouts.partials.styles')
    @stack('styles')
</head>
<body>

    @php
        $isAdminLayout = !isset($noNavbar)
            && Auth::check()
            && Auth::user()->role === 'admin'
            && request()->routeIs(
                'admin.*',
                'works.show',
                'works.edit',
                'works.create',
                'profile.show',
                'profile.edit',
                'profile.public',
                'settings.*'
            );
        $isStudentLayout = !isset($noNavbar)
            && Auth::check()
            && Auth::user()->role === 'siswa';
        $isPanelLayout = $isAdminLayout || $isStudentLayout;
        $sidebarId = $isAdminLayout ? 'adminSidebar' : 'studentSidebar';
    @endphp

    @if ($isPanelLayout)
        <div class="{{ $isAdminLayout ? 'admin-layout' : 'student-layout' }}">
            @if ($isAdminLayout)
                @include('admin.partials.sidebar')
            @else
                @include('user.partials.sidebar')
            @endif
            <div class="{{ $isAdminLayout ? 'admin-main' : 'student-main' }}">
                <div class="admin-mobile-header d-lg-none">
                    <button type="button" class="admin-sidebar-open" id="{{ $isAdminLayout ? 'adminSidebarOpen' : 'studentSidebarOpen' }}" data-panel-sidebar-open="{{ $sidebarId }}" aria-controls="{{ $sidebarId }}" aria-expanded="false" aria-label="Buka menu navigasi">
                        <i class="bi bi-list"></i>
                    </button>
                    <span class="admin-mobile-title">{{ $isAdminLayout ? 'Panel Administrator' : 'Panel Kreator' }}</span>
                </div>
    @elseif (!isset($noNavbar))
        @include('layouts.partials.navbar')
    @endif

    @include('layouts.partials.flash-messages')

    <main class="flex-grow-1 {{ $isPanelLayout ? ($isAdminLayout ? 'admin-main-content' : 'student-main-content') : '' }}">
        @yield('content')
    </main>

    @if ($isPanelLayout)
            </div>
        </div>
    @elseif (!isset($noNavbar))
        @include('layouts.partials.footer')
    @endif

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if ($isPanelLayout)
        @include('layouts.partials.scripts.panel-sidebar')
    @endif
    @stack('scripts')
</body>
</html>

