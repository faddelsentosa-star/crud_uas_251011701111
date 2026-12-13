@extends('layouts.public')

@section('title', 'Kontak & Reservasi — ' . $companyProfile->nama_perusahaan)

@section('content')
    {{-- Page Header Banner --}}
    <section class="page-hero-banner">
        <div class="container position-relative" style="z-index: 2;">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb breadcrumb-creme mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kontak &amp; Reservasi</li>
                </ol>
            </nav>
            <span class="eyebrow-label text-gold mb-2">Hospitality Concierge</span>
            <h1 class="font-serif fw-bold text-white display-5 mb-2">Hubungi &amp; Reservasi Acara</h1>
            <p class="mb-0" style="color: #E6DDD4; max-width: 650px;">
                Sampaikan kebutuhan pemesanan dessert box korporat, private tasting, atau konsultasi event bersama tim kami.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4 g-lg-5">
                {{-- Kolom Kiri: Info Kontak & Peta --}}
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="luxury-card p-4 mb-4">
                        <span class="eyebrow-label mb-2">Informasi Resmi</span>
                        <h2 class="fs-3 fw-bold mb-3">{{ $companyProfile->nama_perusahaan }}</h2>

                        <div class="d-flex flex-column gap-3 small">
                            <div class="d-flex align-items-start gap-3">
                                <span class="kpi-icon-box flex-shrink-0"><i class="bi bi-geo-alt"></i></span>
                                <div>
                                    <div class="fw-bold">Alamat Butik &amp; Atelier</div>
                                    <div class="text-muted-warm">{{ $companyProfile->alamat }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <span class="kpi-icon-box flex-shrink-0"><i class="bi bi-telephone"></i></span>
                                <div>
                                    <div class="fw-bold">Telepon &amp; WhatsApp Concierge</div>
                                    <div class="text-muted-warm">{{ $companyProfile->telepon }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <span class="kpi-icon-box flex-shrink-0"><i class="bi bi-envelope"></i></span>
                                <div>
                                    <div class="fw-bold">Email Resmi</div>
                                    <div class="text-muted-warm">{{ $companyProfile->email }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <span class="kpi-icon-box flex-shrink-0"><i class="bi bi-clock"></i></span>
                                <div>
                                    <div class="fw-bold">Jam Operasional</div>
                                    <div class="text-muted-warm">{{ $companyProfile->jam_operasional }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="luxury-card p-2 overflow-hidden">
                        <iframe title="Lokasi Crème & Co. Patisserie"
                                src="https://maps.google.com/maps?q=Jalan%20Senopati%20Kebayoran%20Baru%20Jakarta%20Selatan&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                width="100%"
                                height="250"
                                style="border: 0; border-radius: 12px;"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

                {{-- Kolom Kanan: Form Kirim Pesan --}}
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="luxury-card p-4 p-lg-5">
                        <span class="eyebrow-label mb-2">Kirim Pesan Langsung</span>
                        <h2 class="fs-2 fw-bold mb-1">Formulir Pertanyaan &amp; Reservasi</h2>
                        <p class="text-muted-warm small mb-4">
                            Pesan Anda akan langsung tercatat di sistem admin kami dan segera ditindaklanjuti pada jam operasional.
                        </p>

                        @if($errors->any())
                            <div class="alert alert-danger border-0 rounded-3 small mb-4">
                                <strong>Mohon periksa kembali isian formulir Anda:</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" novalidate>
                            @csrf

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="nama_pengirim" class="form-label fw-semibold small">
                                        Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="nama_pengirim"
                                           id="nama_pengirim"
                                           value="{{ old('nama_pengirim') }}"
                                           class="form-control creme-form-control @error('nama_pengirim') is-invalid @enderror"
                                           placeholder="Contoh: Nadia Kusuma"
                                           required>
                                    @error('nama_pengirim')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold small">
                                        Alamat Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email"
                                           name="email"
                                           id="email"
                                           value="{{ old('email') }}"
                                           class="form-control creme-form-control @error('email') is-invalid @enderror"
                                           placeholder="nama@perusahaan.com"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @php
                                $defaultSubject = !empty($prefillMenu) ? 'Pemesanan Menu: ' . $prefillMenu : '';
                                $defaultBody = !empty($prefillMenu)
                                    ? 'Halo tim Crème & Co., saya tertarik memesan menu ' . $prefillMenu . '. Mohon informasi ketersediaan dan estimasi pengantaran.'
                                    : '';
                            @endphp

                            <div class="mb-3">
                                <label for="subjek" class="form-label fw-semibold small">
                                    Subjek / Keperluan <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="subjek"
                                       id="subjek"
                                       value="{{ old('subjek', $defaultSubject) }}"
                                       class="form-control creme-form-control @error('subjek') is-invalid @enderror"
                                       placeholder="Contoh: Penawaran Corporate Catering 100 Pax"
                                       required>
                                @error('subjek')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="pesan" class="form-label fw-semibold small">
                                    Detail Pesan / Reservasi <span class="text-danger">*</span>
                                </label>
                                <textarea name="pesan"
                                          id="pesan"
                                          rows="5"
                                          class="form-control creme-form-control @error('pesan') is-invalid @enderror"
                                          placeholder="Ceritakan tanggal acara, estimasi jumlah tamu, atau menu dessert yang Anda minati..."
                                          required>{{ old('pesan', $defaultBody) }}</textarea>
                                @error('pesan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-creme-primary px-4 py-3 w-100 w-sm-auto">
                                <i class="bi bi-send me-1"></i> Kirim Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
