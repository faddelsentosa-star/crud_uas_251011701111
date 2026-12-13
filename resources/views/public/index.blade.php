@extends('layouts.public')

@section('title', 'Crème & Co. Patisserie — Katalog Artisan Dessert')

@section('content')
    {{-- Sticky Transparent-to-Solid Navbar --}}
    <nav class="navbar navbar-expand-lg sticky-top creme-navbar" id="mainNavbar">
        <div class="container">
            <a class="brand-mark" href="{{ route('home') }}">
                <span class="brand-mark-title">Crème &amp; Co.</span>
                <span class="brand-mark-sub">Patisserie</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-2" style="color: var(--creme-espresso);"></i>
            </button>

            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav mx-auto gap-lg-4 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="creme-nav-link active" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="creme-nav-link" href="#katalog">Koleksi Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="creme-nav-link" href="#tentang">Tentang Kami</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    @auth
                        <a href="{{ route('desserts.index') }}" class="btn btn-creme-espresso btn-pill px-4">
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

    {{-- Editorial Hero Section --}}
    <header class="hero-section" id="beranda">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="eyebrow-label mb-3">
                        <i class="bi bi-stars"></i> Artisan Patisserie · Baked Fresh Daily
                    </span>
                    <h1 class="hero-title mb-3">
                        Kelezatan Patisserie Klasik dalam Sentuhan Editorial Modern
                    </h1>
                    <p class="fs-6 text-muted-warm mb-4" style="max-width: 520px;">
                        Setiap kreasi <strong>Crème &amp; Co. Patisserie</strong> diracik dengan mentega Prancis pilihan, cokelat couverture Belgia, serta bahan alami berkualitas tinggi yang dipanggang hangat setiap pagi.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#katalog" class="btn btn-creme-primary px-4 py-2.5">
                            Jelajahi Menu <i class="bi bi-arrow-down-right ms-1"></i>
                        </a>
                        <a href="#tentang" class="btn btn-creme-outline px-4 py-2.5">
                            Filosofi Dapur Kami
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual-wrap">
                        <div class="hero-image-card">
                            <img src="{{ asset('images/hero-patisserie.jpg') }}" alt="Koleksi Sajian Crème & Co. Patisserie">
                        </div>

                        <div class="hero-stat-float hero-stat-top">
                            <div class="font-serif fw-bold fs-4 text-caramel">{{ $totalCategories }} Kategori</div>
                            <div class="small text-muted-warm">Artisan Selection</div>
                        </div>

                        <div class="hero-stat-float hero-stat-bottom">
                            <div class="font-serif fw-bold fs-4">{{ $totalMenus }} Menu</div>
                            <div class="small text-muted-warm">{{ $availableCount }} Siap Disajikan Hari Ini</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Katalog Menu Section --}}
    <section class="py-5" id="katalog">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
                <div>
                    <span class="eyebrow-label mb-2">Katalog Menu Dessert</span>
                    <h2 class="fw-bold mb-0">Koleksi Dessert Pilihan</h2>
                </div>
                <p class="text-muted-warm mb-0 small">
                    Klik <strong>Detail Menu</strong> pada kartu sajian untuk membaca komposisi bahan lengkap.
                </p>
            </div>

            {{-- Filter Kategori Pill + Search Bar --}}
            <form method="GET" action="{{ route('home') }}" id="catalogFilterForm" class="row g-3 align-items-center mb-4">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap gap-2" id="categoryPills">
                        <button type="button"
                                class="category-pill {{ $selectedCategory === '' || $selectedCategory === 'Semua' ? 'active' : '' }}"
                                data-category="Semua">
                            Semua Menu
                        </button>
                        @foreach($categories as $cat)
                            <button type="button"
                                    class="category-pill {{ $selectedCategory === $cat ? 'active' : '' }}"
                                    data-category="{{ $cat }}">
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="kategori" id="kategoriInput" value="{{ $selectedCategory }}">
                </div>

                <div class="col-lg-4">
                    <div class="creme-search-group">
                        <i class="bi bi-search text-muted-warm"></i>
                        <input type="text"
                               name="q"
                               id="searchInput"
                               value="{{ $search }}"
                               placeholder="Cari dessert atau komposisi..."
                               autocomplete="off">
                        @if($search !== '' || $selectedCategory !== '')
                            <a href="{{ route('home') }}" class="btn btn-sm text-muted-warm border-0 p-1" title="Reset Filter">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- Grid 3 Kolom Menu Dessert --}}
            <div class="row g-4" id="dessertGrid">
                @forelse($desserts as $dessert)
                    <div class="col-12 col-md-6 col-lg-4 dessert-item"
                         data-name="{{ strtolower($dessert->nama_dessert) }}"
                         data-category="{{ $dessert->kategori }}"
                         data-comp="{{ strtolower($dessert->komposisi . ' ' . ($dessert->deskripsi_singkat ?? '')) }}">
                        <article class="dessert-card">
                            <div class="dessert-thumb-wrap">
                                <img src="{{ asset('uploads/desserts/' . $dessert->gambar) }}"
                                     alt="{{ $dessert->nama_dessert }}"
                                     loading="lazy">
                                <span class="floating-cat-badge">{{ $dessert->kategori }}</span>
                                <span class="floating-status-badge {{ $dessert->status === 'Tersedia' ? 'badge-tersedia' : 'badge-habis' }}">
                                    {{ $dessert->status }}
                                </span>
                            </div>

                            <div class="p-4 pt-3 d-flex flex-column flex-grow-1">
                                <h3 class="fs-5 fw-bold mb-1">{{ $dessert->nama_dessert }}</h3>
                                <div class="dessert-price mb-2">{{ $dessert->formatted_harga }}</div>
                                <p class="dessert-comp-snippet mb-4">
                                    {{ $dessert->komposisi }}
                                </p>

                                <div class="mt-auto">
                                    <button type="button"
                                            class="btn btn-creme-outline w-100 btn-detail-dessert"
                                            data-bs-toggle="modal"
                                            data-bs-target="#dessertDetailModal"
                                            data-nama="{{ $dessert->nama_dessert }}"
                                            data-kategori="{{ $dessert->kategori }}"
                                            data-harga="{{ $dessert->formatted_harga }}"
                                            data-status="{{ $dessert->status }}"
                                            data-deskripsi="{{ $dessert->deskripsi_singkat ?: 'Kreasi signature Crème & Co. Patisserie yang dibuat segar setiap hari.' }}"
                                            data-komposisi="{{ $dessert->komposisi }}"
                                            data-gambar="{{ asset('uploads/desserts/' . $dessert->gambar) }}">
                                        <i class="bi bi-eye me-1"></i> Detail Menu
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="admin-card text-center py-5">
                            <i class="bi bi-cup-hot fs-1 text-caramel d-block mb-2"></i>
                            <h4 class="fw-bold">Menu Dessert Tidak Ditemukan</h4>
                            <p class="text-muted-warm mb-3">Tidak ada menu yang cocok dengan pencarian atau kategori yang dipilih.</p>
                            <a href="{{ route('home') }}" class="btn btn-creme-primary">Tampilkan Semua Menu</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="d-none mt-4" id="emptyClientState">
                <div class="admin-card text-center py-5">
                    <i class="bi bi-search fs-1 text-caramel d-block mb-2"></i>
                    <h4 class="fw-bold">Tidak Ada Menu yang Cocok</h4>
                    <p class="text-muted-warm mb-0">Coba kata kunci komposisi lain atau pilih kategori <strong>Semua Menu</strong>.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Filosofi Singkat --}}
    <section class="py-5" id="tentang">
        <div class="container">
            <div class="admin-card p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="eyebrow-label mb-2">Editorial Craftsmanship</span>
                        <h3 class="fw-bold mb-2">Dapur Patisserie dengan Standar Bahan Autentik</h3>
                        <p class="text-muted-warm mb-0">
                            Mulai dari Basque Cheesecake bertekstur lumer hingga Mille Crepe 20 lapis dengan Ceremonial Uji Matcha, setiap produk melalui proses kontrol suhu dan kualitas harian agar konsisten hingga ke meja Anda.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('login') }}" class="btn btn-creme-primary px-4">
                            Kelola Katalog (Admin) <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer Wajib UAS --}}
    <footer class="creme-footer mt-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="font-serif fw-bold fs-4 text-white">Crème &amp; Co. Patisserie</div>
                    <div class="small mt-1">
                        UAS Rekayasa Web | Muhammad Fadel Sentosa (251011701111) - Kelas 03SIFM001 | Prodi Sistem Informasi UNPAM
                    </div>
                </div>
                <div class="small text-md-end" style="color: var(--creme-gold);">
                    Editorial Warm Patisserie · Laravel 12 &amp; MySQL
                </div>
            </div>
        </div>
    </footer>

    {{-- Modal Detail Dessert --}}
    <div class="modal fade creme-modal" id="dessertDetailModal" tabindex="-1" aria-labelledby="detailModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-5 bg-light">
                            <img id="modalImg" src="" alt="" class="w-100 h-100" style="object-fit: cover; min-height: 300px;">
                        </div>
                        <div class="col-md-7 p-4 p-lg-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge-pastel-cat" id="modalKategori"></span>
                                    <span class="floating-status-badge position-static" id="modalStatus"></span>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <h3 class="fw-bold mb-1 mt-1" id="detailModalTitle"></h3>
                            <div class="fs-4 fw-bold text-caramel mb-3" id="modalHarga"></div>
                            <p class="text-muted-warm small mb-3" id="modalDeskripsi"></p>

                            <div class="modal-composition-box mb-4">
                                <div class="eyebrow-label mb-1" style="font-size: 0.7rem;">Komposisi Bahan</div>
                                <p class="mb-0 small" id="modalKomposisi"></p>
                            </div>

                            <div class="mt-auto text-end">
                                <button type="button" class="btn btn-creme-espresso px-4" data-bs-dismiss="modal">
                                    Tutup Detail
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Sticky navbar scrolled effect
    const navbar = document.getElementById('mainNavbar');
    const toggleScroll = () => {
        if (window.scrollY > 24) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };
    window.addEventListener('scroll', toggleScroll);
    toggleScroll();

    // Detail Modal population
    document.querySelectorAll('.btn-detail-dessert').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('detailModalTitle').textContent = this.dataset.nama;
            document.getElementById('modalKategori').textContent = this.dataset.kategori;
            document.getElementById('modalHarga').textContent = this.dataset.harga;
            document.getElementById('modalDeskripsi').textContent = this.dataset.deskripsi;
            document.getElementById('modalKomposisi').textContent = this.dataset.komposisi;

            const modalImg = document.getElementById('modalImg');
            modalImg.src = this.dataset.gambar;
            modalImg.alt = this.dataset.nama;

            const statusBadge = document.getElementById('modalStatus');
            statusBadge.textContent = this.dataset.status;
            statusBadge.className = 'floating-status-badge position-static ' +
                (this.dataset.status === 'Tersedia' ? 'badge-tersedia' : 'badge-habis');
        });
    });

    // Live instant filter + pill click
    const pills = document.querySelectorAll('#categoryPills .category-pill');
    const searchInput = document.getElementById('searchInput');
    const kategoriInput = document.getElementById('kategoriInput');
    const cards = document.querySelectorAll('.dessert-item');
    const emptyState = document.getElementById('emptyClientState');

    let activeCat = kategoriInput.value || 'Semua';

    const applyFilter = () => {
        const keyword = (searchInput.value || '').trim().toLowerCase();
        let visible = 0;

        cards.forEach(card => {
            const catMatch = (activeCat === '' || activeCat === 'Semua' || card.dataset.category === activeCat);
            const textMatch = keyword === '' ||
                card.dataset.name.includes(keyword) ||
                card.dataset.comp.includes(keyword) ||
                card.dataset.category.toLowerCase().includes(keyword);

            if (catMatch && textMatch) {
                card.classList.remove('d-none');
                visible++;
            } else {
                card.classList.add('d-none');
            }
        });

        if (cards.length > 0 && emptyState) {
            emptyState.classList.toggle('d-none', visible > 0);
        }
    };

    pills.forEach(pill => {
        pill.addEventListener('click', function () {
            pills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            activeCat = this.dataset.category;
            kategoriInput.value = activeCat === 'Semua' ? '' : activeCat;
            applyFilter();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }
});
</script>
@endpush
