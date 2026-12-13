@php
    $slideNo = $slideNumber ?? ($loopIndex ?? 1);
    $showZoom = $showLightboxBtn ?? false;
    $ratingVal = number_format((float) ($dessert->rating ?? 4.9), 1);
    $reviewCount = (int) ($dessert->jumlah_ulasan ?? 85);
    $badgeLabel = $dessert->badge_label ?: 'Signature';
    $porsi = $dessert->porsi ?: '1 Pax';
    $kalori = $dessert->kalori ?: '320 kkal';
    $ketahanan = $dessert->ketahanan ?: '2 Hari';
@endphp

<article class="dessert-card">
    <div class="dessert-thumb-wrap">
        <img src="{{ asset('uploads/desserts/' . $dessert->gambar) }}"
             alt="{{ $dessert->nama_dessert }}"
             loading="lazy">

        <span class="floating-cat-badge">
            ID: {{ $dessert->kode_dessert }} &bull; {{ $dessert->kategori }}
        </span>

        <span class="floating-status-badge {{ $dessert->status === 'Tersedia' ? 'badge-tersedia' : 'badge-habis' }}">
            {{ $dessert->status }}
        </span>

        <span class="badge-featured-label">{{ $badgeLabel }}</span>

        @if($showZoom)
            <button type="button"
                    class="btn-lightbox-zoom gallery-zoom-trigger"
                    title="Perbesar Foto {{ $dessert->nama_dessert }}"
                    data-id="{{ $dessert->id_dessert }}"
                    data-kode="{{ $dessert->kode_dessert }}"
                    data-nama="{{ $dessert->nama_dessert }}"
                    data-kategori="{{ $dessert->kategori }}"
                    data-badge="{{ $badgeLabel }}"
                    data-harga="{{ $dessert->formatted_harga }}"
                    data-rating="{{ $ratingVal }}"
                    data-ulasan="{{ $reviewCount }}"
                    data-porsi="{{ $porsi }}"
                    data-kalori="{{ $kalori }}"
                    data-ketahanan="{{ $ketahanan }}"
                    data-komposisi="{{ $dessert->komposisi }}"
                    data-detail-url="{{ route('menu.show', $dessert->id_dessert) }}"
                    data-src="{{ asset('uploads/desserts/' . $dessert->gambar) }}">
                <i class="bi bi-arrows-fullscreen"></i>
            </button>
        @endif

        <span class="slide-number-badge">{{ str_pad((string) $slideNo, 2, '0', STR_PAD_LEFT) }}</span>
    </div>

    <div class="p-3 p-md-4 pt-3 d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
            <h3 class="fs-5 fw-bold mb-0">{{ $dessert->nama_dessert }}</h3>
            <span class="dessert-price flex-shrink-0">{{ $dessert->formatted_harga }}</span>
        </div>

        <div class="rating-line mb-2">
            <span class="text-warning"><i class="bi bi-star-fill"></i></span>
            <span>{{ $ratingVal }}</span>
            <span class="text-muted-warm fw-normal">({{ $reviewCount }} ulasan)</span>
        </div>

        <p class="dessert-comp-snippet mb-2">
            <strong>Komposisi:</strong> {{ $dessert->komposisi }}
        </p>

        <div class="spec-meta-bar mb-3">
            <strong>Porsi:</strong> {{ $porsi }} | <strong>Kalori:</strong> {{ $kalori }} | <strong>Ketahanan:</strong> {{ $ketahanan }}
        </div>

        <div class="mt-auto d-flex gap-2">
            <a href="{{ route('menu.show', $dessert->id_dessert) }}" class="btn btn-creme-espresso btn-sm flex-grow-1 py-2">
                <i class="bi bi-journal-text me-1"></i> Detail Lengkap
            </a>
            <a href="{{ route('contact', ['menu' => $dessert->nama_dessert]) }}" class="btn btn-creme-primary btn-sm px-3 py-2" title="Pesan {{ $dessert->nama_dessert }}">
                Pesan Sekarang
            </a>
        </div>
    </div>
</article>
