@extends('layouts.admin')

@section('title', 'Edit Dessert — Crème & Co. Patisserie')
@section('page_title', 'Edit Menu Dessert')
@section('breadcrumb', 'Menu Dessert / Edit #' . $dessert->id_dessert)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fs-4 fw-bold mb-1">Perbarui: {{ $dessert->nama_dessert }}</h2>
        <p class="text-muted-warm small mb-0">Ubah informasi menu atau unggah foto pengganti bila diperlukan.</p>
    </div>
    <a href="{{ route('desserts.index') }}" class="btn btn-creme-outline btn-pill">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<form action="{{ route('desserts.update', $dessert->id_dessert) }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @method('PUT')

    <div class="row g-4">
        {{-- Kolom Kiri: Input Form --}}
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
                           value="{{ old('nama_dessert', $dessert->nama_dessert) }}"
                           class="form-control creme-form-control @error('nama_dessert') is-invalid @enderror"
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
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('kategori', $dessert->kategori) === $cat ? 'selected' : '' }}>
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
                            <option value="Tersedia" {{ old('status', $dessert->status) === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Habis" {{ old('status', $dessert->status) === 'Habis' ? 'selected' : '' }}>Habis</option>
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
                               value="{{ old('harga', $dessert->harga) }}"
                               class="form-control creme-form-control @error('harga') is-invalid @enderror"
                               style="border-radius: 0 12px 12px 0;"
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
                           value="{{ old('deskripsi_singkat', $dessert->deskripsi_singkat) }}"
                           class="form-control creme-form-control @error('deskripsi_singkat') is-invalid @enderror">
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
                              required>{{ old('komposisi', $dessert->komposisi) }}</textarea>
                    @error('komposisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <label for="porsi" class="form-label fw-semibold small">Porsi</label>
                        <input type="text" name="porsi" id="porsi"
                               value="{{ old('porsi', $dessert->porsi ?? '1 Pax') }}"
                               class="form-control creme-form-control @error('porsi') is-invalid @enderror">
                        @error('porsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="kalori" class="form-label fw-semibold small">Kalori</label>
                        <input type="text" name="kalori" id="kalori"
                               value="{{ old('kalori', $dessert->kalori ?? '320 kkal') }}"
                               class="form-control creme-form-control @error('kalori') is-invalid @enderror">
                        @error('kalori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="ketahanan" class="form-label fw-semibold small">Ketahanan</label>
                        <input type="text" name="ketahanan" id="ketahanan"
                               value="{{ old('ketahanan', $dessert->ketahanan ?? '2 Hari') }}"
                               class="form-control creme-form-control @error('ketahanan') is-invalid @enderror">
                        @error('ketahanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="badge_label" class="form-label fw-semibold small">Badge Label</label>
                        <select name="badge_label" id="badge_label" class="form-select creme-form-select @error('badge_label') is-invalid @enderror">
                            @foreach(\App\Models\Dessert::BADGE_LABELS as $lbl)
                                <option value="{{ $lbl }}" {{ old('badge_label', $dessert->badge_label ?? 'Signature') === $lbl ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        @error('badge_label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-creme-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('desserts.index') }}" class="btn btn-creme-outline px-4">
                        Batal
                    </a>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Upload & Live Preview --}}
        <div class="col-lg-4">
            <div class="admin-card">
                <h3 class="fs-5 fw-bold mb-1">Foto Menu Dessert</h3>
                <p class="small text-muted-warm mb-3">
                    Biarkan kosong jika tidak ingin mengganti foto saat ini.
                </p>

                <div class="preview-frame-4x3 mb-3">
                    <img id="previewImg"
                         src="{{ asset('uploads/desserts/' . $dessert->gambar) }}"
                         alt="{{ $dessert->nama_dessert }}">
                </div>

                <label for="gambar" class="upload-dropzone d-block mb-2 @error('gambar') border-danger @enderror">
                    <i class="bi bi-arrow-repeat fs-3 text-caramel d-block mb-1"></i>
                    <div class="fw-semibold small text-caramel">Ganti Foto Dessert (Opsional)</div>
                    <div class="small text-muted-warm" style="font-size: 0.76rem;">
                        JPG, JPEG, PNG, atau WEBP · Maksimal 2 MB
                    </div>
                    <input type="file"
                           name="gambar"
                           id="gambar"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="d-none">
                </label>

                <div class="small text-muted-warm mt-2 p-2 rounded-3" style="background-color: var(--creme-bg);">
                    <i class="bi bi-info-circle me-1 text-caramel"></i>
                    File lama (<code>{{ $dessert->gambar }}</code>) akan otomatis dihapus bila foto baru diunggah.
                </div>

                @error('gambar')
                    <div class="text-danger small fw-semibold mt-2">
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

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
