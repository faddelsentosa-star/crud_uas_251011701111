@extends('layouts.public')

@section('title', $companyProfile->nama_perusahaan . ' — Luxury Corporate & Hospitality Patisserie')

@section('content')
    {{-- Full-Height Luxury Hero Section --}}
    <section class="luxury-hero">
        <img src="{{ asset('images/hero-patisserie.jpg') }}" alt="{{ $companyProfile->nama_perusahaan }}" class="luxury-hero-bg">
        <div class="luxury-hero-overlay"></div>

        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7" data-aos="fade-up">
                    <span class="eyebrow-label text-gold mb-3">
                        <i class="bi bi-award"></i> Maison de Pâtisserie · Sejak {{ $companyProfile->tahun_berdiri }}
                    </span>

                    <h1 class="luxury-hero-title mb-3">
                        {{ $companyProfile->tagline }}
                    </h1>

                    <p class="fs-6 mb-4" style="color: #E6DDD4; max-width: 600px;">
                        {{ $companyProfile->deskripsi_hero }}
                    </p>

                    <div class="d-flex flex-wrap gap-3 mb-5">
                        <a href="{{ route('menu') }}" class="btn btn-creme-primary px-4 py-3">
                            Jelajahi Menu <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('about') }}" class="btn btn-creme-gold-outline px-4 py-3">
                            Tentang Kami
                        </a>
                    </div>

                    {{-- Statistik Pencapaian --}}
                    <div class="hero-metric-strip">
                        <div class="row g-3 text-center text-sm-start">
                            <div class="col-4">
                                <div class="font-serif fw-bold fs-3 text-white">{{ $totalMenus }}+</div>
                                <div class="small" style="color: #D7C9BE;">Menu Artisan ({{ $totalCategories }} Kategori)</div>
                            </div>
                            <div class="col-4 border-start" style="border-color: rgba(217, 179, 130, 0.25) !important;">
                                <div class="font-serif fw-bold fs-3 text-gold">{{ $companyProfile->tahun_berdiri }}</div>
                                <div class="small" style="color: #D7C9BE;">Tahun Berdiri Atelier</div>
                            </div>
                            <div class="col-4 border-start" style="border-color: rgba(217, 179, 130, 0.25) !important;">
                                <div class="font-serif fw-bold fs-3 text-white">4.9/5</div>
                                <div class="small" style="color: #D7C9BE;">Kepuasan Klien Korporat</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-block" data-aos="fade-left" data-aos-delay="120">
                    <div class="hero-editorial-frame">
                        <img src="{{ asset('images/about-atelier.jpg') }}" alt="Atelier Crème & Co. Patisserie">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Preview Profil / About Us --}}
    <section class="py-5 my-lg-4">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="luxury-card p-2">
                        <img src="{{ asset('images/about-atelier.jpg') }}"
                             alt="Profil Crème & Co. Patisserie"
                             class="w-100 rounded-3 object-fit-cover"
                             style="aspect-ratio: 4/3;">
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <span class="eyebrow-label mb-2">Tentang Perusahaan</span>
                    <h2 class="fw-bold fs-1 mb-3">Keanggunan Tradisi Prancis, Dedikasi Hospitality Modern</h2>
                    <div class="gold-divider mb-4"></div>

                    <p class="text-muted-warm mb-4" style="white-space: pre-line;">
                        {{ \Illuminate\Support\Str::limit($companyProfile->tentang_kami, 360) }}
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border bg-white" style="border-color: var(--creme-border) !important;">
                                <div class="fw-bold small text-caramel mb-1">Visi Kami</div>
                                <div class="small text-muted-warm">{{ \Illuminate\Support\Str::limit($companyProfile->visi, 105) }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border bg-white" style="border-color: var(--creme-border) !important;">
                                <div class="fw-bold small text-caramel mb-1">Kapasitas Sajian</div>
                                <div class="small text-muted-warm">{{ $availableCount }} dari {{ $totalMenus }} menu siap dipesan hari ini.</div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="btn btn-creme-espresso px-4">
                        Baca Profil Lengkap <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Signature Menu Unggulan (Numbered Swipe Slider 01, 02, ...) --}}
    <section class="py-5" style="background-color: var(--creme-surface-soft);">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4" data-aos="fade-up">
                <div>
                    <span class="eyebrow-label mb-2">Koleksi Signature</span>
                    <h2 class="fw-bold fs-1 mb-1">Menu Dessert Unggulan</h2>
                    <p class="text-muted-warm mb-0">Geser atau gunakan tombol panah untuk menjelajahi sajian favorit kami.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge-pastel-cat me-1" id="homeSliderCounter">01 / {{ str_pad((string) $signatureDesserts->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    <button type="button" class="slider-nav-btn" id="homeSliderPrev" aria-label="Menu Sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="slider-nav-btn" id="homeSliderNext" aria-label="Menu Berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                    <a href="{{ route('menu') }}" class="btn btn-creme-outline px-3 ms-1">
                        Semua ({{ $totalMenus }}) <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="creme-slider-shell">
                <button type="button" class="slider-nav-btn slider-side-arrow slider-side-prev d-none d-lg-inline-flex" id="homeSidePrev" aria-label="Geser Kiri">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="slider-nav-btn slider-side-arrow slider-side-next d-none d-lg-inline-flex" id="homeSideNext" aria-label="Geser Kanan">
                    <i class="bi bi-chevron-right"></i>
                </button>

                <div class="creme-slider-track" id="homeDessertSlider">
                    @foreach($signatureDesserts as $dessert)
                        <div class="creme-slider-slide">
                            <article class="dessert-card">
                                <div class="dessert-thumb-wrap">
                                    <img src="{{ asset('uploads/desserts/' . $dessert->gambar) }}"
                                         alt="{{ $dessert->nama_dessert }}"
                                         loading="lazy">
                                    <span class="floating-cat-badge">{{ $dessert->kategori }}</span>
                                    <span class="floating-status-badge {{ $dessert->status === 'Tersedia' ? 'badge-tersedia' : 'badge-habis' }}">
                                        {{ $dessert->status }}
                                    </span>
                                    <span class="slide-number-badge">{{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                </div>

                                <div class="p-4 pt-3 d-flex flex-column flex-grow-1">
                                    <h3 class="fs-5 fw-bold mb-1">{{ $dessert->nama_dessert }}</h3>
                                    <div class="dessert-price mb-2">{{ $dessert->formatted_harga }}</div>
                                    <p class="dessert-comp-snippet mb-4">{{ $dessert->komposisi }}</p>

                                    <div class="mt-auto d-flex gap-2">
                                        <button type="button"
                                                class="btn btn-creme-outline flex-grow-1 btn-detail-dessert"
                                                data-bs-toggle="modal"
                                                data-bs-target="#dessertDetailModal"
                                                data-id="{{ $dessert->id_dessert }}"
                                                data-nama="{{ $dessert->nama_dessert }}"
                                                data-kategori="{{ $dessert->kategori }}"
                                                data-harga="{{ $dessert->formatted_harga }}"
                                                data-status="{{ $dessert->status }}"
                                                data-deskripsi="{{ $dessert->deskripsi_singkat ?: 'Kreasi signature Crème & Co. Patisserie yang dibuat segar setiap hari.' }}"
                                                data-komposisi="{{ $dessert->komposisi }}"
                                                data-gambar="{{ asset('uploads/desserts/' . $dessert->gambar) }}">
                                            <i class="bi bi-eye me-1"></i> Quick View
                                        </button>
                                        <a href="{{ route('menu.show', $dessert->id_dessert) }}" class="btn btn-creme-espresso px-3" title="Halaman Detail Lengkap">
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Section Keunggulan Perusahaan (Why Choose Us) --}}
    <section class="py-5 my-lg-3">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 660px;" data-aos="fade-up">
                <span class="eyebrow-label mb-2">Keunggulan Kami</span>
                <h2 class="fw-bold fs-1 mb-2">Standar Kualitas Kelas Atas di Setiap Sajian</h2>
                <p class="text-muted-warm mb-0">
                    Empat pilar utama yang menjaga konsistensi rasa dan reputasi {{ $companyProfile->nama_perusahaan }}.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-sm-6 col-lg-3" data-aos="fade-up">
                    <div class="pillar-card">
                        <span class="pillar-icon"><i class="bi bi-gem"></i></span>
                        <h3 class="fs-5 fw-bold mb-2">Bahan Impor Premium</h3>
                        <p class="small text-muted-warm mb-0">
                            Mentega kultur Prancis, cokelat couverture Belgia 70%, ceremonial Uji matcha, dan vanilla bean Madagascar asli.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="75">
                    <div class="pillar-card">
                        <span class="pillar-icon"><i class="bi bi-award"></i></span>
                        <h3 class="fs-5 fw-bold mb-2">Artisan Pastry Chef</h3>
                        <p class="small text-muted-warm mb-0">
                            Dipimpin oleh tim pastry chef berpengalaman di dapur hotel bintang lima dan atelier Eropa.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="150">
                    <div class="pillar-card">
                        <span class="pillar-icon"><i class="bi bi-shield-check"></i></span>
                        <h3 class="fs-5 fw-bold mb-2">Higienis &amp; Fresh Daily</h3>
                        <p class="small text-muted-warm mb-0">
                            Diproduksi setiap pagi dalam batch terkontrol tanpa bahan pengawet maupun pemanis buatan.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="225">
                    <div class="pillar-card">
                        <span class="pillar-icon"><i class="bi bi-building-check"></i></span>
                        <h3 class="fs-5 fw-bold mb-2">Corporate Hospitality</h3>
                        <p class="small text-muted-warm mb-0">
                            Layanan khusus dessert table, bingkisan eksekutif, dan katering acara resmi dengan pengiriman terjadwal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Testimoni Klien (Dinamis dari Database) --}}
    <section class="py-5" style="background-color: var(--creme-surface-soft);">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 640px;" data-aos="fade-up">
                <span class="eyebrow-label mb-2">Suara Klien &amp; Mitra</span>
                <h2 class="fw-bold fs-1 mb-2">Dipercaya Klien Individu &amp; Korporat</h2>
                <p class="text-muted-warm mb-0">Pengalaman nyata para tamu dan mitra acara bersama Crème &amp; Co. Patisserie.</p>
            </div>

            <div class="row g-4">
                @foreach($testimonials as $item)
                    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                        <div class="testimonial-card">
                            <div class="text-gold mb-3">
                                @for($s = 1; $s <= 5; $s++)
                                    <i class="bi {{ $s <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <p class="small text-muted-warm flex-grow-1 mb-4">
                                “{{ $item->isi_testimoni }}”
                            </p>
                            <div class="pt-3 border-top" style="border-color: var(--creme-border) !important;">
                                <div class="fw-bold small">{{ $item->nama_klien }}</div>
                                <div class="text-muted-warm" style="font-size: 0.78rem;">{{ $item->jabatan }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Banner menuju Kontak --}}
    <section class="py-5">
        <div class="container" data-aos="zoom-in">
            <div class="cta-luxury-banner">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="eyebrow-label text-gold mb-2">Reservasi &amp; Layanan Korporat</span>
                        <h2 class="font-serif fw-bold text-white fs-1 mb-2">
                            Rencanakan Jamuan Istimewa Bersama Crème &amp; Co.
                        </h2>
                        <p class="mb-0" style="color: #E6DDD4; max-width: 640px;">
                            Konsultasikan kebutuhan dessert table, paket corporate hampers, atau sesi private tasting langsung bersama tim hospitality kami.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('contact') }}" class="btn btn-creme-primary px-4 py-3">
                            Hubungi &amp; Reservasi <i class="bi bi-calendar2-check ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('public.partials.dessert-modal')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const track = document.getElementById('homeDessertSlider');
    const counter = document.getElementById('homeSliderCounter');
    const total = {{ $signatureDesserts->count() }};
    if (!track || total === 0) return;

    const getStep = () => {
        const firstSlide = track.querySelector('.creme-slider-slide');
        return firstSlide ? firstSlide.getBoundingClientRect().width + 24 : 360;
    };

    const updateCounter = () => {
        if (!counter) return;
        const idx = Math.min(total, Math.max(1, Math.round(track.scrollLeft / getStep()) + 1));
        counter.textContent = String(idx).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
    };

    const slideBy = (dir) => {
        track.scrollBy({ left: dir * getStep(), behavior: 'smooth' });
    };

    ['homeSliderPrev', 'homeSidePrev'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('click', () => slideBy(-1));
    });
    ['homeSliderNext', 'homeSideNext'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('click', () => slideBy(1));
    });

    track.addEventListener('scroll', updateCounter, { passive: true });
});
</script>
@endpush
