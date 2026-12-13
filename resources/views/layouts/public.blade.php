<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($companyProfile->nama_perusahaan ?? 'Crème & Co. Patisserie'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('css/creme-theme.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
    @if(!request()->routeIs('login'))
        {{-- Sticky Glassmorphism Corporate Navbar --}}
        <nav class="navbar navbar-expand-lg sticky-top creme-navbar" id="mainNavbar">
            <div class="container">
                <a class="brand-mark" href="{{ route('home') }}">
                    @if(!empty($companyProfile->logo))
                        <img src="{{ asset('uploads/company/' . $companyProfile->logo) }}"
                             alt="{{ $companyProfile->nama_perusahaan }}"
                             class="rounded-3 object-fit-cover"
                             style="width: 40px; height: 40px;">
                    @else
                        <span class="brand-monogram">C&amp;</span>
                    @endif
                    <span>
                        <span class="brand-mark-title">{{ $companyProfile->nama_perusahaan ?? 'Crème & Co.' }}</span>
                        <span class="brand-mark-sub">Luxury Artisan Patisserie</span>
                    </span>
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-2" style="color: var(--creme-espresso);"></i>
                </button>

                <div class="collapse navbar-collapse" id="publicNav">
                    <ul class="navbar-nav mx-auto gap-lg-4 mt-3 mt-lg-0">
                        <li class="nav-item">
                            <a class="creme-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="creme-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                                Profil &amp; About
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="creme-nav-link {{ request()->routeIs('menu') ? 'active' : '' }}" href="{{ route('menu') }}">
                                Katalog Menu
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="creme-nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">
                                Galeri
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="creme-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                                Kontak
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                        <a href="{{ route('about') }}" class="d-none d-xl-inline-flex align-items-center gap-2 text-decoration-none px-2 py-1 rounded-pill border" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;" title="Muhammad Fadel Sentosa (Founder & Developer)">
                            <img src="{{ asset('images/profile-fadel.jpg') }}" alt="Muhammad Fadel Sentosa" class="rounded-circle object-fit-cover" style="width: 28px; height: 28px; border: 1.5px solid var(--creme-gold);">
                            <span class="small fw-semibold" style="color: var(--creme-espresso);">M. Fadel S.</span>
                        </a>
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-creme-espresso btn-pill px-4">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-creme-espresso btn-pill px-4">
                                <i class="bi bi-person-lock me-1"></i> Login Admin
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    @endif

    @yield('content')

    @if(!request()->routeIs('login'))
        {{-- Corporate Footer 4 Kolom --}}
        <footer class="creme-footer mt-5">
            <div class="container">
                <div class="row g-4 pb-4 border-bottom" style="border-color: rgba(217, 179, 130, 0.2) !important;">
                    <div class="col-lg-4">
                        <div class="font-serif fw-bold fs-4 text-white mb-2">
                            {{ $companyProfile->nama_perusahaan ?? 'Crème & Co. Patisserie' }}
                        </div>
                        <p class="small mb-3" style="color: #D7C9BE; max-width: 340px;">
                            {{ $companyProfile->tagline ?? 'Seni Patisserie Prancis dalam Hangatnya Hospitality Modern.' }}
                        </p>
                        <div class="d-flex align-items-center gap-2 small text-gold">
                            <i class="bi bi-instagram"></i>
                            <span>{{ $companyProfile->instagram ?? '@cremeandco.patisserie' }}</span>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-2">
                        <div class="small fw-bold text-uppercase mb-3" style="letter-spacing: 0.14em; color: var(--creme-gold);">
                            Navigasi
                        </div>
                        <a href="{{ route('home') }}" class="creme-footer-link">Beranda</a>
                        <a href="{{ route('about') }}" class="creme-footer-link">Profil &amp; About</a>
                        <a href="{{ route('menu') }}" class="creme-footer-link">Katalog Menu</a>
                        <a href="{{ route('gallery') }}" class="creme-footer-link">Galeri Showcase</a>
                        <a href="{{ route('contact') }}" class="creme-footer-link">Kontak &amp; Reservasi</a>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="small fw-bold text-uppercase mb-3" style="letter-spacing: 0.14em; color: var(--creme-gold);">
                            Boutique &amp; Kontak
                        </div>
                        <div class="small mb-2"><i class="bi bi-geo-alt text-gold me-2"></i>{{ $companyProfile->alamat }}</div>
                        <div class="small mb-2"><i class="bi bi-telephone text-gold me-2"></i>{{ $companyProfile->telepon }}</div>
                        <div class="small mb-2"><i class="bi bi-envelope text-gold me-2"></i>{{ $companyProfile->email }}</div>
                        <div class="small"><i class="bi bi-clock text-gold me-2"></i>{{ $companyProfile->jam_operasional }}</div>
                    </div>

                    <div class="col-lg-3">
                        <div class="small fw-bold text-uppercase mb-3" style="letter-spacing: 0.14em; color: var(--creme-gold);">
                            Identitas Akademik UAS
                        </div>
                        <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(217, 179, 130, 0.22);">
                            <div class="fw-semibold text-white small">Muhammad Fadel Sentosa</div>
                            <div class="small mt-1">NIM: 251011701111</div>
                            <div class="small">Kelas: 03SIFM001</div>
                            <div class="small text-gold mt-1">Prodi Sistem Informasi UNPAM</div>
                        </div>
                    </div>
                </div>

                <div class="pt-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 small">
                    <span>
                        UAS Rekayasa Web | Muhammad Fadel Sentosa (251011701111) - Kelas 03SIFM001 | Prodi Sistem Informasi UNPAM
                    </span>
                    <span class="text-gold">
                        &copy; {{ date('Y') }} {{ $companyProfile->nama_perusahaan ?? 'Crème & Co. Patisserie' }}
                    </span>
                </div>
            </div>
        </footer>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof AOS !== 'undefined') {
            AOS.init({ duration: 650, once: true, offset: 40 });
        }

        const navbar = document.getElementById('mainNavbar');
        if (navbar) {
            const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 24);
            window.addEventListener('scroll', onScroll);
            onScroll();
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                confirmButtonColor: '#C67B52',
                background: '#FFFFFF',
                color: '#2B1D19'
            });
        @endif
    });
    </script>
    @stack('scripts')
</body>
</html>
