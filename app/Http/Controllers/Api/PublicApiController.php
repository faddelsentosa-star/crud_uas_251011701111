<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicApiController extends Controller
{
    /**
     * GET /api/company-profile — Data profil perusahaan & About Us.
     */
    public function companyProfile(): JsonResponse
    {
        $profile = CompanyProfile::current();

        return response()->json([
            'success' => true,
            'message' => 'Profil perusahaan berhasil diambil.',
            'data' => [
                'nama_perusahaan' => $profile->nama_perusahaan,
                'tagline' => $profile->tagline,
                'deskripsi_hero' => $profile->deskripsi_hero,
                'tentang_kami' => $profile->tentang_kami,
                'visi' => $profile->visi,
                'misi' => $profile->misi,
                'tahun_berdiri' => $profile->tahun_berdiri,
                'alamat' => $profile->alamat,
                'telepon' => $profile->telepon,
                'email' => $profile->email,
                'jam_operasional' => $profile->jam_operasional,
                'instagram' => $profile->instagram,
                'logo_url' => $profile->logo ? url('uploads/company/' . $profile->logo) : null,
            ],
        ], 200);
    }

    /**
     * GET /api/testimonials — Daftar testimoni pelanggan.
     */
    public function testimonials(): JsonResponse
    {
        $testimonials = Testimonial::query()->latest()->get()->map(fn (Testimonial $t) => [
            'id' => $t->id,
            'nama_klien' => $t->nama_klien,
            'jabatan' => $t->jabatan,
            'isi_testimoni' => $t->isi_testimoni,
            'rating' => (int) $t->rating,
            'created_at' => $t->created_at?->toIso8601String(),
        ])->values();

        return response()->json([
            'success' => true,
            'message' => 'Daftar testimoni berhasil diambil.',
            'data' => $testimonials,
        ], 200);
    }

    /**
     * POST /api/contact — Kirim pesan kontak via JSON ke tabel contact_messages.
     */
    public function storeContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_pengirim' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subjek' => ['required', 'string', 'min:4', 'max:180'],
            'pesan' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'subjek.required' => 'Subjek pesan wajib diisi.',
            'pesan.required' => 'Isi pesan wajib diisi.',
            'pesan.min' => 'Pesan minimal 10 karakter.',
        ]);

        $message = ContactMessage::create([
            'nama_pengirim' => $validated['nama_pengirim'],
            'email' => $validated['email'],
            'subjek' => $validated['subjek'],
            'pesan' => $validated['pesan'],
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan kontak berhasil dikirim dan tersimpan.',
            'data' => [
                'id' => $message->id,
                'nama_pengirim' => $message->nama_pengirim,
                'email' => $message->email,
                'subjek' => $message->subjek,
                'pesan' => $message->pesan,
                'is_read' => $message->is_read,
                'created_at' => $message->created_at?->toIso8601String(),
            ],
        ], 201);
    }
}
