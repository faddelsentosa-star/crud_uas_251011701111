@extends('layouts.public')

@section('title', $dessert->nama_dessert . ' — ' . $companyProfile->nama_perusahaan)

@section('content')
    <section class="page-hero-banner">
        <div class="container position-relative" style="z-index: 2;">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb breadcrumb-creme mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('menu') }}">Katalog Menu</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $dessert->nama_dessert }}</li>
                </ol>
            </nav>
            <span class="eyebrow-label text-gold mb-2">{{ $dessert->kategori }} · ID #{{ $dessert->id_dessert }}</span>
            <h1 class="font-serif fw-bold text-white display-5 mb-2">{{ $dessert->nama_dessert }}</h1>
            <p class="mb-0" style="color: #E6DDD4; max-width: 680px;">
                {{ $dessert->deskripsi_singkat ?: 'Kreasi artisan Crème & Co. Patisserie yang dipanggang segar setiap pagi.' }}
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="luxury-card p-4 p-lg-5 mb-5">
                <div class="row g-4 g-lg-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="rounded-4 overflow-hidden border" style="aspect-ratio: 4 / 3; border-color: var(--creme-border) !important;">
                            <img src="{{ asset('uploads/desserts/' . $dessert->gambar) }}"
                                 alt="{{ $dessert->nama_dessert }}"
                                 class="w-100 h-100 object-fit-cover">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                            <span class="badge-pastel-cat">{{ $dessert->kategori }}</span>
                            <span class="floating-status-badge position-static {{ $dessert->status === 'Tersedia' ? 'badge-tersedia' : 'badge-habis' }}">
                                {{ $dessert->status }}
                            </span>
                            <span class="small text-muted-warm">ID Menu #{{ $dessert->id_dessert }}</span>
                        </div>

                        <h2 class="font-serif fw-bold fs-1 mb-2">{{ $dessert->nama_dessert }}</h2>
                        <div class="fs-2 fw-bold text-caramel mb-3">{{ $dessert->formatted_harga }}</div>

                        <p class="text-muted-warm mb-4">
                            {{ $dessert->deskripsi_singkat ?: 'Kreasi signature Crème & Co. Patisserie yang diracik menggunakan bahan impor autentik tanpa pengawet.' }}
                        </p>

                        <div class="modal-composition-box mb-4">
                            <div class="eyebrow-label mb-1" style="font-size: 0.72rem;">Komposisi Bahan Lengkap</div>
                            <p class="mb-0 small">{{ $dessert->komposisi }}</p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('contact') }}" class="btn btn-creme-primary px-4">
                                <i class="bi bi-calendar2-check me-1"></i> Pesan / Katering Acara
                            </a>
                            <a href="{{ route('menu') }}" class="btn btn-creme-outline px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if($relatedDesserts->isNotEmpty())
                <div>
                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <div>
                            <span class="eyebrow-label mb-1">Rekomendasi Lainnya</span>
                            <h3 class="fw-bold mb-0">Sajian Patisserie Lainnya</h3>
                        </div>
                        <a href="{{ route('menu') }}" class="btn btn-sm btn-creme-outline">Lihat Semua</a>
                    </div>

                    <div class="row g-4">
                        @foreach($relatedDesserts as $item)
                            <div class="col-md-4">
                                <article class="dessert-card">
                                    <div class="dessert-thumb-wrap">
                                        <img src="{{ asset('uploads/desserts/' . $item->gambar) }}" alt="{{ $item->nama_dessert }}" loading="lazy">
                                        <span class="floating-cat-badge">{{ $item->kategori }}</span>
                                    </div>
                                    <div class="p-4 pt-3 d-flex flex-column flex-grow-1">
                                        <h4 class="fs-5 fw-bold mb-1">{{ $item->nama_dessert }}</h4>
                                        <div class="dessert-price mb-3">{{ $item->formatted_harga }}</div>
                                        <a href="{{ route('menu.show', $item->id_dessert) }}" class="btn btn-creme-outline w-100 mt-auto">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
