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
            <span class="eyebrow-label text-gold mb-2">Visual Showcase</span>
            <h1 class="font-serif fw-bold text-white display-5 mb-2">Galeri Sajian Patisserie</h1>
            <p class="mb-0" style="color: #E6DDD4; max-width: 650px;">
                Klik foto sajian untuk melihat pratinjau Lightbox beresolusi penuh beserta nama dan harga menu.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            {{-- Filter Kategori --}}
            <div class="d-flex flex-wrap gap-2 mb-4" id="galleryPills">
                <a href="{{ route('gallery') }}"
                   class="category-pill {{ $selectedCategory === '' || $selectedCategory === 'Semua' ? 'active' : '' }}">
                    Semua Karya
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('gallery', ['kategori' => $cat]) }}"
                       class="category-pill {{ $selectedCategory === $cat ? 'active' : '' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            {{-- Grid Galeri --}}
            <div class="row g-4">
                @forelse($desserts as $index => $dessert)
                    <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <div class="gallery-tile gallery-trigger"
                             data-index="{{ $index }}"
                             data-nama="{{ $dessert->nama_dessert }}"
                             data-kategori="{{ $dessert->kategori }}"
                             data-harga="{{ $dessert->formatted_harga }}"
                             data-komposisi="{{ $dessert->komposisi }}"
                             data-src="{{ asset('uploads/desserts/' . $dessert->gambar) }}">
                            <img src="{{ asset('uploads/desserts/' . $dessert->gambar) }}"
                                 alt="{{ $dessert->nama_dessert }}"
                                 loading="lazy">
                            <div class="gallery-tile-overlay">
                                <span class="badge-pastel-cat align-self-start mb-2">{{ $dessert->kategori }}</span>
                                <h3 class="font-serif fs-5 fw-bold text-white mb-1">{{ $dessert->nama_dessert }}</h3>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-gold">{{ $dessert->formatted_harga }}</span>
                                    <span class="small text-white-50"><i class="bi bi-arrows-fullscreen me-1"></i>Perbesar</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="luxury-card text-center py-5">
                            <p class="text-muted-warm mb-2">Belum ada foto pada kategori ini.</p>
                            <a href="{{ route('gallery') }}" class="btn btn-creme-primary">Lihat Semua Galeri</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Lightbox Modal --}}
    <div class="modal fade creme-modal" id="galleryLightboxModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background-color: var(--creme-espresso); color: #FAF6F1;">
                <div class="modal-body p-0 position-relative">
                    <button type="button"
                            class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>

                    <img id="lightboxImg" src="" alt="" class="w-100" style="max-height: 70vh; object-fit: cover;">

                    <div class="p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <span class="small fw-bold text-uppercase text-gold" id="lightboxCategory"></span>
                            <h3 class="font-serif fw-bold text-white fs-4 mb-1" id="lightboxTitle"></h3>
                            <div class="small" style="color: #D7C9BE;" id="lightboxComp"></div>
                        </div>
                        <div class="text-md-end flex-shrink-0">
                            <div class="font-serif fw-bold fs-3 text-gold mb-2" id="lightboxPrice"></div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-creme-gold-outline" id="lightboxPrev">
                                    <i class="bi bi-chevron-left"></i> Sebelumnya
                                </button>
                                <button type="button" class="btn btn-sm btn-creme-gold-outline" id="lightboxNext">
                                    Berikutnya <i class="bi bi-chevron-right"></i>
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
    const triggers = Array.from(document.querySelectorAll('.gallery-trigger'));
    const modalEl = document.getElementById('galleryLightboxModal');
    if (!triggers.length || !modalEl) return;

    const modal = new bootstrap.Modal(modalEl);
    let currentIndex = 0;

    const renderLightbox = (idx) => {
        currentIndex = (idx + triggers.length) % triggers.length;
        const el = triggers[currentIndex];
        document.getElementById('lightboxImg').src = el.dataset.src;
        document.getElementById('lightboxImg').alt = el.dataset.nama;
        document.getElementById('lightboxTitle').textContent = el.dataset.nama;
        document.getElementById('lightboxCategory').textContent = el.dataset.kategori;
        document.getElementById('lightboxPrice').textContent = el.dataset.harga;
        document.getElementById('lightboxComp').textContent = el.dataset.komposisi;
    };

    triggers.forEach((t, idx) => {
        t.addEventListener('click', () => {
            renderLightbox(idx);
            modal.show();
        });
    });

    document.getElementById('lightboxPrev').addEventListener('click', () => renderLightbox(currentIndex - 1));
    document.getElementById('lightboxNext').addEventListener('click', () => renderLightbox(currentIndex + 1));
});
</script>
@endpush
