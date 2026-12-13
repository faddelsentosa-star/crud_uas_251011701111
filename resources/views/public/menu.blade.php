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

            {{-- Grid 3 Kolom Menu --}}
            <div class="row g-4" id="menuCatalogGrid">
                @forelse($desserts as $dessert)
                    <div class="col-12 col-md-6 col-lg-4 menu-card-item"
                         data-name="{{ strtolower($dessert->nama_dessert) }}"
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
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <h3 class="fs-5 fw-bold mb-0">{{ $dessert->nama_dessert }}</h3>
                                    <span class="small text-muted-warm">#{{ $dessert->id_dessert }}</span>
                                </div>
                                <div class="dessert-price mb-2">{{ $dessert->formatted_harga }}</div>
                                <p class="dessert-comp-snippet mb-4">{{ $dessert->komposisi }}</p>

                                <div class="mt-auto">
                                    <button type="button"
                                            class="btn btn-creme-outline w-100 btn-detail-dessert"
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
                                        <i class="bi bi-eye me-1"></i> Detail Menu
                                    </button>
                                </div>
                            </div>
                        </article>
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
});
</script>
@endpush
