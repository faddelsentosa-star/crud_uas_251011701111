<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dessert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DessertApiController extends Controller
{
    /**
     * GET /api/desserts — List seluruh menu dessert dengan filter & sorting.
     */
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) ($request->query('search') ?? $request->query('q') ?? ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $status = trim((string) $request->query('status', ''));
        $sort = trim((string) $request->query('sort', 'terbaru'));

        $query = Dessert::query();

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if (in_array($status, ['Tersedia', 'Habis'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_dessert', 'like', "%{$search}%")
                    ->orWhere('komposisi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi_singkat', 'like', "%{$search}%");
            });
        }

        match ($sort) {
            'termurah' => $query->orderBy('harga', 'asc')->orderByDesc('id_dessert'),
            'termahal' => $query->orderBy('harga', 'desc')->orderByDesc('id_dessert'),
            'nama' => $query->orderBy('nama_dessert', 'asc'),
            default => $query->orderByDesc('id_dessert'),
        };

        $desserts = $query->get()->map(fn (Dessert $d) => $this->formatDessert($d))->values();

        return response()->json([
            'success' => true,
            'message' => 'Daftar menu dessert berhasil diambil.',
            'data' => $desserts,
        ], 200);
    }

    /**
     * GET /api/desserts/{id} — Detail 1 menu dessert lengkap.
     */
    public function show(int|string $id): JsonResponse
    {
        $dessert = Dessert::query()->find($id);

        if (!$dessert) {
            return response()->json([
                'success' => false,
                'message' => 'Menu dessert tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail menu dessert berhasil diambil.',
            'data' => $this->formatDessert($dessert),
        ], 200);
    }

    /**
     * POST /api/desserts — Tambah menu dessert baru + upload gambar ke public/uploads/desserts/.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_dessert' => ['required', 'string', 'min:3', 'max:150'],
            'kategori' => ['required', 'string', Rule::in(Dessert::CATEGORIES)],
            'harga' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'komposisi' => ['required', 'string', 'min:10', 'max:2000'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['Tersedia', 'Habis'])],
            'porsi' => ['nullable', 'string', 'max:50'],
            'kalori' => ['nullable', 'string', 'max:50'],
            'ketahanan' => ['nullable', 'string', 'max:60'],
            'badge_label' => ['nullable', 'string', 'max:50'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_dessert.required' => 'Nama dessert wajib diisi.',
            'kategori.required' => 'Kategori dessert wajib dipilih.',
            'kategori.in' => 'Kategori dessert tidak valid.',
            'harga.required' => 'Harga dessert wajib diisi.',
            'harga.integer' => 'Harga dessert harus berupa angka bulat.',
            'harga.min' => 'Harga dessert minimal Rp 1.000.',
            'komposisi.required' => 'Komposisi bahan wajib diisi.',
            'komposisi.min' => 'Komposisi bahan minimal 10 karakter.',
            'gambar.required' => 'Foto menu dessert wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $uploadDir = public_path('uploads/desserts');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $file = $request->file('gambar');
        $slug = Str::slug($validated['nama_dessert']) ?: 'dessert';
        $filename = $slug . '-' . time() . '-' . Str::lower(Str::random(4)) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($uploadDir, $filename);

        $dessert = Dessert::create([
            'nama_dessert' => $validated['nama_dessert'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'komposisi' => $validated['komposisi'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'] ?? null,
            'status' => $validated['status'] ?? 'Tersedia',
            'porsi' => $validated['porsi'] ?? '1 Pax',
            'kalori' => $validated['kalori'] ?? '320 kkal',
            'ketahanan' => $validated['ketahanan'] ?? '2 Hari',
            'badge_label' => $validated['badge_label'] ?? 'Signature',
            'rating' => 4.9,
            'jumlah_ulasan' => 1,
            'gambar' => $filename,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Menu dessert berhasil ditambahkan.',
            'data' => $this->formatDessert($dessert),
        ], 201);
    }

    /**
     * PUT/PATCH /api/desserts/{id} — Perbarui data menu dessert.
     */
    public function update(Request $request, int|string $id): JsonResponse
    {
        $dessert = Dessert::query()->find($id);

        if (!$dessert) {
            return response()->json([
                'success' => false,
                'message' => 'Menu dessert tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $validated = $request->validate([
            'nama_dessert' => ['sometimes', 'required', 'string', 'min:3', 'max:150'],
            'kategori' => ['sometimes', 'required', 'string', Rule::in(Dessert::CATEGORIES)],
            'harga' => ['sometimes', 'required', 'integer', 'min:1000', 'max:10000000'],
            'komposisi' => ['sometimes', 'required', 'string', 'min:10', 'max:2000'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'required', Rule::in(['Tersedia', 'Habis'])],
            'porsi' => ['nullable', 'string', 'max:50'],
            'kalori' => ['nullable', 'string', 'max:50'],
            'ketahanan' => ['nullable', 'string', 'max:60'],
            'badge_label' => ['nullable', 'string', 'max:50'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_dessert.min' => 'Nama dessert minimal 3 karakter.',
            'kategori.in' => 'Kategori dessert tidak valid.',
            'harga.integer' => 'Harga dessert harus berupa angka bulat.',
            'harga.min' => 'Harga dessert minimal Rp 1.000.',
            'komposisi.min' => 'Komposisi bahan minimal 10 karakter.',
            'status.in' => 'Status hanya boleh Tersedia atau Habis.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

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
            $nameForSlug = $validated['nama_dessert'] ?? $dessert->nama_dessert;
            $slug = Str::slug($nameForSlug) ?: 'dessert';
            $filename = $slug . '-' . time() . '-' . Str::lower(Str::random(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($uploadDir, $filename);
            $validated['gambar'] = $filename;
        } else {
            unset($validated['gambar']);
        }

        $dessert->update($validated);
        $dessert->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Menu dessert berhasil diperbarui.',
            'data' => $this->formatDessert($dessert),
        ], 200);
    }

    /**
     * DELETE /api/desserts/{id} — Hapus menu dessert beserta file gambarnya.
     */
    public function destroy(int|string $id): JsonResponse
    {
        $dessert = Dessert::query()->find($id);

        if (!$dessert) {
            return response()->json([
                'success' => false,
                'message' => 'Menu dessert tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        $imagePath = public_path('uploads/desserts/' . $dessert->gambar);
        if ($dessert->gambar && File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $deletedId = $dessert->id_dessert;
        $dessert->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu dessert berhasil dihapus.',
            'data' => ['id_dessert' => $deletedId],
        ], 200);
    }

    private function formatDessert(Dessert $dessert): array
    {
        return [
            'id_dessert' => $dessert->id_dessert,
            'kode_dessert' => $dessert->kode_dessert,
            'nama_dessert' => $dessert->nama_dessert,
            'kategori' => $dessert->kategori,
            'harga' => (int) $dessert->harga,
            'harga_formatted' => $dessert->formatted_harga,
            'komposisi' => $dessert->komposisi,
            'deskripsi_singkat' => $dessert->deskripsi_singkat,
            'status' => $dessert->status,
            'porsi' => $dessert->porsi ?? '1 Pax',
            'kalori' => $dessert->kalori ?? '320 kkal',
            'ketahanan' => $dessert->ketahanan ?? '2 Hari',
            'rating' => (float) ($dessert->rating ?? 4.9),
            'jumlah_ulasan' => (int) ($dessert->jumlah_ulasan ?? 85),
            'badge_label' => $dessert->badge_label ?? 'Signature',
            'gambar' => $dessert->gambar,
            'gambar_url' => url('uploads/desserts/' . $dessert->gambar),
            'created_at' => $dessert->created_at?->toIso8601String(),
            'updated_at' => $dessert->updated_at?->toIso8601String(),
        ];
    }
}
