@extends('layouts.admin')

@section('title', 'Profil Perusahaan — Crème & Co. Patisserie')
@section('page_title', 'Manajemen Profil Perusahaan & About')
@section('breadcrumb', 'Konten Website / Profil Perusahaan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fs-4 fw-bold mb-1">Pengaturan Profil &amp; Identitas Perusahaan</h2>
        <p class="text-muted-warm small mb-0">Perubahan yang disimpan langsung memperbarui halaman Beranda, About Us, Kontak, dan Kop Laporan PDF.</p>
    </div>
    <a href="{{ route('about') }}" target="_blank" class="btn btn-creme-outline btn-pill">
        <i class="bi bi-box-arrow-up-right me-1"></i> Pratinjau Halaman About
    </a>
</div>

<form action="{{ route('admin.company-profile.update') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @method('PUT')

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card mb-4">
                <h3 class="fs-5 fw-bold mb-3">Identitas &amp; Narasi Editorial</h3>

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label for="nama_perusahaan" class="form-label fw-semibold small">Nama Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_perusahaan" id="nama_perusahaan"
                               value="{{ old('nama_perusahaan', $profile->nama_perusahaan) }}"
                               class="form-control creme-form-control @error('nama_perusahaan') is-invalid @enderror" required>
                        @error('nama_perusahaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="tahun_berdiri" class="form-label fw-semibold small">Tahun Berdiri <span class="text-danger">*</span></label>
                        <input type="text" name="tahun_berdiri" id="tahun_berdiri"
                               value="{{ old('tahun_berdiri', $profile->tahun_berdiri) }}"
                               class="form-control creme-form-control @error('tahun_berdiri') is-invalid @enderror" required>
                        @error('tahun_berdiri')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="tagline" class="form-label fw-semibold small">Tagline Utama (Hero Headline) <span class="text-danger">*</span></label>
                    <input type="text" name="tagline" id="tagline"
                           value="{{ old('tagline', $profile->tagline) }}"
                           class="form-control creme-form-control @error('tagline') is-invalid @enderror" required>
                    @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi_hero" class="form-label fw-semibold small">Deskripsi Singkat Hero <span class="text-danger">*</span></label>
                    <textarea name="deskripsi_hero" id="deskripsi_hero" rows="3"
                              class="form-control creme-form-control @error('deskripsi_hero') is-invalid @enderror" required>{{ old('deskripsi_hero', $profile->deskripsi_hero) }}</textarea>
                    @error('deskripsi_hero')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="tentang_kami" class="form-label fw-semibold small">Cerita Perusahaan (About Us) <span class="text-danger">*</span></label>
                    <textarea name="tentang_kami" id="tentang_kami" rows="5"
                              class="form-control creme-form-control @error('tentang_kami') is-invalid @enderror" required>{{ old('tentang_kami', $profile->tentang_kami) }}</textarea>
                    @error('tentang_kami')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="visi" class="form-label fw-semibold small">Visi Perusahaan <span class="text-danger">*</span></label>
                    <textarea name="visi" id="visi" rows="3"
                              class="form-control creme-form-control @error('visi') is-invalid @enderror" required>{{ old('visi', $profile->visi) }}</textarea>
                    @error('visi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-0">
                    <label for="misi" class="form-label fw-semibold small">
                        Misi Perusahaan <span class="text-danger">*</span>
                        <span class="text-muted-warm fw-normal">(Pisahkan tiap poin dengan baris baru)</span>
                    </label>
                    <textarea name="misi" id="misi" rows="4"
                              class="form-control creme-form-control @error('misi') is-invalid @enderror" required>{{ old('misi', $profile->misi) }}</textarea>
                    @error('misi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <h3 class="fs-5 fw-bold mb-3">Kontak &amp; Operasional</h3>

                <div class="mb-3">
                    <label for="alamat" class="form-label fw-semibold small">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea name="alamat" id="alamat" rows="2"
                              class="form-control creme-form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $profile->alamat) }}</textarea>
                    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="telepon" class="form-label fw-semibold small">Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="telepon" id="telepon"
                           value="{{ old('telepon', $profile->telepon) }}"
                           class="form-control creme-form-control @error('telepon') is-invalid @enderror" required>
                    @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email Resmi <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email"
                           value="{{ old('email', $profile->email) }}"
                           class="form-control creme-form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="jam_operasional" class="form-label fw-semibold small">Jam Operasional <span class="text-danger">*</span></label>
                    <input type="text" name="jam_operasional" id="jam_operasional"
                           value="{{ old('jam_operasional', $profile->jam_operasional) }}"
                           class="form-control creme-form-control @error('jam_operasional') is-invalid @enderror" required>
                    @error('jam_operasional')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="instagram" class="form-label fw-semibold small">Instagram <span class="text-danger">*</span></label>
                    <input type="text" name="instagram" id="instagram"
                           value="{{ old('instagram', $profile->instagram) }}"
                           class="form-control creme-form-control @error('instagram') is-invalid @enderror" required>
                    @error('instagram')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="admin-card mb-4">
                <h3 class="fs-5 fw-bold mb-1">Logo Brand (Opsional)</h3>
                <p class="small text-muted-warm mb-3">Tersimpan di <code>public/uploads/company/</code>.</p>

                <div class="text-center p-3 rounded-3 mb-3 border" style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;">
                    @if($profile->logo)
                        <img id="logoPreview" src="{{ asset('uploads/company/' . $profile->logo) }}" alt="Logo" class="rounded-3 object-fit-cover" style="width: 96px; height: 96px;">
                    @else
                        <div id="logoPlaceholder" class="brand-monogram mx-auto" style="width: 72px; height: 72px; font-size: 1.75rem;">C&amp;</div>
                        <img id="logoPreview" src="" alt="Logo Preview" class="rounded-3 object-fit-cover d-none" style="width: 96px; height: 96px;">
                    @endif
                </div>

                <label for="logo" class="upload-dropzone d-block @error('logo') border-danger @enderror">
                    <i class="bi bi-image fs-4 text-caramel d-block mb-1"></i>
                    <span class="small fw-semibold text-caramel">Unggah Logo Baru</span>
                    <input type="file" name="logo" id="logo" accept=".jpg,.jpeg,.png,.webp" class="d-none">
                </label>
                @error('logo')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-creme-primary w-100 py-3">
                <i class="bi bi-save me-1"></i> Simpan Profil Perusahaan
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const logoInput = document.getElementById('logo');
    const preview = document.getElementById('logoPreview');
    const placeholder = document.getElementById('logoPlaceholder');

    if (logoInput && preview) {
        logoInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                if (placeholder) placeholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
