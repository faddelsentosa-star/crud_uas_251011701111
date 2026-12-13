@extends('layouts.admin')

@section('title', 'Pesan Kontak — Crème & Co. Patisserie')
@section('page_title', 'Manajemen Pesan Kontak')
@section('breadcrumb', 'Konten Website / Pesan Masuk Pengunjung')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="kpi-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted-warm fw-semibold">Total Pesan</div>
                    <div class="font-serif fw-bold fs-3">{{ $totalMessages }}</div>
                </div>
                <span class="kpi-icon-box"><i class="bi bi-inboxes"></i></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="kpi-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted-warm fw-semibold">Belum Dibaca (Baru)</div>
                    <div class="font-serif fw-bold fs-3 text-caramel">{{ $unreadCount }}</div>
                </div>
                <span class="kpi-icon-box"><i class="bi bi-envelope-exclamation"></i></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="kpi-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted-warm fw-semibold">Sudah Dibaca</div>
                    <div class="font-serif fw-bold fs-3">{{ $readCount }}</div>
                </div>
                <span class="kpi-icon-box"><i class="bi bi-envelope-check"></i></span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fs-5 fw-bold mb-0">Daftar Pesan Masuk dari Halaman Kontak</h2>
            <span class="small text-muted-warm">Klik ikon mata untuk membaca isi pesan lengkap</span>
        </div>

        <div class="table-responsive">
            <table id="messagesTable" class="table creme-table align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th>Pengirim</th>
                        <th>Subjek &amp; Cuplikan</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th class="text-center" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $index => $msg)
                        <tr>
                            <td class="fw-semibold text-muted-warm">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold">{{ $msg->nama_pengirim }}</div>
                                <div class="small text-muted-warm">{{ $msg->email }}</div>
                            </td>
                            <td style="max-width: 340px;">
                                <div class="fw-semibold">{{ $msg->subjek }}</div>
                                <div class="small text-muted-warm text-truncate" style="max-width: 320px;">
                                    {{ $msg->pesan }}
                                </div>
                            </td>
                            <td class="small text-muted-warm">
                                {{ $msg->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                            </td>
                            <td>
                                @if(!$msg->is_read)
                                    <span class="badge rounded-pill" style="background-color: var(--creme-caramel); color: #fff;">Baru</span>
                                @else
                                    <span class="badge rounded-pill" style="background-color: var(--creme-success-bg); color: var(--creme-success);">Dibaca</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-creme-outline px-2.5 py-1 btn-read-message"
                                            data-bs-toggle="modal"
                                            data-bs-target="#readMessageModal"
                                            data-id="{{ $msg->id }}"
                                            data-nama="{{ $msg->nama_pengirim }}"
                                            data-email="{{ $msg->email }}"
                                            data-subjek="{{ $msg->subjek }}"
                                            data-pesan="{{ $msg->pesan }}"
                                            data-waktu="{{ $msg->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' }}"
                                            data-read="{{ $msg->is_read ? '1' : '0' }}"
                                            data-read-url="{{ route('admin.messages.read', $msg->id) }}"
                                            title="Baca Pesan">
                                        <i class="bi bi-eye text-caramel"></i>
                                    </button>

                                    @if(!$msg->is_read)
                                        <form action="{{ route('admin.messages.read', $msg->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-creme-outline px-2.5 py-1" title="Tandai Sudah Dibaca">
                                                <i class="bi bi-check2-all text-success"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.messages.destroy', $msg->id) }}"
                                          method="POST"
                                          class="d-inline delete-message-form"
                                          data-name="{{ $msg->nama_pengirim }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm px-2.5 py-1 border-0"
                                                style="background-color: var(--creme-danger-bg); color: var(--creme-danger); border-radius: 8px;"
                                                title="Hapus Pesan">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Baca Detail Pesan --}}
    <div class="modal fade creme-modal" id="readMessageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom" style="border-color: var(--creme-border) !important;">
                    <div>
                        <span class="eyebrow-label" style="font-size: 0.68rem;">Detail Pesan Masuk</span>
                        <h5 class="modal-title font-serif fw-bold mb-0" id="msgModalSubjek"></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3 small">
                        <div><strong>Pengirim:</strong> <span id="msgModalNama"></span></div>
                        <div><strong>Email:</strong> <span id="msgModalEmail"></span></div>
                        <div><strong>Dikirim:</strong> <span id="msgModalWaktu"></span></div>
                    </div>

                    <div class="modal-composition-box">
                        <div class="eyebrow-label mb-1" style="font-size: 0.68rem;">Isi Pesan</div>
                        <p class="mb-0 small" id="msgModalPesan" style="white-space: pre-line;"></p>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--creme-border) !important;">
                    <form id="msgMarkReadForm" action="" method="POST" class="d-none">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-creme-primary btn-sm px-3">
                            <i class="bi bi-check2-all me-1"></i> Tandai Sudah Dibaca
                        </button>
                    </form>
                    <button type="button" class="btn btn-creme-espresso btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#messagesTable').DataTable({
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ entri",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ pesan",
            infoEmpty: "Belum ada pesan masuk",
            zeroRecords: "Tidak ada pesan yang cocok",
            paginate: { next: "›", previous: "‹" }
        },
        pageLength: 10,
        order: []
    });

    $(document).on('click', '.btn-read-message', function () {
        $('#msgModalSubjek').text(this.dataset.subjek);
        $('#msgModalNama').text(this.dataset.nama);
        $('#msgModalEmail').text(this.dataset.email);
        $('#msgModalWaktu').text(this.dataset.waktu);
        $('#msgModalPesan').text(this.dataset.pesan);

        const markForm = document.getElementById('msgMarkReadForm');
        if (this.dataset.read === '0') {
            markForm.action = this.dataset.readUrl;
            markForm.classList.remove('d-none');
        } else {
            markForm.classList.add('d-none');
        }
    });

    $(document).on('submit', '.delete-message-form', function (e) {
        e.preventDefault();
        const form = this;
        const name = $(this).data('name');
        Swal.fire({
            title: 'Hapus Pesan Kontak?',
            html: 'Pesan dari <strong>' + $('<div>').text(name).html() + '</strong> akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#B43B3B',
            cancelButtonColor: '#6E5D56',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((r) => { if (r.isConfirmed) form.submit(); });
    });
});
</script>
@endpush
