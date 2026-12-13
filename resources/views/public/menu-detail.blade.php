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
            <span class="eyebrow-label text-gold mb-2">
                ID: {{ $dessert->kode_dessert }} &bull; {{ $dessert->kategori }} &bull; {{ $dessert->badge_label ?: 'Signature' }}
            </span>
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
                        <div class="position-relative rounded-4 overflow-hidden border" style="aspect-ratio: 4 / 3; border-color: var(--creme-border) !important;">
                            <img src="{{ asset('uploads/desserts/' . $dessert->gambar) }}"
                                 alt="{{ $dessert->nama_dessert }}"
                                 class="w-100 h-100 object-fit-cover">
                            <span class="badge-featured-label">{{ $dessert->badge_label ?: 'Signature' }}</span>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                            <span class="badge-pastel-cat">ID: {{ $dessert->kode_dessert }} &bull; {{ $dessert->kategori }}</span>
                            <span class="floating-status-badge position-static {{ $dessert->status === 'Tersedia' ? 'badge-tersedia' : 'badge-habis' }}">
                                {{ $dessert->status }}
                            </span>
                            <span class="rating-line ms-1">
                                <i class="bi bi-star-fill text-warning"></i>
                                {{ number_format((float) ($dessert->rating ?? 4.9), 1) }}
                                <span class="text-muted-warm fw-normal">({{ (int) ($dessert->jumlah_ulasan ?? 85) }} ulasan)</span>
                            </span>
                        </div>

                        <h2 class="font-serif fw-bold fs-1 mb-2">{{ $dessert->nama_dessert }}</h2>
                        <div class="fs-2 fw-bold text-caramel mb-3">{{ $dessert->formatted_harga }}</div>

                        <p class="text-muted-warm mb-4">
                            {{ $dessert->deskripsi_singkat ?: 'Kreasi signature Crème & Co. Patisserie yang diracik menggunakan bahan impor autentik tanpa pengawet.' }}
                        </p>

                        {{-- 4-Box Spesifikasi Produk --}}
                        <div class="row g-2 mb-4">
                            <div class="col-6 col-sm-3">
                                <div class="p-2.5 rounded-3 text-center border" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;">
                                    <div class="small text-muted-warm" style="font-size: 0.72rem;">Porsi</div>
                                    <div class="fw-bold small">{{ $dessert->porsi ?: '1 Pax' }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="p-2.5 rounded-3 text-center border" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;">
                                    <div class="small text-muted-warm" style="font-size: 0.72rem;">Kalori</div>
                                    <div class="fw-bold small">{{ $dessert->kalori ?: '320 kkal' }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="p-2.5 rounded-3 text-center border" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;">
                                    <div class="small text-muted-warm" style="font-size: 0.72rem;">Ketahanan</div>
                                    <div class="fw-bold small">{{ $dessert->ketahanan ?: '2 Hari' }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3">
                                <div class="p-2.5 rounded-3 text-center border" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;">
                                    <div class="small text-muted-warm" style="font-size: 0.72rem;">Harga</div>
                                    <div class="fw-bold small text-caramel">{{ $dessert->formatted_harga }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- Komposisi Terurai Jelas --}}
                        @php
                            $ingredients = array_values(array_filter(array_map('trim', explode(',', (string) $dessert->komposisi))));
                        @endphp
                        <div class="modal-composition-box mb-4">
                            <div class="eyebrow-label mb-2" style="font-size: 0.72rem;">Komposisi Bahan Utama</div>
                            <p class="mb-2 small">{{ $dessert->komposisi }}</p>
                            @if(count($ingredients) > 1)
                                <div class="d-flex flex-wrap gap-1 pt-2 border-top" style="border-color: var(--creme-border) !important;">
                                    @foreach($ingredients as $ing)
                                        <span class="badge rounded-pill text-bg-light border fw-normal" style="color: var(--creme-espresso);">
                                            <i class="bi bi-check2 text-caramel me-1"></i>{{ rtrim($ing, '.') }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('contact', ['menu' => $dessert->nama_dessert]) }}" class="btn btn-creme-primary px-4">
                                <i class="bi bi-calendar2-check me-1"></i> Pesan Menu Ini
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
                                @include('public.partials.dessert-card', [
                                    'dessert' => $item,
                                    'slideNumber' => $loop->iteration,
                                    'showLightboxBtn' => false,
                                ])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
