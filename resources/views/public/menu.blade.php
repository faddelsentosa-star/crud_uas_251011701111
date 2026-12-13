@extends('layouts.public')

@section('title', 'Katalog Menu Dessert — ' . $companyProfile->nama_perusahaan)

@section('content')
    {{-- Page Header Banner --}}
    <section class="page-hero-banner">
        <div class="container position-relative" style="z-index: 2;">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb breadcrumb-creme mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Katalog Menu</li>
                </ol>
            </nav>
            <span class="eyebrow-label text-gold mb-2">Kurasi Menu Harian</span>
            <h1 class="font-serif fw-bold text-white display-5 mb-2">Katalog Lengkap Menu Dessert</h1>
            <p class="mb-0" style="color: #E6DDD4; max-width: 660px;">
                Jelajahi seluruh koleksi sajian patisserie kami berdasarkan kategori, status ketersediaan, pencarian komposisi, dan urutan harga.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            {{-- Filter Toolbar --}}
            <form method="GET" action="{{ route('menu') }}" id="menuFilterForm" class="luxury-card p-3 p-md-4 mb-5">
                <div class="row g-3 align-items-center mb-3">
                    <div class="col-lg-5">
                        <div class="creme-search-group">
                            <i class="bi bi-search text-muted-warm"></i>
                            <input type="text"
                                   name="q"
                                   id="menuSearchInput"
                                   value="{{ $search }}"
                                   placeholder="Cari nama dessert atau bahan komposisi...">
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <select name="status" class="form-select creme-form-select" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="Tersedia" {{ $selectedStatus === 'Tersedia' ? 'selected' : '' }}>Status: Tersedia</option>
                            <option value="Habis" {{ $selectedStatus === 'Habis' ? 'selected' : '' }}>Status: Habis</option>
                        </select>
                    </div>

                    <div class="col-sm-6 col-lg-2">
                        <select name="sort" class="form-select creme-form-select" onchange="this.form.submit()">
                            <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Urut: Terbaru</option>
                            <option value="termurah" {{ $sort === 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                            <option value="termahal" {{ $sort === 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-creme-primary w-100">Filter</button>
                        @if($search !== '' || $selectedCategory !== '' || $selectedStatus !== '' || $sort !== 'terbaru')
                            <a href="{{ route('menu') }}" class="btn btn-creme-outline" title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Category Pill Buttons --}}
                <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color: var(--creme-border) !important;">
                    <a href="{{ route('menu', array_filter(['q' => $search, 'status' => $selectedStatus, 'sort' => $sort])) }}"
                       class="category-pill {{ $selectedCategory === '' || $selectedCategory === 'Semua' ? 'active' : '' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('menu', array_filter(['kategori' => $cat, 'q' => $search, 'status' => $selectedStatus, 'sort' => $sort])) }}"
                           class="category-pill {{ $selectedCategory === $cat ? 'active' : '' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            </form>

            {{-- Numbered Swipe Showcase (3 Produk per Slide: 4 Slide Penuh untuk 12 Menu) --}}
            @if($desserts->isNotEmpty())
                @php
                    $menuChunks = $desserts->chunk(3);
                    $menuTotalSlides = $menuChunks->count();
                @endphp
                <div class="mb-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <span class="eyebrow-label mb-1">Sorotan Koleksi</span>
                            <h2 class="fs-4 fw-bold mb-0">Swipe Showcase Bernomor</h2>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge-pastel-cat" id="menuSliderCounter">Slide 01 / {{ str_pad((string) $menuTotalSlides, 2, '0', STR_PAD_LEFT) }}</span>
                            <button type="button" class="slider-nav-btn" id="menuSliderPrev" aria-label="Menu Sebelumnya">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <div class="d-none d-sm-flex gap-1" id="menuSlideDots">
                                @for($ms = 1; $ms <= $menuTotalSlides; $ms++)
                                    <button type="button" class="slide-page-btn menu-page-btn {{ $ms === 1 ? 'active' : '' }}" data-slide="{{ $ms - 1 }}" style="min-width: 34px; height: 34px; font-size: 0.8rem;">
                                        {{ str_pad((string) $ms, 2, '0', STR_PAD_LEFT) }}
                                    </button>
                                @endfor
                            </div>
                            <button type="button" class="slider-nav-btn" id="menuSliderNext" aria-label="Menu Berikutnya">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="creme-slider-shell">
                        <button type="button" class="slider-nav-btn slider-side-arrow slider-side-prev d-none d-lg-inline-flex" id="menuSidePrev" aria-label="Geser Kiri">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button" class="slider-nav-btn slider-side-arrow slider-side-next d-none d-lg-inline-flex" id="menuSideNext" aria-label="Geser Kanan">
                            <i class="bi bi-chevron-right"></i>
                        </button>

                        <div class="gallery-carousel-viewport" id="menuViewport">
                            <div class="gallery-carousel-track" id="menuDessertSlider">
                                @foreach($menuChunks as $chunkIdx => $chunk)
                                    <div class="gallery-slide-page">
                                        <div class="row g-4">
                                            @foreach($chunk as $dessert)
                                                @php $num = ($chunkIdx * 3) + $loop->iteration; @endphp
                                                <div class="col-12 col-md-6 col-lg-4">
                                                    @include('public.partials.dessert-card', [
                                                        'dessert' => $dessert,
                                                        'slideNumber' => $num,
                                                        'showLightboxBtn' => false,
                                                    ])
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Grid 3 Kolom Menu --}}
            <div class="row g-4" id="menuCatalogGrid">
                @forelse($desserts as $dessert)
                    <div class="col-12 col-md-6 col-lg-4 menu-card-item"
                         data-name="{{ strtolower($dessert->nama_dessert) }}"
                         data-comp="{{ strtolower($dessert->komposisi . ' ' . ($dessert->deskripsi_singkat ?? '')) }}">
                        @include('public.partials.dessert-card', [
                            'dessert' => $dessert,
                            'slideNumber' => $loop->iteration,
                            'showLightboxBtn' => false,
                        ])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="luxury-card text-center py-5 px-3">
                            <i class="bi bi-cup-hot fs-1 text-caramel d-block mb-2"></i>
                            <h3 class="fw-bold">Menu Dessert Tidak Ditemukan</h3>
                            <p class="text-muted-warm mb-3">Tidak ada menu yang cocok dengan kriteria pencarian Anda.</p>
                            <a href="{{ route('menu') }}" class="btn btn-creme-primary">Tampilkan Seluruh Menu</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @include('public.partials.dessert-modal')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('menuSearchInput');
    const items = document.querySelectorAll('.menu-card-item');
    if (searchInput && items.length > 0) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            items.forEach(item => {
                const match = q === '' || item.dataset.name.includes(q) || item.dataset.comp.includes(q);
                item.classList.toggle('d-none', !match);
            });
        });
    }

    const viewport = document.getElementById('menuViewport');
    const track = document.getElementById('menuDessertSlider');
    const counter = document.getElementById('menuSliderCounter');
    const totalSlides = {{ isset($menuTotalSlides) ? $menuTotalSlides : 0 }};
    if (track && totalSlides > 0) {
        let cur = 0;
        const go = (idx) => {
            cur = (idx + totalSlides) % totalSlides;
            track.style.transform = `translateX(-${cur * 100}%)`;
            if (counter) {
                counter.textContent = `Slide ${String(cur + 1).padStart(2, '0')} / ${String(totalSlides).padStart(2, '0')}`;
            }
            document.querySelectorAll('.menu-page-btn').forEach((b, i) => b.classList.toggle('active', i === cur));
        };

        ['menuSliderPrev', 'menuSidePrev'].forEach(id => {
            document.getElementById(id)?.addEventListener('click', () => go(cur - 1));
        });
        ['menuSliderNext', 'menuSideNext'].forEach(id => {
            document.getElementById(id)?.addEventListener('click', () => go(cur + 1));
        });
        document.querySelectorAll('.menu-page-btn').forEach(b => {
            b.addEventListener('click', () => go(Number(b.dataset.slide)));
        });

        let startX = 0, dragging = false;
        viewport?.addEventListener('pointerdown', (e) => {
            if (e.target.closest('a, button')) return;
            startX = e.clientX; dragging = true;
        });
        viewport?.addEventListener('pointerup', (e) => {
            if (!dragging) return;
            dragging = false;
            const d = e.clientX - startX;
            if (Math.abs(d) > 45) go(d < 0 ? cur + 1 : cur - 1);
        });
    }
});
</script>
@endpush
