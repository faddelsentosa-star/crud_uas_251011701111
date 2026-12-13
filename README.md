# Crème & Co. Patisserie — Aplikasi Web Menu Dessert (UAS Rekayasa Web)

Aplikasi web perusahaan & katalog menu dessert **Luxury Corporate & Hospitality** berbasis **Laravel 12** dan **REST API**, dibangun tanpa starter kit berbayar/terlarang (Blade murni, Bootstrap 5 CDN, Custom CSS, jQuery, DataTables, Chart.js, AOS, SweetAlert2, dan `barryvdh/laravel-dompdf`).

---

## Identitas Mahasiswa

| Atribut | Keterangan |
| :--- | :--- |
| **Nama Mahasiswa** | Muhammad Fadel Sentosa |
| **NIM** | `251011701111` (Digit akhir `1` → Kategori Data Menu Dessert) |
| **Kelas** | `03SIFM001` |
| **Program Studi** | Sistem Informasi (S-1) — Universitas Pamulang (UNPAM) |
| **Email** | `faddelsentosa@gmail.com` |

---

## Link Publik & Live Demo

- **Repository GitHub (Public):** https://github.com/faddelsentosa-star/crud_uas_251011701111
- **Live Deploy Wasmer Edge:** *(Menunggu deploy live via `wasmer deploy` — akan diperbarui segera setelah URL aktif)*

---

## Fitur Utama Aplikasi

### 1. Frontend Publik Multi-Halaman
- **Beranda (`/`)**: Full-height luxury hero, metrik perusahaan, preview profil About Us, 6 Signature Menu + modal detail, 4 pilar *Why Choose Us*, testimoni klien dinamis, CTA reservasi, serta Corporate Footer 4 kolom.
- **Profil Perusahaan & About (`/about`)**: Sejarah perusahaan dinamis dari database, kartu Visi & Misi editorial, tim *Pastry Leadership*, serta lokasi & jam operasional.
- **Katalog Menu (`/menu`) & Detail Menu (`/menu/{id}`)**: Pencarian real-time/server-side, filter pill kategori, filter status (`Tersedia`/`Habis`), pengurutan harga (`Terbaru`, `Termurah`, `Termahal`), modal detail, serta halaman detail per menu.
- **Galeri Showcase (`/gallery`)**: Filter kategori + Lightbox Preview beresolusi penuh dengan navigasi Prev/Next.
- **Kontak & Reservasi (`/contact`)**: Info resmi, embed peta lokasi, dan form pesan yang tersimpan ke tabel `contact_messages`.

### 2. Enterprise Admin Panel (Middleware `auth`)
- **Login Admin (`/login`)**: Mendukung autentikasi Email atau Username (`Auth::attempt()`), layout split-screen, kotak kredensial demo, dan proteksi middleware.
- **Dashboard Overview (`/admin/dashboard`)**: 4 KPI summary cards, 2 grafik interaktif **Chart.js** (Doughnut kategori & Bar harga menu), serta widget menu & pesan terbaru.
- **Manajemen Menu Dessert (`/admin/desserts`)**: CRUD lengkap, validasi Bahasa Indonesia, filter cepat per kategori di atas DataTables, live preview gambar 4:3, upload ke `public/uploads/desserts/`, dan hapus otomatis gambar lama.
- **Export Laporan PDF (`/admin/desserts/export-pdf`) & Excel (`/admin/desserts/export-excel`)**: Laporan PDF korporat DomPDF (kop surat Deep Espresso & Gold, statistik ringkasan, tabel zebra striping + thumbnail gambar, nomor halaman, dan blok tanda tangan).
- **Konten & Pengaturan**: Manajemen Profil Perusahaan (`/admin/company-profile`), Pesan Kontak Masuk (`/admin/messages`), Testimoni Klien (`/admin/testimonials`), Profil Admin (`/admin/profile`), serta **API Docs & Live Tester** (`/admin/api-docs`).

### 3. REST API (Laravel 12)
Seluruh endpoint mengembalikan format JSON seragam `{ "success": true/false, "message": "...", "data": ... }`:

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Publik | Login via Email atau Username + Password, mengembalikan Bearer Token |
| `POST` | `/api/logout` | Bearer Token | Mencabut (revoke) Bearer Token aktif |
| `GET` | `/api/me` | Bearer Token | Mengambil profil pengguna yang sedang login |
| `GET` | `/api/desserts` | Publik | List menu dessert (query `?search=`, `?kategori=`, `?status=`, `?sort=`) |
| `GET` | `/api/desserts/{id}` | Publik | Detail 1 menu dessert lengkap dengan `gambar_url` |
| `POST` | `/api/desserts` | Bearer Token | Tambah dessert baru + upload foto ke `public/uploads/desserts/` |
| `PUT/PATCH` | `/api/desserts/{id}` | Bearer Token | Perbarui data dessert (mendukung ganti foto) |
| `DELETE` | `/api/desserts/{id}` | Bearer Token | Hapus menu dessert beserta file gambarnya |
| `GET` | `/api/company-profile` | Publik | Profil perusahaan & About Us |
| `GET` | `/api/testimonials` | Publik | Daftar testimoni pelanggan |
| `POST` | `/api/contact` | Publik | Kirim pesan kontak JSON ke `contact_messages` |

---

## Kredensial Login Demo Admin

- **Email:** `faddelsentosa@gmail.com`
- **Username:** `fadel`
- **Password:** `password123`

---

## Cara Menjalankan di Lokal (Laragon)

1. Pastikan Apache/Nginx & MySQL Laragon aktif, buat database `db_uas_251011701111`.
2. Salin `.env.example` menjadi `.env` (jika belum ada), atur koneksi MySQL (`DB_DATABASE=db_uas_251011701111`), lalu jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan serve
   ```
3. Buka `http://127.0.0.1:8000` (atau `http://crud_uas_251011701111.test` via Laragon Virtual Host).
4. Jalankan automated test:
   ```bash
   php artisan test
   ```

---

## Cara Deploy ke Wasmer Edge (Import GitHub + MySQL)

1. Buka [Wasmer Dashboard](https://wasmer.io) → **Create app** → **Import from GitHub** (`faddelsentosa-star/crud_uas_251011701111`), pilih preset **Laravel**.
2. Aktifkan **Enable Database → MySQL**.
3. Set Environment Variables (`APP_NAME`, `APP_ENV=production`, `APP_KEY`, `APP_DEBUG=false`, `APP_URL`, `CACHE_STORE=database`, `SESSION_DRIVER=cookie`, `DB_CONNECTION=mysql`) dan tambahkan `DB_DATABASE` bernilai sama dengan `DB_NAME`.
4. Jalankan `php artisan migrate:fresh --seed --force` ke MySQL Wasmer.
