<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Dessert;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DessertController extends Controller
{
    /**
     * Tampilkan daftar seluruh menu dessert beserta KPI dashboard.
     */
    public function index(): View
    {
        $desserts = Dessert::query()->orderByDesc('id_dessert')->get();
        $categories = Dessert::CATEGORIES;

        $totalMenus = $desserts->count();
        $activeCategories = $desserts->pluck('kategori')->unique()->count();
        $availableMenus = $desserts->where('status', 'Tersedia')->count();
        $averagePrice = $totalMenus > 0 ? (int) round($desserts->avg('harga')) : 0;

        return view('admin.desserts.index', compact(
            'desserts',
            'categories',
            'totalMenus',
            'activeCategories',
            'availableMenus',
            'averagePrice'
        ));
    }

    /**
     * Tampilkan form tambah menu dessert.
     */
    public function create(): View
    {
        $categories = Dessert::CATEGORIES;

        return view('admin.desserts.create', compact('categories'));
    }

    /**
     * Simpan data menu dessert baru beserta upload gambar ke public/uploads/desserts/.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateDessert($request, true);

        $uploadDir = public_path('uploads/desserts');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $file = $request->file('gambar');
        $filename = $this->buildFilename($validated['nama_dessert'], $file->getClientOriginalExtension());
        $file->move($uploadDir, $filename);

        Dessert::create([
            'nama_dessert' => $validated['nama_dessert'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'komposisi' => $validated['komposisi'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'] ?? null,
            'status' => $validated['status'],
            'porsi' => !empty($validated['porsi']) ? $validated['porsi'] : '1 Pax',
            'kalori' => !empty($validated['kalori']) ? $validated['kalori'] : '320 kkal',
            'ketahanan' => !empty($validated['ketahanan']) ? $validated['ketahanan'] : '2 Hari',
            'badge_label' => !empty($validated['badge_label']) ? $validated['badge_label'] : 'Signature',
            'rating' => 4.9,
            'jumlah_ulasan' => 1,
            'gambar' => $filename,
        ]);

        return redirect()
            ->route('desserts.index')
            ->with('success', 'Menu "' . $validated['nama_dessert'] . '" berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit menu dessert.
     */
    public function edit(Dessert $dessert): View
    {
        $categories = Dessert::CATEGORIES;

        return view('admin.desserts.edit', compact('dessert', 'categories'));
    }

    /**
     * Perbarui data menu dessert dan hapus file gambar lama bila diganti.
     */
    public function update(Request $request, Dessert $dessert): RedirectResponse
    {
        $validated = $this->validateDessert($request, false);

        $filename = $dessert->gambar;
        if ($request->hasFile('gambar')) {
            $uploadDir = public_path('uploads/desserts');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $dessert->gambar;
            if ($dessert->gambar && File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $file = $request->file('gambar');
            $filename = $this->buildFilename($validated['nama_dessert'], $file->getClientOriginalExtension());
            $file->move($uploadDir, $filename);
        }

        $dessert->update([
            'nama_dessert' => $validated['nama_dessert'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'komposisi' => $validated['komposisi'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'] ?? null,
            'status' => $validated['status'],
            'porsi' => !empty($validated['porsi']) ? $validated['porsi'] : ($dessert->porsi ?? '1 Pax'),
            'kalori' => !empty($validated['kalori']) ? $validated['kalori'] : ($dessert->kalori ?? '320 kkal'),
            'ketahanan' => !empty($validated['ketahanan']) ? $validated['ketahanan'] : ($dessert->ketahanan ?? '2 Hari'),
            'badge_label' => !empty($validated['badge_label']) ? $validated['badge_label'] : ($dessert->badge_label ?? 'Signature'),
            'gambar' => $filename,
        ]);

        return redirect()
            ->route('desserts.index')
            ->with('success', 'Menu "' . $dessert->nama_dessert . '" berhasil diperbarui.');
    }

    /**
     * Hapus menu dessert beserta file gambarnya di disk.
     */
    public function destroy(Dessert $dessert): RedirectResponse
    {
        $name = $dessert->nama_dessert;
        $imagePath = public_path('uploads/desserts/' . $dessert->gambar);

        if ($dessert->gambar && File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $dessert->delete();

        return redirect()
            ->route('desserts.index')
            ->with('success', 'Menu "' . $name . '" berhasil dihapus.');
    }

    /**
     * Export laporan seluruh data menu dessert ke format PDF korporat (DomPDF).
     */
    public function exportPdf(): Response
    {
        $desserts = Dessert::query()->orderBy('id_dessert')->get();
        $companyProfile = CompanyProfile::current();

        $desserts->each(function (Dessert $dessert) {
            $path = public_path('uploads/desserts/' . $dessert->gambar);
            if ($dessert->gambar && File::exists($path)) {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $mime = $ext === 'jpg' ? 'jpeg' : $ext;
                $dessert->pdf_image_src = 'data:image/' . $mime . ';base64,' . base64_encode(File::get($path));
            } else {
                $dessert->pdf_image_src = null;
            }
        });

        $totalMenus = $desserts->count();
        $totalCategories = $desserts->pluck('kategori')->unique()->count();
        $availableMenus = $desserts->where('status', 'Tersedia')->count();
        $outOfStockMenus = $desserts->where('status', 'Habis')->count();
        $averagePrice = $totalMenus > 0 ? (int) round($desserts->avg('harga')) : 0;
        $printedAt = now('Asia/Jakarta')->translatedFormat('d F Y, H:i') . ' WIB';
        $printedDateOnly = now('Asia/Jakarta')->translatedFormat('d F Y');

        $pdf = Pdf::loadView('admin.desserts.pdf', compact(
            'desserts',
            'companyProfile',
            'totalMenus',
            'totalCategories',
            'availableMenus',
            'outOfStockMenus',
            'averagePrice',
            'printedAt',
            'printedDateOnly'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-menu-dessert-251011701111.pdf');
    }

    /**
     * Export laporan seluruh data menu dessert ke format Excel (.xls).
     */
    public function exportExcel(): Response
    {
        $desserts = Dessert::query()->orderBy('id_dessert')->get();
        $printedAt = now('Asia/Jakarta')->format('d-m-Y H:i') . ' WIB';

        $html = view('admin.desserts.excel', compact('desserts', 'printedAt'))->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-menu-dessert-251011701111.xls"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Validasi input dessert dengan pesan kesalahan Bahasa Indonesia.
     */
    private function validateDessert(Request $request, bool $isCreate): array
    {
        $gambarRules = $isCreate
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return $request->validate([
            'nama_dessert' => ['required', 'string', 'min:3', 'max:150'],
            'kategori' => ['required', 'string', Rule::in(Dessert::CATEGORIES)],
            'harga' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'komposisi' => ['required', 'string', 'min:10', 'max:2000'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['Tersedia', 'Habis'])],
            'porsi' => ['nullable', 'string', 'max:50'],
            'kalori' => ['nullable', 'string', 'max:50'],
            'ketahanan' => ['nullable', 'string', 'max:60'],
            'badge_label' => ['nullable', 'string', 'max:50'],
            'gambar' => $gambarRules,
        ], [
            'nama_dessert.required' => 'Nama dessert wajib diisi.',
            'nama_dessert.min' => 'Nama dessert minimal 3 karakter.',
            'nama_dessert.max' => 'Nama dessert maksimal 150 karakter.',
            'kategori.required' => 'Kategori dessert wajib dipilih.',
            'kategori.in' => 'Kategori dessert yang dipilih tidak valid.',
            'harga.required' => 'Harga dessert wajib diisi.',
            'harga.integer' => 'Harga dessert harus berupa angka bulat.',
            'harga.min' => 'Harga dessert minimal Rp 1.000.',
            'harga.max' => 'Harga dessert maksimal Rp 10.000.000.',
            'komposisi.required' => 'Komposisi bahan wajib diisi.',
            'komposisi.min' => 'Komposisi bahan minimal 10 karakter.',
            'komposisi.max' => 'Komposisi bahan maksimal 2.000 karakter.',
            'deskripsi_singkat.max' => 'Deskripsi singkat maksimal 255 karakter.',
            'status.required' => 'Status ketersediaan wajib dipilih.',
            'status.in' => 'Status hanya boleh Tersedia atau Habis.',
            'gambar.required' => 'Foto menu dessert wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB (2048 KB).',
        ]);
    }

    /**
     * Buat nama file unik dan aman untuk disimpan ke public/uploads/desserts/.
     */
    private function buildFilename(string $namaDessert, string $extension): string
    {
        $slug = Str::slug($namaDessert) ?: 'dessert';

        return $slug . '-' . time() . '-' . Str::lower(Str::random(4)) . '.' . strtolower($extension);
    }
}
