<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTestimonialController extends Controller
{
    /**
     * Tampilkan daftar testimoni & form tambah testimoni.
     */
    public function index(): View
    {
        $testimonials = Testimonial::query()->latest()->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Simpan testimoni klien baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_klien' => ['required', 'string', 'min:2', 'max:120'],
            'jabatan' => ['required', 'string', 'min:2', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'isi_testimoni' => ['required', 'string', 'min:10', 'max:1500'],
        ], [
            'nama_klien.required' => 'Nama klien wajib diisi.',
            'jabatan.required' => 'Jabatan atau instansi klien wajib diisi.',
            'rating.required' => 'Rating bintang wajib dipilih.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'isi_testimoni.required' => 'Isi testimoni wajib diisi.',
            'isi_testimoni.min' => 'Isi testimoni minimal 10 karakter.',
        ]);

        Testimonial::create($validated);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni dari "' . $validated['nama_klien'] . '" berhasil ditambahkan.');
    }

    /**
     * Hapus testimoni klien.
     */
    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $client = $testimonial->nama_klien;
        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni dari "' . $client . '" berhasil dihapus.');
    }
}
