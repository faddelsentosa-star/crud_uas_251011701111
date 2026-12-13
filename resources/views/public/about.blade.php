@extends('layouts.public')

@section('title', 'Profil Perusahaan & About Us — ' . $companyProfile->nama_perusahaan)

@section('content')
    {{-- Page Header Banner --}}
    <section class="page-hero-banner">
        <div class="container position-relative" style="z-index: 2;">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb breadcrumb-creme mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
                </ol>
            </nav>
            <span class="eyebrow-label text-gold mb-2">Profil Perusahaan</span>
            <h1 class="font-serif fw-bold text-white display-5 mb-2">Kisah &amp; Dedikasi {{ $companyProfile->nama_perusahaan }}</h1>
            <p class="mb-0" style="color: #E6DDD4; max-width: 680px;">
                {{ $companyProfile->tagline }}
            </p>
        </div>
    </section>

    {{-- Sejarah & Cerita Perusahaan --}}
    <section class="py-5 my-lg-3">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="luxury-card p-2">
                        <img src="{{ asset('images/about-atelier.jpg') }}"
                             alt="Atelier {{ $companyProfile->nama_perusahaan }}"
                             class="w-100 rounded-3 object-fit-cover"
                             style="aspect-ratio: 4 / 3;">
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <span class="eyebrow-label mb-2">Sejak Tahun {{ $companyProfile->tahun_berdiri }}</span>
                    <h2 class="fw-bold fs-1 mb-3">Warisan Craftsmanship Patisserie</h2>
                    <div class="gold-divider mb-4"></div>

                    <div class="text-muted-warm mb-4" style="white-space: pre-line;">{{ $companyProfile->tentang_kami }}</div>

                    <div class="d-flex flex-wrap gap-3">
                        <div class="px-4 py-3 rounded-3 bg-white border" style="border-color: var(--creme-border) !important;">
                            <div class="font-serif fw-bold fs-3 text-caramel">{{ $totalMenus }}</div>
                            <div class="small text-muted-warm">Menu Signature</div>
                        </div>
                        <div class="px-4 py-3 rounded-3 bg-white border" style="border-color: var(--creme-border) !important;">
                            <div class="font-serif fw-bold fs-3">{{ $totalCategories }}</div>
                            <div class="small text-muted-warm">Kategori Koleksi</div>
                        </div>
                        <div class="px-4 py-3 rounded-3 bg-white border" style="border-color: var(--creme-border) !important;">
                            <div class="font-serif fw-bold fs-3 text-caramel">{{ $companyProfile->tahun_berdiri }}</div>
                            <div class="small text-muted-warm">Tahun Didirikan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi Editorial Cards --}}
    <section class="py-5" style="background-color: var(--creme-surface-soft);">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="luxury-card p-4 p-lg-5 h-100" style="background: linear-gradient(150deg, var(--creme-espresso) 0%, #442B24 100%); color: #FAF6F1;">
                        <span class="eyebrow-label text-gold mb-2">Visi Perusahaan</span>
                        <h3 class="font-serif fw-bold text-white fs-2 mb-3">Arah &amp; Aspirasi</h3>
                        <div class="gold-divider mb-4"></div>
                        <p class="mb-0 fs-6" style="color: #E6DDD4; line-height: 1.8;">
                            {{ $companyProfile->visi }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                    <div class="luxury-card p-4 p-lg-5 h-100">
                        <span class="eyebrow-label mb-2">Misi Kami</span>
                        <h3 class="font-serif fw-bold fs-2 mb-3">Komitmen Operasional</h3>
                        <div class="gold-divider mb-4"></div>

                        @php
                            $missions = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $companyProfile->misi))));
                        @endphp

                        <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                            @foreach($missions as $misiItem)
                                <li class="d-flex align-items-start gap-3">
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                                          style="width: 26px; height: 26px; background-color: var(--creme-bg); color: var(--creme-caramel); border: 1px solid var(--creme-gold);">
                                        <i class="bi bi-check2 fw-bold"></i>
                                    </span>
                                    <span class="text-muted-warm">{{ $misiItem }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Profil Tim & Pastry Leadership --}}
    <section class="py-5 my-lg-3">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 640px;" data-aos="fade-up">
                <span class="eyebrow-label mb-2">Pastry Leadership</span>
                <h2 class="fw-bold fs-1 mb-2">Tim Kurator &amp; Hospitality Kami</h2>
                <p class="text-muted-warm mb-0">Para profesional di balik ketelitian rasa, estetika penyajian, dan pelayanan tamu Crème &amp; Co.</p>
            </div>

            <div class="row g-4">
                @foreach($leadershipTeam as $member)
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                        <div class="team-card">
                            <div class="team-photo-wrap">
                                @if(!empty($member['photo']))
                                    <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}">
                                @else
                                    <div class="text-center p-4">
                                        <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center font-serif fw-bold text-gold"
                                             style="width: 112px; height: 112px; font-size: 2.35rem; border: 2px solid rgba(217,179,130,0.55); background: rgba(250,246,241,0.08);">
                                            {{ $member['initials'] ?? 'CC' }}
                                        </div>
                                        <div class="small text-uppercase fw-bold" style="letter-spacing: 0.16em; color: var(--creme-gold);">
                                            Hospitality Division
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="fs-5 fw-bold mb-1">{{ $member['name'] }}</h3>
                                <div class="small fw-semibold text-caramel mb-3">{{ $member['role'] }}</div>
                                <p class="small text-muted-warm mb-0">{{ $member['bio'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Informasi Lokasi, Jam Operasional & Kontak --}}
    <section class="py-4">
        <div class="container">
            <div class="luxury-card p-4 p-lg-5" data-aos="fade-up">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <span class="eyebrow-label mb-2">Kunjungi Butik Kami</span>
                        <h3 class="fw-bold fs-2 mb-3">Informasi Lokasi &amp; Layanan Resmi</h3>
                        <div class="row g-3 small">
                            <div class="col-md-6">
                                <div class="fw-bold mb-1"><i class="bi bi-geo-alt text-caramel me-1"></i> Alamat Atelier</div>
                                <div class="text-muted-warm">{{ $companyProfile->alamat }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="fw-bold mb-1"><i class="bi bi-clock text-caramel me-1"></i> Jam Operasional</div>
                                <div class="text-muted-warm">{{ $companyProfile->jam_operasional }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="fw-bold mb-1"><i class="bi bi-telephone text-caramel me-1"></i> Telepon Resmi</div>
                                <div class="text-muted-warm">{{ $companyProfile->telepon }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="fw-bold mb-1"><i class="bi bi-envelope text-caramel me-1"></i> Email &amp; Instagram</div>
                                <div class="text-muted-warm">{{ $companyProfile->email }} · {{ $companyProfile->instagram }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('contact') }}" class="btn btn-creme-primary px-4 py-3">
                            Kirim Pesan / Reservasi <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
