<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu Dessert — {{ $companyProfile->nama_perusahaan ?? 'Crème & Co. Patisserie' }}</title>
    <style>
        @page {
            margin: 16mm 14mm 18mm 14mm;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            color: #2B1D19;
            line-height: 1.45;
        }
        .letterhead {
            background-color: #2B1D19;
            color: #FAF6F1;
            padding: 14px 18px;
            border-bottom: 4px solid #D9B382;
            border-radius: 6px 6px 0 0;
        }
        .letterhead-table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand-title {
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 0.6px;
            color: #FAF6F1;
        }
        .brand-sub {
            font-size: 9.5px;
            color: #D9B382;
            margin-top: 2px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .brand-addr {
            font-size: 8.5px;
            color: #D7C9BE;
            margin-top: 4px;
        }
        .doc-title-bar {
            background-color: #FAF6F1;
            border: 1px solid #EDE4D8;
            border-top: none;
            padding: 10px 18px;
            margin-bottom: 12px;
        }
        .doc-title {
            font-size: 13px;
            font-weight: bold;
            color: #2B1D19;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .stats-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 0 -6px 12px -6px;
        }
        .stat-box {
            background-color: #FAF6F1;
            border: 1px solid #D9B382;
            border-radius: 5px;
            padding: 8px 10px;
            width: 25%;
            vertical-align: top;
        }
        .stat-label {
            font-size: 8px;
            text-transform: uppercase;
            color: #6E5D56;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .stat-value {
            font-size: 11.5px;
            font-weight: bold;
            color: #2B1D19;
            margin-top: 2px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .data-table th {
            background-color: #2B1D19;
            color: #FAF6F1;
            font-weight: bold;
            text-align: left;
            padding: 8px 7px;
            font-size: 9px;
            text-transform: uppercase;
            border: 1px solid #2B1D19;
        }
        .data-table td {
            padding: 6.5px 7px;
            border: 1px solid #EDE4D8;
            vertical-align: middle;
        }
        .data-table tr:nth-child(even) td {
            background-color: #FCF9F5;
        }
        .thumb {
            width: 54px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #D9B382;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge-ok {
            background-color: #E9F4EC;
            color: #2A6B3F;
            padding: 2px 7px;
            border-radius: 9px;
            font-size: 8.5px;
            font-weight: bold;
        }
        .badge-out {
            background-color: #FBEAEA;
            color: #B43B3B;
            padding: 2px 7px;
            border-radius: 9px;
            font-size: 8.5px;
            font-weight: bold;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: avoid;
        }
        .sig-note {
            font-size: 9px;
            color: #6E5D56;
            vertical-align: top;
        }
        .sig-box {
            width: 220px;
            text-align: center;
            font-size: 9.5px;
        }
        .sig-space {
            height: 46px;
        }
        .sig-line {
            border-top: 1px solid #2B1D19;
            padding-top: 4px;
            font-weight: bold;
        }
        .pdf-footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            border-top: 1px solid #EDE4D8;
            padding-top: 4px;
            font-size: 8.5px;
            color: #6E5D56;
        }
        .page-num::after {
            content: counter(page);
        }
    </style>
</head>
<body>
    {{-- Fixed Page Number Footer --}}
    <div class="pdf-footer">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td>{{ $companyProfile->nama_perusahaan ?? 'Crème & Co. Patisserie' }} · Laporan Resmi UAS Rekayasa Web</td>
                <td class="text-right">Halaman <span class="page-num"></span></td>
            </tr>
        </table>
    </div>

    {{-- Kop Surat Korporat Deep Espresso & Gold --}}
    <div class="letterhead">
        <table class="letterhead-table">
            <tr>
                <td>
                    <div class="brand-title">{{ strtoupper($companyProfile->nama_perusahaan ?? 'CRÈME & CO. PATISSERIE') }}</div>
                    <div class="brand-sub">{{ $companyProfile->tagline ?? 'Luxury Corporate & Hospitality Patisserie' }}</div>
                    <div class="brand-addr">
                        {{ $companyProfile->alamat ?? 'Jl. Senopati Raya No. 48, Jakarta Selatan' }} · Telp: {{ $companyProfile->telepon ?? '(021) 5790-4821' }} · {{ $companyProfile->email ?? 'hello@cremeandco.id' }}
                    </div>
                </td>
                <td class="text-right" style="vertical-align: middle; font-size: 9px; color: #D9B382;">
                    DOKUMEN INTERNAL<br>
                    <strong style="color: #FAF6F1; font-size: 10px;">KATALOG MENU DESSERT</strong>
                </td>
            </tr>
        </table>
    </div>

    <div class="doc-title-bar">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td class="doc-title">Laporan Data Menu Dessert Resmi</td>
                <td class="text-right" style="font-size: 9px; color: #6E5D56;">
                    UAS Rekayasa Web · Kelas 03SIFM001 · Prodi Sistem Informasi UNPAM
                </td>
            </tr>
        </table>
    </div>

    {{-- Kotak Ringkasan Statistik Laporan --}}
    <table class="stats-grid">
        <tr>
            <td class="stat-box">
                <div class="stat-label">Total Menu Dessert</div>
                <div class="stat-value">{{ $totalMenus }} Item ({{ $availableMenus }} Tersedia)</div>
            </td>
            <td class="stat-box">
                <div class="stat-label">Total Kategori</div>
                <div class="stat-value">{{ $totalCategories }} Kategori Aktif</div>
            </td>
            <td class="stat-box">
                <div class="stat-label">Tanggal Cetak</div>
                <div class="stat-value">{{ $printedAt }}</div>
            </td>
            <td class="stat-box">
                <div class="stat-label">Identitas Mahasiswa</div>
                <div class="stat-value">Muhammad Fadel Sentosa<br><span style="font-size: 9px; color: #C67B52;">NIM: 251011701111</span></div>
            </td>
        </tr>
    </table>

    {{-- Tabel Data Menu Berzebra Striping --}}
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 26px;">No</th>
                <th class="text-center" style="width: 64px;">Foto</th>
                <th class="text-center" style="width: 42px;">ID</th>
                <th style="width: 132px;">Nama Dessert</th>
                <th style="width: 92px;">Kategori</th>
                <th>Komposisi Bahan</th>
                <th class="text-right" style="width: 82px;">Harga</th>
                <th class="text-center" style="width: 64px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($desserts as $index => $dessert)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        @if(!empty($dessert->pdf_image_src))
                            <img src="{{ $dessert->pdf_image_src }}" alt="{{ $dessert->nama_dessert }}" class="thumb">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td class="text-center">#{{ $dessert->id_dessert }}</td>
                    <td>
                        <strong>{{ $dessert->nama_dessert }}</strong>
                        @if($dessert->deskripsi_singkat)
                            <div style="font-size: 8.2px; color: #6E5D56; margin-top: 2px;">{{ $dessert->deskripsi_singkat }}</div>
                        @endif
                    </td>
                    <td>{{ $dessert->kategori }}</td>
                    <td>{{ $dessert->komposisi }}</td>
                    <td class="text-right"><strong>{{ $dessert->formatted_harga }}</strong></td>
                    <td class="text-center">
                        <span class="{{ $dessert->status === 'Tersedia' ? 'badge-ok' : 'badge-out' }}">
                            {{ $dessert->status }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Ringkasan & Kolom Tanda Tangan --}}
    <table class="signature-table">
        <tr>
            <td class="sig-note">
                <strong>Catatan Laporan:</strong><br>
                • Rata-rata harga seluruh menu katalog: <strong>Rp {{ number_format($averagePrice, 0, ',', '.') }}</strong><br>
                • Menu tersedia: {{ $availableMenus }} item | Menu habis: {{ $outOfStockMenus }} item<br>
                • Dicetak dari Enterprise Admin Panel {{ $companyProfile->nama_perusahaan ?? 'Crème & Co. Patisserie' }}.
            </td>
            <td class="sig-box">
                <div>Jakarta, {{ $printedDateOnly ?? now('Asia/Jakarta')->translatedFormat('d F Y') }}</div>
                <div style="color: #6E5D56;">Administrator Katalog Menu</div>
                <div class="sig-space"></div>
                <div class="sig-line">Muhammad Fadel Sentosa</div>
                <div style="font-size: 8.5px; color: #6E5D56;">NIM. 251011701111 · Kelas 03SIFM001</div>
            </td>
        </tr>
    </table>
</body>
</html>
