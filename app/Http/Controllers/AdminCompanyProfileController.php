<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCompanyProfileController extends Controller
{
    /**
     * Tampilkan form edit profil perusahaan.
     */
    public function edit(): View
    {
        $profile = CompanyProfile::current();

        return view('admin.company-profile.edit', compact('profile'));
    }

    /**
     * Perbarui data profil perusahaan dan simpan ke database.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'min:3', 'max:150'],
            'tagline' => ['required', 'string', 'min:5', 'max:220'],
            'deskripsi_hero' => ['required', 'string', 'min:10', 'max:1500'],
            'tentang_kami' => ['required', 'string', 'min:20', 'max:5000'],
            'visi' => ['required', 'string', 'min:10', 'max:2000'],
            'misi' => ['required', 'string', 'min:10', 'max:3000'],
            'tahun_berdiri' => ['required', 'string', 'max:10'],
            'alamat' => ['required', 'string', 'min:10', 'max:500'],
            'telepon' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:120'],
            'jam_operasional' => ['required', 'string', 'max:150'],
            'instagram' => ['required', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'tagline.required' => 'Tagline perusahaan wajib diisi.',
            'deskripsi_hero.required' => 'Deskripsi hero wajib diisi.',
            'tentang_kami.required' => 'Cerita Tentang Kami wajib diisi.',
            'visi.required' => 'Visi perusahaan wajib diisi.',
            'misi.required' => 'Misi perusahaan wajib diisi.',
            'tahun_berdiri.required' => 'Tahun berdiri wajib diisi.',
            'alamat.required' => 'Alamat perusahaan wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email resmi wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'jam_operasional.required' => 'Jam operasional wajib diisi.',
            'instagram.required' => 'Akun Instagram wajib diisi.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $profile = CompanyProfile::query()->first() ?? new CompanyProfile();
        $logoFilename = $profile->logo;

        if ($request->hasFile('logo')) {
            $uploadDir = public_path('uploads/company');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            if ($profile->logo && File::exists($uploadDir . DIRECTORY_SEPARATOR . $profile->logo)) {
                File::delete($uploadDir . DIRECTORY_SEPARATOR . $profile->logo);
            }

            $file = $request->file('logo');
            $logoFilename = 'logo-' . time() . '-' . Str::lower(Str::random(4)) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($uploadDir, $logoFilename);
        }

        $profile->fill([
            'nama_perusahaan' => $validated['nama_perusahaan'],
            'tagline' => $validated['tagline'],
            'deskripsi_hero' => $validated['deskripsi_hero'],
            'tentang_kami' => $validated['tentang_kami'],
            'visi' => $validated['visi'],
            'misi' => $validated['misi'],
            'tahun_berdiri' => $validated['tahun_berdiri'],
            'alamat' => $validated['alamat'],
            'telepon' => $validated['telepon'],
            'email' => $validated['email'],
            'jam_operasional' => $validated['jam_operasional'],
            'instagram' => $validated['instagram'],
            'logo' => $logoFilename,
        ]);
        $profile->save();

        return redirect()
            ->route('admin.company-profile.edit')
            ->with('success', 'Profil perusahaan Crème & Co. berhasil diperbarui.');
    }
}
