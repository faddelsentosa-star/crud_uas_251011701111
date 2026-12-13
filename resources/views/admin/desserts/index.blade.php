@extends('layouts.admin')

@section('title', 'Manajemen Menu Dessert — Crème & Co. Patisserie')
@section('page_title', 'Manajemen Menu Dessert')
@section('breadcrumb', 'Dashboard Admin / Katalog Dessert')

@section('content')
    {{-- 4 KPI Summary Cards --}}
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-muted-warm">Total Menu</span>
                    <span class="kpi-icon-box"><i class="bi bi-cake2"></i></span>
                </div>
                <div class="font-serif fw-bold fs-2">{{ $totalMenus }}</div>
                <div class="small text-muted-warm">Sajian terdaftar</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-muted-warm">Kategori Aktif</span>
                    <span class="kpi-icon-box"><i class="bi bi-tags"></i></span>
                </div>
                <div class="font-serif fw-bold fs-2">{{ $activeCategories }}</div>
                <div class="small text-muted-warm">Koleksi artisan</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-muted-warm">Menu Tersedia</span>
                    <span class="kpi-icon-box"><i class="bi bi-check2-circle"></i></span>
                </div>
                <div class="font-serif fw-bold fs-2">{{ $availableMenus }}</div>
                <div class="small text-muted-warm">Siap disajikan</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-muted-warm">Rata-rata Harga</span>
                    <span class="kpi-icon-box"><i class="bi bi-cash-coin"></i></span>
                </div>
                <div class="font-serif fw-bold fs-2 text-caramel">Rp {{ number_format($averagePrice, 0, ',', '.') }}</div>
                <div class="small text-muted-warm">Estimasi menu</div>
            </div>
        </div>
    </div>

    {{-- DataTables Card --}}
    <div class="admin-card">
        {{-- Action Bar --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('desserts.create') }}" class="btn btn-creme-primary">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Dessert
                </a>
                <a href="{{ route('desserts.export-pdf') }}" class="btn btn-creme-espresso">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('desserts.export-excel') }}" class="btn btn-creme-outline" style="border-color: var(--creme-gold);">
                    <i class="bi bi-file-earmark-excel me-1 text-success"></i> Export Excel
                </a>
            </div>
            <div class="small text-muted-warm">
                Total: <strong>{{ $totalMenus }}</strong> data menu dessert
            </div>
        </div>

        {{-- Filter Cepat Per Kategori --}}
        <div class="d-flex flex-wrap align-items-center gap-2 pb-3 mb-3 border-bottom" style="border-color: var(--creme-border) !important;">
            <span class="small fw-semibold text-muted-warm me-1"><i class="bi bi-funnel me-1"></i>Filter Kategori:</span>
            <button type="button" class="category-pill active quick-cat-filter" data-category="">Semua</button>
            @foreach($categories as $cat)
                <button type="button" class="category-pill quick-cat-filter" data-category="{{ $cat }}">{{ $cat }}</button>
            @endforeach
        </div>

        <div class="table-responsive">
            <table id="dessertsTable" class="table creme-table align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th style="width: 84px;">Foto</th>
                        <th>Nama Dessert</th>
                        <th>Kategori</th>
                        <th>Komposisi</th>
                        <th class="text-end">Harga</th>
                        <th>Status</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($desserts as $index => $dessert)
                        <tr>
                            <td class="fw-semibold text-muted-warm">{{ $index + 1 }}</td>
                            <td>
                                <img src="{{ asset('uploads/desserts/' . $dessert->gambar) }}"
                                     alt="{{ $dessert->nama_dessert }}"
                                     class="table-thumb">
                            </td>
                            <td>
                                <div class="fw-bold">{{ $dessert->nama_dessert }}</div>
                                <div class="small text-muted-warm">ID #{{ $dessert->id_dessert }}</div>
                            </td>
                            <td>
                                <span class="badge-pastel-cat">{{ $dessert->kategori }}</span>
                            </td>
                            <td style="max-width: 260px;">
                                <span class="small text-muted-warm d-inline-block text-truncate" style="max-width: 240px;" title="{{ $dessert->komposisi }}">
                                    {{ $dessert->komposisi }}
                                </span>
                            </td>
                            <td class="text-end fw-bold" data-order="{{ $dessert->harga }}">
                                {{ $dessert->formatted_harga }}
                            </td>
                            <td>
                                <span class="floating-status-badge position-static {{ $dessert->status === 'Tersedia' ? 'badge-tersedia' : 'badge-habis' }}">
                                    {{ $dessert->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('desserts.edit', $dessert->id_dessert) }}"
                                       class="btn btn-sm btn-creme-outline px-2.5 py-1"
                                       title="Edit {{ $dessert->nama_dessert }}">
                                        <i class="bi bi-pencil-square text-caramel"></i>
                                    </a>

                                    <form action="{{ route('desserts.destroy', $dessert->id_dessert) }}"
                                          method="POST"
                                          class="d-inline delete-dessert-form"
                                          data-name="{{ $dessert->nama_dessert }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm px-2.5 py-1 border-0"
                                                style="background-color: var(--creme-danger-bg); color: var(--creme-danger); border-radius: 8px;"
                                                title="Hapus {{ $dessert->nama_dessert }}">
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
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    const table = $('#dessertsTable').DataTable({
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ entri",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ menu",
            infoEmpty: "Belum ada data menu",
            infoFiltered: "(disaring dari _MAX_ total menu)",
            zeroRecords: "Tidak ada data dessert yang cocok",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "›",
                previous: "‹"
            }
        },
        pageLength: 10,
        order: [],
        columnDefs: [
            { orderable: false, targets: [1, 7] }
        ]
    });

    $('.quick-cat-filter').on('click', function () {
        $('.quick-cat-filter').removeClass('active');
        $(this).addClass('active');
        const cat = $(this).data('category');
        if (cat) {
            table.column(3).search('^' + $.fn.dataTable.util.escapeRegex(cat) + '$', true, false).draw();
        } else {
            table.column(3).search('').draw();
        }
    });

    $(document).on('submit', '.delete-dessert-form', function (e) {
        e.preventDefault();
        const form = this;
        const name = $(this).data('name');

        Swal.fire({
            title: 'Hapus Menu Dessert?',
            html: 'Menu <strong>' + $('<div>').text(name).html() + '</strong> beserta fotonya akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#B43B3B',
            cancelButtonColor: '#6E5D56',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#FFFFFF',
            color: '#2B1D19'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush
