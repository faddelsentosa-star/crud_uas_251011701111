<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export Data Menu Dessert — Crème &amp; Co. Patisserie</title>
</head>
<body>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th colspan="7" style="font-size: 14px; font-weight: bold; background-color: #2B1D19; color: #FAF6F1;">
                    LAPORAN DATA MENU DESSERT — CRÈME &amp; CO. PATISSERIE
                </th>
            </tr>
            <tr>
                <th colspan="7" style="background-color: #FAF6F1;">
                    Mahasiswa: Muhammad Fadel Sentosa (NIM: 251011701111 | Kelas: 03SIFM001 | SI UNPAM) — Dicetak: {{ $printedAt }}
                </th>
            </tr>
            <tr style="background-color: #EDE4D8; font-weight: bold;">
                <th>No</th>
                <th>ID Dessert</th>
                <th>Nama Dessert</th>
                <th>Kategori</th>
                <th>Komposisi</th>
                <th>Harga (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($desserts as $index => $dessert)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $dessert->id_dessert }}</td>
                    <td>{{ $dessert->nama_dessert }}</td>
                    <td>{{ $dessert->kategori }}</td>
                    <td>{{ $dessert->komposisi }}</td>
                    <td>{{ $dessert->harga }}</td>
                    <td>{{ $dessert->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
