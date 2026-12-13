{{-- Shared Modal Detail Dessert untuk halaman Beranda & Katalog Menu --}}
<div class="modal fade creme-modal" id="dessertDetailModal" tabindex="-1" aria-labelledby="detailModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-5 bg-light">
                        <img id="modalImg" src="" alt="" class="w-100 h-100" style="object-fit: cover; min-height: 320px;">
                    </div>
                    <div class="col-md-7 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <span class="badge-pastel-cat" id="modalKategori"></span>
                                <span class="floating-status-badge position-static" id="modalStatus"></span>
                                <span class="small text-muted-warm" id="modalIdLabel"></span>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <h3 class="fw-bold mb-1 mt-1" id="detailModalTitle"></h3>
                        <div class="fs-4 fw-bold text-caramel mb-3" id="modalHarga"></div>
                        <p class="text-muted-warm small mb-3" id="modalDeskripsi"></p>

                        <div class="modal-composition-box mb-4">
                            <div class="eyebrow-label mb-1" style="font-size: 0.7rem;">Komposisi Bahan</div>
                            <p class="mb-0 small" id="modalKomposisi"></p>
                        </div>

                        <div class="mt-auto d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex gap-2">
                                <a id="modalDetailLink" href="{{ route('menu') }}" class="btn btn-creme-primary btn-sm px-3">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Halaman Detail
                                </a>
                                <a href="{{ route('contact') }}" class="btn btn-creme-outline btn-sm px-3">
                                    <i class="bi bi-calendar2-check me-1"></i> Pesan
                                </a>
                            </div>
                            <button type="button" class="btn btn-creme-espresso btn-sm px-4" data-bs-dismiss="modal">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-detail-dessert').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('detailModalTitle').textContent = this.dataset.nama;
            document.getElementById('modalKategori').textContent = this.dataset.kategori;
            document.getElementById('modalHarga').textContent = this.dataset.harga;
            document.getElementById('modalDeskripsi').textContent = this.dataset.deskripsi;
            document.getElementById('modalKomposisi').textContent = this.dataset.komposisi;
            document.getElementById('modalIdLabel').textContent = this.dataset.id ? 'ID #' + this.dataset.id : '';

            const detailLink = document.getElementById('modalDetailLink');
            if (detailLink && this.dataset.id) {
                detailLink.href = @json(url('/menu')) + '/' + this.dataset.id;
            }

            const modalImg = document.getElementById('modalImg');
            modalImg.src = this.dataset.gambar;
            modalImg.alt = this.dataset.nama;

            const statusBadge = document.getElementById('modalStatus');
            statusBadge.textContent = this.dataset.status;
            statusBadge.className = 'floating-status-badge position-static ' +
                (this.dataset.status === 'Tersedia' ? 'badge-tersedia' : 'badge-habis');
        });
    });
});
</script>
@endpush
