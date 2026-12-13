@extends('layouts.admin')

@section('title', 'Profil Admin — Crème & Co. Patisserie')
@section('page_title', 'Pengaturan Profil Admin')
@section('breadcrumb', 'Akun & Keamanan / Profil Admin')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card text-center">
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center text-white font-serif fw-bold"
                 style="width: 88px; height: 88px; font-size: 2rem; background: linear-gradient(135deg, var(--creme-caramel) 0%, var(--creme-espresso) 100%);">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h2 class="fs-4 fw-bold mb-1">{{ $user->name }}</h2>
            <div class="small text-caramel fw-semibold mb-2">@ {{ $user->username }}</div>
            <div class="small text-muted-warm mb-3">{{ $user->email }}</div>
            <div class="p-3 rounded-3 small text-start" style="background-color: var(--creme-bg); border: 1px solid var(--creme-border);">
                <div class="fw-bold mb-1">Hak Akses Administrator</div>
                <div class="text-muted-warm">Mengelola katalog menu dessert, laporan PDF/Excel, profil perusahaan, pesan kontak, dan testimoni.</div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card">
            <h3 class="fs-5 fw-bold mb-3">Perbarui Informasi Akun &amp; Password</h3>

            <form action="{{ route('admin.profile.update') }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name"
                           value="{{ old('name', $user->name) }}"
                           class="form-control creme-form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="username" class="form-label fw-semibold small">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="username"
                               value="{{ old('username', $user->username) }}"
                               class="form-control creme-form-control @error('username') is-invalid @enderror" required>
                        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold small">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email"
                               value="{{ old('email', $user->email) }}"
                               class="form-control creme-form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="pt-3 border-top mb-3" style="border-color: var(--creme-border) !important;">
                    <h4 class="fs-6 fw-bold mb-1">Ganti Password (Opsional)</h4>
                    <p class="small text-muted-warm mb-3">Kosongkan kolom di bawah jika tidak ingin mengubah password.</p>

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold small">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password"
                               class="form-control creme-form-control @error('current_password') is-invalid @enderror"
                               placeholder="Wajib diisi jika mengganti password">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold small">Password Baru</label>
                            <input type="password" name="password" id="password"
                                   class="form-control creme-form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 6 karakter">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="form-control creme-form-control"
                                   placeholder="Ulangi password baru">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-creme-primary px-4">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
