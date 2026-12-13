@extends('layouts.public')

@section('title', 'Galeri Showcase — ' . $companyProfile->nama_perusahaan)

@section('content')
    {{-- Page Header Banner --}}
    <section class="page-hero-banner">
        <div class="container position-relative" style="z-index: 2;">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb breadcrumb-creme mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Galeri</li>
                </ol>
            </nav>
            <span class="eyebrow-label text-gold mb-2">Visual Showcase &amp; Katalog Interaktif</span>
            <h1 class="font-serif fw-bold text-white display-5 mb-2">Galeri Sajian Patisserie</h1>
            <p class="mb-0" style="color: #E6DDD4; max-width: 680px;">
                Jelajahi koleksi menu dalam slider bernomor (6 produk per slide), lengkap dengan spesifikasi, komposisi, Lightbox perbesar foto, dan tautan detail lengkap.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            {{-- Filter Kategori --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div class="d-flex flex-wrap gap-2" id="galleryCategoryPills">
                    <button type="button"
                            class="category-pill gallery-cat-pill {{ $selectedCategory === '' || $selectedCategory === 'Semua' ? 'active' : '' }}"
                            data-category="Semua">
                        Semua Karya ({{ $desserts->count() }})
                    </button>
                    @foreach($categories as $cat)
                        <button type="button"
                                class="category-pill gallery-cat-pill {{ $selectedCategory === $cat ? 'active' : '' }}"
                                data-category="{{ $cat }}">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>

                <div class="small fw-semibold text-muted-warm" id="gallerySlideSummary">
                    @php
                        $totalItems = $desserts->count();
                        $totalSlides = max(1, (int) ceil($totalItems / 6));
                        $endFirst = min(6, $totalItems);
                    @endphp
                    Slide 01 / {{ str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT) }} &bull; Menampilkan Produk 1&ndash;{{ $endFirst }} dari {{ $totalItems }}
                </div>
            </div>

            {{-- Carousel Container (6 Produk per Slide: 2 Baris x 3 Kolom di Desktop) --}}
            <div class="creme-slider-shell">
                <button type="button"
                        class="slider-nav-btn slider-side-arrow slider-side-prev"
                        id="gallerySidePrev"
                        aria-label="Slide Sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button"
                        class="slider-nav-btn slider-side-arrow slider-side-next"
                        id="gallerySideNext"
                        aria-label="Slide Berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>

                <div class="gallery-carousel-viewport" id="galleryViewport">
                    <div class="gallery-carousel-track" id="galleryTrack">
                        @foreach($desserts->chunk(6) as $chunkIndex => $chunk)
                            <div class="gallery-slide-page">
                                <div class="row g-4">
                                    @foreach($chunk as $itemOffset => $dessert)
                                        @php $globalNumber = ($chunkIndex * 6) + $loop->iteration; @endphp
                                        <div class="col-12 col-md-6 col-lg-4 gallery-product-col"
                                             data-category="{{ $dessert->kategori }}">
                                            @include('public.partials.dessert-card', [
                                                'dessert' => $dessert,
                                                'slideNumber' => $globalNumber,
                                                'showLightboxBtn' => true,
                                            ])
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Navigasi Angka Slide (01, 02, ...) + Panah Bawah --}}
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-4" id="galleryPaginationBar">
                <button type="button" class="slider-nav-btn" id="galleryBottomPrev" aria-label="Slide Sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <div class="d-flex flex-wrap gap-2" id="galleryPageNumbers">
                    @for($p = 1; $p <= $totalSlides; $p++)
                        <button type="button"
                                class="slide-page-btn {{ $p === 1 ? 'active' : '' }}"
                                data-slide="{{ $p - 1 }}">
                            {{ str_pad((string) $p, 2, '0', STR_PAD_LEFT) }}
                        </button>
                    @endfor
                </div>
                <button type="button" class="slider-nav-btn" id="galleryBottomNext" aria-label="Slide Berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    {{-- Pool tersembunyi untuk menyusun ulang slide secara instan saat filter kategori dipilih --}}
    <div class="d-none" id="galleryCardTemplatePool">
        @foreach($desserts as $dessert)
            <div class="col-12 col-md-6 col-lg-4 gallery-source-card" data-category="{{ $dessert->kategori }}">
                @include('public.partials.dessert-card', [
                    'dessert' => $dessert,
                    'slideNumber' => $loop->iteration,
                    'showLightboxBtn' => true,
                ])
            </div>
        @endforeach
    </div>

    {{-- Upgraded Lightbox Modal --}}
    <div class="modal fade creme-modal" id="galleryLightboxModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background-color: var(--creme-espresso); color: #FAF6F1;">
                <div class="modal-body p-0 position-relative">
                    <button type="button"
                            class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>

                    <img id="lightboxImg" src="" alt="" class="w-100" style="max-height: 55vh; object-fit: cover;">

                    <div class="p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <span class="small fw-bold text-uppercase text-gold" id="lightboxMeta"></span>
                                <h3 class="font-serif fw-bold text-white fs-3 mb-1" id="lightboxTitle"></h3>
                                <div class="small text-gold" id="lightboxRating"></div>
                            </div>
                            <div class="font-serif fw-bold fs-3 text-gold" id="lightboxPrice"></div>
                        </div>

                        <div class="p-3 rounded-3 mb-3 small" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(217,179,130,0.28);">
                            <div class="text-gold fw-bold mb-1">Komposisi Lengkap</div>
                            <div style="color: #FAF6F1;" id="lightboxComp"></div>
                            <div class="mt-2 pt-2 border-top" style="border-color: rgba(217,179,130,0.2) !important; color: #D7C9BE;" id="lightboxSpecs"></div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-creme-gold-outline" id="lightboxPrev">
                                    <i class="bi bi-chevron-left"></i> Sebelumnya
                                </button>
                                <button type="button" class="btn btn-sm btn-creme-gold-outline" id="lightboxNext">
                                    Berikutnya <i class="bi bi-chevron-right"></i>
                                </button>
                            </div>
                            <a id="lightboxDetailLink" href="#" class="btn btn-creme-primary btn-sm px-4">
                                <i class="bi bi-journal-text me-1"></i> Lihat Detail Lengkap
                            </a>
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
    const PER_SLIDE = 6;
    const viewport = document.getElementById('galleryViewport');
    const track = document.getElementById('galleryTrack');
    const pageNumbersWrap = document.getElementById('galleryPageNumbers');
    const summaryEl = document.getElementById('gallerySlideSummary');
    const sourceCards = Array.from(document.querySelectorAll('#galleryCardTemplatePool .gallery-source-card'));
    const catPills = document.querySelectorAll('.gallery-cat-pill');
    const modalEl = document.getElementById('galleryLightboxModal');
    const lightboxModal = modalEl ? new bootstrap.Modal(modalEl) : null;

    let currentCategory = @json($selectedCategory ?: 'Semua');
    let currentSlide = 0;
    let totalSlides = Math.max(1, Math.ceil(sourceCards.length / PER_SLIDE));
    let activeTriggers = [];
    let currentLightboxIdx = 0;

    function goToSlide(idx) {
        currentSlide = Math.max(0, Math.min(totalSlides - 1, idx));
        track.style.transform = `translateX(-${currentSlide * 100}%)`;

        document.querySelectorAll('.slide-page-btn').forEach((btn, i) => {
            btn.classList.toggle('active', i === currentSlide);
        });

        const totalFiltered = activeTriggers.length;
        const startItem = totalFiltered === 0 ? 0 : (currentSlide * PER_SLIDE) + 1;
        const endItem = Math.min((currentSlide + 1) * PER_SLIDE, totalFiltered);
        const pad = (n) => String(n).padStart(2, '0');
        summaryEl.innerHTML = `Slide ${pad(currentSlide + 1)} / ${pad(totalSlides)} &bull; Menampilkan Produk ${startItem}&ndash;${endItem} dari ${totalFiltered}`;
    }

    function openLightbox(idx) {
        if (!lightboxModal || activeTriggers.length === 0) return;
        currentLightboxIdx = (idx + activeTriggers.length) % activeTriggers.length;
        const el = activeTriggers[currentLightboxIdx];

        document.getElementById('lightboxImg').src = el.dataset.src;
        document.getElementById('lightboxImg').alt = el.dataset.nama;
        document.getElementById('lightboxMeta').textContent = `ID: ${el.dataset.kode} • ${el.dataset.kategori} • ${el.dataset.badge}`;
        document.getElementById('lightboxTitle').textContent = el.dataset.nama;
        document.getElementById('lightboxRating').textContent = `★ ${el.dataset.rating} (${el.dataset.ulasan} ulasan)`;
        document.getElementById('lightboxPrice').textContent = el.dataset.harga;
        document.getElementById('lightboxComp').textContent = el.dataset.komposisi;
        document.getElementById('lightboxSpecs').textContent = `Porsi: ${el.dataset.porsi} | Kalori: ${el.dataset.kalori} | Ketahanan: ${el.dataset.ketahanan}`;
        document.getElementById('lightboxDetailLink').href = el.dataset.detailUrl;
        lightboxModal.show();
    }

    function bindVisibleTriggers() {
        activeTriggers = Array.from(track.querySelectorAll('.gallery-zoom-trigger'));
        activeTriggers.forEach((btn, idx) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                openLightbox(idx);
            });
            const cardImg = btn.closest('.dessert-thumb-wrap')?.querySelector('img');
            if (cardImg) {
                cardImg.style.cursor = 'pointer';
                cardImg.addEventListener('click', () => openLightbox(idx));
            }
        });
    }

    function rebuildSlides(category) {
        currentCategory = category;
        const filtered = sourceCards.filter(c => category === 'Semua' || c.dataset.category === category);
        totalSlides = Math.max(1, Math.ceil(filtered.length / PER_SLIDE));
        track.innerHTML = '';

        if (filtered.length === 0) {
            track.innerHTML = `<div class="gallery-slide-page"><div class="luxury-card text-center py-5"><p class="text-muted-warm mb-0">Belum ada produk pada kategori ini.</p></div></div>`;
        } else {
            for (let s = 0; s < totalSlides; s++) {
                const page = document.createElement('div');
                page.className = 'gallery-slide-page';
                const row = document.createElement('div');
                row.className = 'row g-4';
                const slice = filtered.slice(s * PER_SLIDE, (s + 1) * PER_SLIDE);
                slice.forEach((origCard, offset) => {
                    const clone = origCard.cloneNode(true);
                    const badge = clone.querySelector('.slide-number-badge');
                    if (badge) badge.textContent = String(s * PER_SLIDE + offset + 1).padStart(2, '0');
                    row.appendChild(clone);
                });
                page.appendChild(row);
                track.appendChild(page);
            }
        }

        pageNumbersWrap.innerHTML = '';
        for (let i = 0; i < totalSlides; i++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'slide-page-btn' + (i === 0 ? ' active' : '');
            btn.dataset.slide = String(i);
            btn.textContent = String(i + 1).padStart(2, '0');
            btn.addEventListener('click', () => goToSlide(i));
            pageNumbersWrap.appendChild(btn);
        }

        bindVisibleTriggers();
        goToSlide(0);
    }

    // Category filter click
    catPills.forEach(pill => {
        pill.addEventListener('click', function () {
            catPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            rebuildSlides(this.dataset.category);
        });
    });

    // Side & bottom prev/next buttons
    ['gallerySidePrev', 'galleryBottomPrev'].forEach(id => {
        const btn = document.getElementById(id);
        if (btn) btn.addEventListener('click', () => goToSlide((currentSlide - 1 + totalSlides) % totalSlides));
    });
    ['gallerySideNext', 'galleryBottomNext'].forEach(id => {
        const btn = document.getElementById(id);
        if (btn) btn.addEventListener('click', () => goToSlide((currentSlide + 1) % totalSlides));
    });

    // Touch & pointer drag swipe support
    let startX = 0;
    let isDragging = false;
    viewport.addEventListener('pointerdown', (e) => {
        if (e.target.closest('a, button')) return;
        startX = e.clientX;
        isDragging = true;
    });
    viewport.addEventListener('pointerup', (e) => {
        if (!isDragging) return;
        isDragging = false;
        const delta = e.clientX - startX;
        if (Math.abs(delta) > 45) {
            goToSlide(delta < 0 ? currentSlide + 1 : currentSlide - 1);
        }
    });

    // Lightbox navigation
    document.getElementById('lightboxPrev')?.addEventListener('click', () => openLightbox(currentLightboxIdx - 1));
    document.getElementById('lightboxNext')?.addEventListener('click', () => openLightbox(currentLightboxIdx + 1));

    // Initial bind (and apply initial category if ?kategori= set)
    if (currentCategory && currentCategory !== 'Semua') {
        rebuildSlides(currentCategory);
    } else {
        bindVisibleTriggers();
        document.querySelectorAll('.slide-page-btn').forEach(btn => {
            btn.addEventListener('click', () => goToSlide(Number(btn.dataset.slide)));
        });
        goToSlide(0);
    }
});
</script>
@endpush
