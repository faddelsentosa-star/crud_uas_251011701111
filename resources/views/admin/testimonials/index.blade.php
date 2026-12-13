@extends('layouts.admin')

@section('title', 'Testimoni Klien — Crème & Co. Patisserie')
@section('page_title', 'Manajemen Testimoni Klien')
@section('breadcrumb', 'Konten Website / Testimoni Pelanggan')

@section('content')
<div class="row g-4">
    {{-- Form Tambah Testimoni --}}
    <div class="col-lg-4">
        <div class="admin-card">
            <h2 class="fs-5 fw-bold mb-1">Tambah Testimoni Baru</h2>
            <p class="small text-muted-warm mb-3">Testimoni yang ditambahkan akan langsung tampil di halaman Beranda.</p>

            <form action="{{ route('admin.testimonials.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="nama_klien" class="form-label fw-semibold small">Nama Klien <span class="text-danger">*</span></label>
                    <input type="text" name="nama_klien" id="nama_klien"
                           value="{{ old('nama_klien') }}"
                           class="form-control creme-form-control @error('nama_klien') is-invalid @enderror"
                           placeholder="Contoh: Amanda Hartono" required>
                    @error('nama_klien')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="jabatan" class="form-label fw-semibold small">Jabatan / Instansi <span class="text-danger">*</span></label>
                    <input type="text" name="jabatan" id="jabatan"
                           value="{{ old('jabatan') }}"
                           class="form-control creme-form-control @error('jabatan') is-invalid @enderror"
                           placeholder="Contoh: Event Director, Bank Nusantara" required>
                    @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="rating" class="form-label fw-semibold small">Rating Bintang <span class="text-danger">*</span></label>
                    <select name="rating" id="rating" class="form-select creme-form-select @error('rating') is-invalid @enderror" required>
                        @for($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" {{ (int) old('rating', 5) === $r ? 'selected' : '' }}>
                                {{ $r }} Bintang {{ str_repeat('★', $r) }}
                            </option>
                        @endfor
                    </select>
                    @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="isi_testimoni" class="form-label fw-semibold small">Isi Testimoni <span class="text-danger">*</span></label>
                    <textarea name="isi_testimoni" id="isi_testimoni" rows="4"
                              class="form-control creme-form-control @error('isi_testimoni') is-invalid @enderror"
                              placeholder="Tuliskan ulasan atau pengalaman klien..." required>{{ old('isi_testimoni') }}</textarea>
                    @error('isi_testimoni')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-creme-primary w-100">
                    <i class="bi bi-plus-circle me-1"></i> Simpan Testimoni
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar Testimoni Aktif --}}
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fs-5 fw-bold mb-0">Daftar Testimoni Aktif ({{ $testimonials->count() }})</h2>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-creme-outline">
                    Lihat di Beranda <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>

            <div class="d-flex flex-column gap-3">
                @forelse($testimonials as $item)
                    <div class="p-3 rounded-3 border d-flex flex-column flex-sm-row justify-content-between gap-3"
                         style="background-color: var(--creme-bg); border-color: var(--creme-border) !important;">
                        <div>
                            <div class="text-gold small mb-1">
                                @for($s = 1; $s <= 5; $s++)
                                    <i class="bi {{ $s <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <div class="fw-bold">{{ $item->nama_klien }}</div>
                            <div class="small text-caramel fw-semibold mb-2">{{ $item->jabatan }}</div>
                            <p class="small text-muted-warm mb-0">“{{ $item->isi_testimoni }}”</p>
                        </div>

                        <div class="flex-shrink-0">
                            <form action="{{ route('admin.testimonials.destroy', $item->id) }}"
                                  method="POST"
                                  class="delete-testimonial-form"
                                  data-name="{{ $item->nama_klien }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm px-2.5 py-1 border-0"
                                        style="background-color: var(--creme-danger-bg); color: var(--creme-danger); border-radius: 8px;"
                                        title="Hapus Testimoni">
                                    <i class="bi bi-trash3"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted-warm small">Belum ada testimoni tersimpan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).on('submit', '.delete-testimonial-form', function (e) {
    e.preventDefault();
    const form = this;
    const name = $(this).data('name');
    Swal.fire({
        title: 'Hapus Testimoni?',
        html: 'Testimoni dari <strong>' + $('<div>').text(name).html() + '</strong> akan dihapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#B43B3B',
        cancelButtonColor: '#6E5D56',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((r) => { if (r.isConfirmed) form.submit(); });
});
</script>
@endpush
