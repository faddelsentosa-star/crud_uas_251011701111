@extends('layouts.admin')

@section('title', 'Tambah Dessert — Crème & Co. Patisserie')
@section('page_title', 'Tambah Menu Dessert')
@section('breadcrumb', 'Menu Dessert / Tambah Baru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fs-4 fw-bold mb-1">Formulir Menu Dessert Baru</h2>
        <p class="text-muted-warm small mb-0">Lengkapi informasi menu serta unggah foto sajian rasio 4:3.</p>
    </div>
    <a href="{{ route('desserts.index') }}" class="btn btn-creme-outline btn-pill">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<form action="{{ route('desserts.store') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="row g-4">
        {{-- Kolom Kiri: Input Form Terstruktur --}}
        <div class="col-lg-8">
            <div class="admin-card">
                <h3 class="fs-5 fw-bold mb-3">Informasi Menu Dessert</h3>

                <div class="mb-3">
                    <label for="nama_dessert" class="form-label fw-semibold small">
                        Nama Dessert <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="nama_dessert"
                           id="nama_dessert"
                           value="{{ old('nama_dessert') }}"
                           class="form-control creme-form-control @error('nama_dessert') is-invalid @enderror"
                           placeholder="Contoh: Burnt Basque Cheesecake"
                           required>
                    @error('nama_dessert')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="kategori" class="form-label fw-semibold small">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <select name="kategori"
                                id="kategori"
                                class="form-select creme-form-select @error('kategori') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('kategori') === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold small">
                            Status Ketersediaan <span class="text-danger">*</span>
                        </label>
                        <select name="status"
                                id="status"
                                class="form-select creme-form-select @error('status') is-invalid @enderror"
                                required>
                            <option value="Tersedia" {{ old('status', 'Tersedia') === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Habis" {{ old('status') === 'Habis' ? 'selected' : '' }}>Habis</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label fw-semibold small">
                        Harga (Rupiah) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text" style="background-color: var(--creme-bg); border: 1.5px solid var(--creme-border); border-radius: 12px 0 0 12px;">Rp</span>
                        <input type="number"
                               name="harga"
                               id="harga"
                               min="1000"
                               step="500"
                               value="{{ old('harga') }}"
                               class="form-control creme-form-control @error('harga') is-invalid @enderror"
                               style="border-radius: 0 12px 12px 0;"
                               placeholder="58000"
                               required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="deskripsi_singkat" class="form-label fw-semibold small">
                        Deskripsi Singkat
                    </label>
                    <input type="text"
                           name="deskripsi_singkat"
                           id="deskripsi_singkat"
                           value="{{ old('deskripsi_singkat') }}"
                           class="form-control creme-form-control @error('deskripsi_singkat') is-invalid @enderror"
                           placeholder="Ringkasan rasa atau tekstur sajian (opsional)">
                    @error('deskripsi_singkat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="komposisi" class="form-label fw-semibold small">
                        Komposisi Bahan <span class="text-danger">*</span>
                    </label>
                    <textarea name="komposisi"
                              id="komposisi"
                              rows="4"
                              class="form-control creme-form-control @error('komposisi') is-invalid @enderror"
                              placeholder="Tuliskan bahan utama penyusun dessert..."
                              required>{{ old('komposisi') }}</textarea>
                    @error('komposisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <label for="porsi" class="form-label fw-semibold small">Porsi</label>
                        <input type="text" name="porsi" id="porsi"
                               value="{{ old('porsi', '1 Pax') }}"
                               class="form-control creme-form-control @error('porsi') is-invalid @enderror">
                        @error('porsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="kalori" class="form-label fw-semibold small">Kalori</label>
                        <input type="text" name="kalori" id="kalori"
                               value="{{ old('kalori', '320 kkal') }}"
                               class="form-control creme-form-control @error('kalori') is-invalid @enderror">
                        @error('kalori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="ketahanan" class="form-label fw-semibold small">Ketahanan</label>
                        <input type="text" name="ketahanan" id="ketahanan"
                               value="{{ old('ketahanan', '2 Hari') }}"
                               class="form-control creme-form-control @error('ketahanan') is-invalid @enderror">
                        @error('ketahanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="badge_label" class="form-label fw-semibold small">Badge Label</label>
                        <select name="badge_label" id="badge_label" class="form-select creme-form-select @error('badge_label') is-invalid @enderror">
                            @foreach(\App\Models\Dessert::BADGE_LABELS as $lbl)
                                <option value="{{ $lbl }}" {{ old('badge_label', 'Signature') === $lbl ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        @error('badge_label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-creme-primary px-4">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Menu Dessert
                    </button>
                    <a href="{{ route('desserts.index') }}" class="btn btn-creme-outline px-4">
                        Batal
                    </a>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Upload & Live Image Preview Card --}}
        <div class="col-lg-4">
            <div class="admin-card">
                <h3 class="fs-5 fw-bold mb-1">Foto Menu Dessert</h3>
                <p class="small text-muted-warm mb-3">
                    Live preview rasio 4:3 (tersimpan ke <code>public/uploads/desserts/</code>).
                </p>

                <div class="preview-frame-4x3 mb-3" id="previewBox">
                    <div class="text-center p-3 text-muted-warm" id="previewPlaceholder">
                        <i class="bi bi-image fs-1 text-caramel d-block mb-1"></i>
                        <div class="small fw-semibold">Pratinjau Foto Dessert</div>
                        <div class="small" style="font-size: 0.75rem;">Belum ada file dipilih</div>
                    </div>
                    <img id="previewImg" src="" alt="Preview Foto Dessert" class="d-none">
                </div>

                <label for="gambar" class="upload-dropzone d-block mb-2 @error('gambar') border-danger @enderror">
                    <i class="bi bi-cloud-arrow-up fs-3 text-caramel d-block mb-1"></i>
                    <div class="fw-semibold small text-caramel">Pilih Foto Dessert</div>
                    <div class="small text-muted-warm" style="font-size: 0.76rem;">
                        JPG, JPEG, PNG, atau WEBP · Maksimal 2 MB
                    </div>
                    <input type="file"
                           name="gambar"
                           id="gambar"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="d-none">
                </label>

                @error('gambar')
                    <div class="text-danger small fw-semibold mt-1">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('gambar');
    const previewImg = document.getElementById('previewImg');
    const placeholder = document.getElementById('previewPlaceholder');

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('d-none');
                if (placeholder) placeholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
