<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Enterprise Admin — Crème & Co. Patisserie')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/creme-theme.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
<div class="admin-wrapper">
    {{-- Enterprise Fixed Deep Espresso Sidebar --}}
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="d-flex justify-content-between align-items-start mb-3 px-2">
            <div>
                <div class="font-serif fw-bold fs-4 text-white">Crème &amp; Co.</div>
                <div class="small fw-bold text-uppercase" style="font-size: 0.64rem; letter-spacing: 0.2em; color: var(--creme-gold);">
                    Enterprise Admin
                </div>
            </div>
            <button type="button" class="btn btn-sm text-white d-lg-none" id="closeSidebarBtn">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="flex-grow-1">
            <div class="sidebar-section-label">Utama</div>
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-left"><i class="bi bi-speedometer2"></i><span>Dashboard Overview</span></span>
            </a>

            <div class="sidebar-section-label">Katalog &amp; Laporan</div>
            <a href="{{ route('desserts.index') }}"
               class="sidebar-nav-link {{ request()->routeIs('desserts.index', 'desserts.edit') ? 'active' : '' }}">
                <span class="nav-left"><i class="bi bi-grid-1x2"></i><span>Menu Dessert</span></span>
            </a>
            <a href="{{ route('desserts.create') }}"
               class="sidebar-nav-link {{ request()->routeIs('desserts.create') ? 'active' : '' }}">
                <span class="nav-left"><i class="bi bi-plus-circle"></i><span>Tambah Dessert</span></span>
            </a>
            <a href="{{ route('desserts.export-pdf') }}" class="sidebar-nav-link">
                <span class="nav-left"><i class="bi bi-file-earmark-pdf"></i><span>Laporan PDF</span></span>
            </a>
            <a href="{{ route('desserts.export-excel') }}" class="sidebar-nav-link">
                <span class="nav-left"><i class="bi bi-file-earmark-spreadsheet"></i><span>Export Excel</span></span>
            </a>

            <div class="sidebar-section-label">Konten Website</div>
            <a href="{{ route('admin.company-profile.edit') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.company-profile.*') ? 'active' : '' }}">
                <span class="nav-left"><i class="bi bi-building"></i><span>Profil Perusahaan</span></span>
            </a>
            <a href="{{ route('admin.messages.index') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <span class="nav-left"><i class="bi bi-envelope-paper"></i><span>Pesan Kontak</span></span>
                @if(($unreadMessagesCount ?? 0) > 0)
                    <span class="badge rounded-pill" style="background-color: var(--creme-gold); color: var(--creme-espresso); font-size: 0.7rem;">
                        {{ $unreadMessagesCount }}
                    </span>
                @endif
            </a>
            <a href="{{ route('admin.testimonials.index') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <span class="nav-left"><i class="bi bi-chat-quote"></i><span>Testimoni Klien</span></span>
            </a>

            <div class="sidebar-section-label">Akun &amp; Situs</div>
            <a href="{{ route('admin.profile.edit') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <span class="nav-left"><i class="bi bi-person-gear"></i><span>Profil Admin</span></span>
            </a>
            <a href="{{ route('admin.api-docs') }}"
               class="sidebar-nav-link {{ request()->routeIs('admin.api-docs') ? 'active' : '' }}">
                <span class="nav-left"><i class="bi bi-braces-asterisk"></i><span>API Docs</span></span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="sidebar-nav-link">
                <span class="nav-left"><i class="bi bi-globe2"></i><span>Lihat Website</span></span>
            </a>
        </nav>

        <div class="pt-3 mt-3 border-top" style="border-color: rgba(250, 246, 241, 0.14) !important;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn w-100 text-start sidebar-nav-link mb-0" style="background: rgba(250,246,241,0.08); color: #FAF6F1;">
                    <span class="nav-left"><i class="bi bi-box-arrow-left"></i><span>Keluar Admin</span></span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-creme-outline btn-sm d-lg-none" id="openSidebarBtn">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="fs-5 fw-bold mb-0">@yield('page_title', 'Enterprise Dashboard')</h1>
                    @hasSection('breadcrumb')
                        <div class="small text-muted-warm">@yield('breadcrumb')</div>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <a href="{{ route('admin.messages.index') }}" class="btn btn-creme-outline btn-pill btn-sm px-3 position-relative d-none d-md-inline-flex align-items-center gap-1" title="Pesan Kontak Masuk">
                    <i class="bi bi-envelope"></i>
                    @if(($unreadMessagesCount ?? 0) > 0)
                        <span class="badge rounded-pill text-bg-danger" style="font-size: 0.68rem;">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-creme-outline btn-pill btn-sm px-3 d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                </a>
                <a href="{{ route('admin.profile.edit') }}" class="d-flex align-items-center gap-2 px-3 py-1.5 rounded-pill border text-decoration-none" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important; color: var(--creme-espresso);">
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold"
                          style="width: 30px; height: 30px; background-color: var(--creme-caramel); font-size: 0.78rem;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </span>
                    <span class="small fw-semibold d-none d-md-inline">{{ auth()->user()->name ?? 'Admin' }}</span>
                </a>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @yield('content')
        </main>

        <footer class="px-4 py-3 border-top small text-muted-warm d-flex flex-column flex-sm-row justify-content-between gap-2"
                style="border-color: var(--creme-border) !important; background-color: var(--creme-surface);">
            <span>UAS Rekayasa Web | Muhammad Fadel Sentosa (251011701111) - Kelas 03SIFM001</span>
            <span>Prodi Sistem Informasi UNPAM</span>
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const openBtn = document.getElementById('openSidebarBtn');
    const closeBtn = document.getElementById('closeSidebarBtn');

    if (openBtn) openBtn.addEventListener('click', () => sidebar.classList.add('show'));
    if (closeBtn) closeBtn.addEventListener('click', () => sidebar.classList.remove('show'));

    @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: @json(session('success')),
            showConfirmButton: false,
            timer: 3400,
            timerProgressBar: true,
            background: '#FFFFFF',
            color: '#2B1D19',
            iconColor: '#C67B52'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: @json(session('error')),
            showConfirmButton: false,
            timer: 3800,
            background: '#FFFFFF',
            color: '#2B1D19'
        });
    @endif
});
</script>
@stack('scripts')
</body>
</html>
