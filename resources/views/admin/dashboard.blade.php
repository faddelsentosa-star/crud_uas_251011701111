@extends('layouts.admin')

@section('title', 'Dashboard Overview — Crème & Co. Patisserie')
@section('page_title', 'Dashboard Overview')
@section('breadcrumb', 'Ringkasan Operasional & Analitik Katalog')

@section('content')
    {{-- 4 KPI Cards --}}
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-muted-warm">Total Menu Dessert</span>
                    <span class="kpi-icon-box"><i class="bi bi-cake2"></i></span>
                </div>
                <div class="font-serif fw-bold fs-2">{{ $totalMenus }}</div>
                <div class="small text-muted-warm">Sajian aktif di katalog</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-muted-warm">Total Kategori</span>
                    <span class="kpi-icon-box"><i class="bi bi-tags"></i></span>
                </div>
                <div class="font-serif fw-bold fs-2">{{ $totalCategories }}</div>
                <div class="small text-muted-warm">Koleksi patisserie</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-muted-warm">Rata-rata Harga Menu</span>
                    <span class="kpi-icon-box"><i class="bi bi-cash-coin"></i></span>
                </div>
                <div class="font-serif fw-bold fs-2 text-caramel">Rp {{ number_format($averagePrice, 0, ',', '.') }}</div>
                <div class="small text-muted-warm">Rata-rata katalog</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-muted-warm">Pesan Belum Dibaca</span>
                    <span class="kpi-icon-box"><i class="bi bi-envelope-exclamation"></i></span>
                </div>
                <div class="font-serif fw-bold fs-2">{{ $unreadMessages }}</div>
                <div class="small text-muted-warm">
                    <a href="{{ route('admin.messages.index') }}" class="text-caramel text-decoration-none fw-semibold">
                        Buka Kotak Masuk →
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2 Grafik Interaktif Chart.js --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="admin-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="fs-5 fw-bold mb-0">Menu per Kategori</h2>
                        <div class="small text-muted-warm">Distribusi koleksi berdasarkan kategori</div>
                    </div>
                    <span class="badge-pastel-cat">Doughnut</span>
                </div>
                <div style="position: relative; height: 280px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="admin-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="fs-5 fw-bold mb-0">Perbandingan Harga Menu Dessert</h2>
                        <div class="small text-muted-warm">Rentang harga sajian (dalam Rupiah)</div>
                    </div>
                    <span class="badge-pastel-cat">Bar Chart</span>
                </div>
                <div style="position: relative; height: 280px;">
                    <canvas id="priceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- 2 Widget Tabel Quick Action --}}
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="admin-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="fs-5 fw-bold mb-0">Menu Dessert Terbaru</h2>
                        <div class="small text-muted-warm">5 entri terbaru pada katalog</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('desserts.create') }}" class="btn btn-sm btn-creme-primary">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </a>
                        <a href="{{ route('desserts.index') }}" class="btn btn-sm btn-creme-outline">
                            Kelola Semua
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table creme-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>Kategori</th>
                                <th class="text-end">Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestDesserts as $d)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('uploads/desserts/' . $d->gambar) }}"
                                                 alt="{{ $d->nama_dessert }}"
                                                 class="table-thumb"
                                                 style="width: 48px; height: 36px;">
                                            <span class="fw-semibold">{{ $d->nama_dessert }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge-pastel-cat">{{ $d->kategori }}</span></td>
                                    <td class="text-end fw-bold">{{ $d->formatted_harga }}</td>
                                    <td>
                                        <span class="floating-status-badge position-static {{ $d->status === 'Tersedia' ? 'badge-tersedia' : 'badge-habis' }}">
                                            {{ $d->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted-warm py-4">Belum ada data dessert.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="admin-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="fs-5 fw-bold mb-0">Pesan Kontak Terbaru</h2>
                        <div class="small text-muted-warm">Pertanyaan &amp; reservasi pengunjung</div>
                    </div>
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-creme-outline">
                        Lihat Semua
                    </a>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse($latestMessages as $msg)
                        <div class="p-3 rounded-3 border" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <div class="fw-bold small">{{ $msg->nama_pengirim }}</div>
                                @if(!$msg->is_read)
                                    <span class="badge rounded-pill" style="background-color: var(--creme-caramel); color: #fff; font-size: 0.68rem;">Baru</span>
                                @else
                                    <span class="badge rounded-pill text-bg-light border text-muted-warm" style="font-size: 0.68rem;">Dibaca</span>
                                @endif
                            </div>
                            <div class="small fw-semibold text-caramel mb-1">{{ $msg->subjek }}</div>
                            <div class="small text-muted-warm text-truncate">{{ $msg->pesan }}</div>
                        </div>
                    @empty
                        <div class="text-center text-muted-warm py-4 small">Belum ada pesan kontak masuk.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: @json($categoryLabels),
                datasets: [{
                    data: @json($categoryCounts),
                    backgroundColor: ['#C67B52', '#2B1D19', '#D9B382', '#8C5236', '#6E5D56'],
                    borderColor: '#FFFFFF',
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#2B1D19',
                            padding: 14,
                            font: { family: 'Plus Jakarta Sans', size: 12 }
                        }
                    }
                }
            }
        });
    }

    const priceCtx = document.getElementById('priceChart');
    if (priceCtx) {
        new Chart(priceCtx, {
            type: 'bar',
            data: {
                labels: @json($priceLabels),
                datasets: [{
                    label: 'Harga (Rp)',
                    data: @json($priceValues),
                    backgroundColor: '#C67B52',
                    hoverBackgroundColor: '#A8623C',
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => 'Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#6E5D56',
                            font: { family: 'Plus Jakarta Sans', size: 11 }
                        },
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#6E5D56',
                            callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID')
                        },
                        grid: { color: '#EDE4D8' }
                    }
                }
            }
        });
    }
});
</script>
@endpush
