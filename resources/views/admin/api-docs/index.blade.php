@extends('layouts.admin')

@section('title', 'API Docs — Crème & Co. Patisserie')
@section('page_title', 'REST API Documentation & Live Tester')
@section('breadcrumb', 'Integrasi / API Docs (Laravel 12 REST API)')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="admin-card h-100">
                <span class="eyebrow-label mb-2">Standar Arsitektur</span>
                <h2 class="fs-5 fw-bold mb-2">Crème &amp; Co. REST API v1</h2>
                <p class="small text-muted-warm mb-3">
                    Seluruh endpoint mengembalikan format JSON seragam dan mendukung autentikasi Bearer Token berbasis tabel <code>api_tokens</code>.
                </p>

                <div class="p-3 rounded-3 mb-3 border" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;">
                    <div class="small fw-bold mb-1">Base URL Aktif:</div>
                    <code class="small">{{ url('/api') }}</code>
                </div>

                <div class="p-3 rounded-3 border" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;">
                    <div class="small fw-bold mb-1">Format Envelope JSON:</div>
                    <pre class="mb-0 small text-dark">{
  "success": true | false,
  "message": "Pesan ringkas status",
  "data": { ... } | [ ... ] | null
}</pre>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="admin-card h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <span class="eyebrow-label mb-1">Live Interactive Preview</span>
                        <h2 class="fs-5 fw-bold mb-0">Uji Endpoint Secara Langsung</h2>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-creme-primary btn-sm px-3 api-test-btn" data-url="{{ url('/api/desserts') }}">
                            <i class="bi bi-play-fill me-1"></i> Test GET /api/desserts
                        </button>
                        <button type="button" class="btn btn-creme-outline btn-sm px-3 api-test-btn" data-url="{{ url('/api/company-profile') }}">
                            GET /api/company-profile
                        </button>
                        <button type="button" class="btn btn-creme-outline btn-sm px-3 api-test-btn" data-url="{{ url('/api/testimonials') }}">
                            GET /api/testimonials
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center small mb-2 px-3 py-2 rounded-3"
                     style="background-color: var(--creme-surface-soft);">
                    <span>Endpoint: <strong id="liveApiUrl">{{ url('/api/desserts') }}</strong></span>
                    <span>Status: <span id="liveApiStatus" class="badge rounded-pill text-bg-secondary">Menunggu Uji</span></span>
                </div>

                <pre id="liveApiOutput"
                     class="p-3 rounded-3 mb-0 small"
                     style="background-color: #2B1D19; color: #FAF6F1; max-height: 260px; overflow: auto;">Klik tombol "Test GET /api/desserts" di atas untuk mengambil respons JSON live dari REST API...</pre>
            </div>
        </div>
    </div>

    {{-- Daftar Lengkap Endpoint --}}
    <div class="admin-card">
        <h2 class="fs-5 fw-bold mb-3">Daftar Endpoint REST API</h2>
        <div class="table-responsive">
            <table class="table creme-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 100px;">Method</th>
                        <th>Endpoint</th>
                        <th>Autentikasi</th>
                        <th>Keterangan &amp; Parameter</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge text-bg-success">GET</span></td>
                        <td><code>/api/desserts</code></td>
                        <td><span class="badge-pastel-cat">Publik</span></td>
                        <td class="small text-muted-warm">Daftar menu dessert. Query opsional: <code>?search=</code>, <code>?kategori=</code>, <code>?status=</code>, <code>?sort=terbaru|termurah|termahal</code>.</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-success">GET</span></td>
                        <td><code>/api/desserts/{id}</code></td>
                        <td><span class="badge-pastel-cat">Publik</span></td>
                        <td class="small text-muted-warm">Detail 1 menu dessert lengkap beserta <code>gambar_url</code>.</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-primary">POST</span></td>
                        <td><code>/api/desserts</code></td>
                        <td><span class="badge rounded-pill" style="background-color: var(--creme-caramel); color: #fff;">Bearer Token</span></td>
                        <td class="small text-muted-warm">Tambah menu dessert baru (<code>multipart/form-data</code>) + upload foto ke <code>public/uploads/desserts/</code>.</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-warning">PUT/PATCH</span></td>
                        <td><code>/api/desserts/{id}</code></td>
                        <td><span class="badge rounded-pill" style="background-color: var(--creme-caramel); color: #fff;">Bearer Token</span></td>
                        <td class="small text-muted-warm">Perbarui data dessert (mendukung update parsial maupun penggantian foto).</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-danger">DELETE</span></td>
                        <td><code>/api/desserts/{id}</code></td>
                        <td><span class="badge rounded-pill" style="background-color: var(--creme-caramel); color: #fff;">Bearer Token</span></td>
                        <td class="small text-muted-warm">Hapus menu dessert beserta file gambar terkait.</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-primary">POST</span></td>
                        <td><code>/api/login</code></td>
                        <td><span class="badge-pastel-cat">Publik</span></td>
                        <td class="small text-muted-warm">Autentikasi via <code>login</code> (Email/Username) &amp; <code>password</code>, mengembalikan Bearer Token.</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-primary">POST</span></td>
                        <td><code>/api/logout</code></td>
                        <td><span class="badge rounded-pill" style="background-color: var(--creme-caramel); color: #fff;">Bearer Token</span></td>
                        <td class="small text-muted-warm">Mencabut (revoke) Bearer Token yang sedang digunakan.</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-success">GET</span></td>
                        <td><code>/api/me</code></td>
                        <td><span class="badge rounded-pill" style="background-color: var(--creme-caramel); color: #fff;">Bearer Token</span></td>
                        <td class="small text-muted-warm">Mengambil profil user admin yang sedang terautentikasi.</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-success">GET</span></td>
                        <td><code>/api/company-profile</code></td>
                        <td><span class="badge-pastel-cat">Publik</span></td>
                        <td class="small text-muted-warm">Data profil perusahaan, visi, misi, alamat, dan kontak resmi.</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-success">GET</span></td>
                        <td><code>/api/testimonials</code></td>
                        <td><span class="badge-pastel-cat">Publik</span></td>
                        <td class="small text-muted-warm">Daftar testimoni klien dan korporat.</td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-primary">POST</span></td>
                        <td><code>/api/contact</code></td>
                        <td><span class="badge-pastel-cat">Publik</span></td>
                        <td class="small text-muted-warm">Mengirim pesan kontak JSON (<code>nama_pengirim</code>, <code>email</code>, <code>subjek</code>, <code>pesan</code>).</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const urlLabel = document.getElementById('liveApiUrl');
    const statusBadge = document.getElementById('liveApiStatus');
    const outputPre = document.getElementById('liveApiOutput');

    async function runApiTest(targetUrl) {
        urlLabel.textContent = targetUrl;
        statusBadge.className = 'badge rounded-pill text-bg-warning';
        statusBadge.textContent = 'Memuat...';
        outputPre.textContent = 'Mengirim request GET ' + targetUrl + ' ...';

        const started = performance.now();
        try {
            const response = await fetch(targetUrl, {
                headers: { 'Accept': 'application/json' }
            });
            const elapsed = Math.round(performance.now() - started);
            const json = await response.json();

            statusBadge.className = 'badge rounded-pill ' + (response.ok ? 'text-bg-success' : 'text-bg-danger');
            statusBadge.textContent = response.status + ' (' + elapsed + ' ms)';
            outputPre.textContent = JSON.stringify(json, null, 2);
        } catch (err) {
            statusBadge.className = 'badge rounded-pill text-bg-danger';
            statusBadge.textContent = 'Error';
            outputPre.textContent = 'Gagal memuat API: ' + err.message;
        }
    }

    document.querySelectorAll('.api-test-btn').forEach(btn => {
        btn.addEventListener('click', () => runApiTest(btn.dataset.url));
    });
});
</script>
@endpush
