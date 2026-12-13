@extends('layouts.public')

@section('title', 'Login Admin — Crème & Co. Patisserie')

@section('content')
<div class="login-shell">
    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            {{-- Left Visual Split Panel --}}
            <div class="col-lg-6 d-none d-lg-block login-visual-pane">
                <img src="{{ asset('images/login-patisserie.jpg') }}" alt="Crème & Co. Patisserie Kitchen" class="login-bg-photo">
                <div class="login-visual-overlay">
                    <div>
                        <a href="{{ route('home') }}" class="text-decoration-none">
                            <span class="font-serif fw-bold fs-3 text-white d-block">Crème &amp; Co. Patisserie</span>
                            <span class="small fw-bold text-uppercase" style="letter-spacing: 0.2em; color: var(--creme-gold);">
                                Editorial Artisan Bakery
                            </span>
                        </a>
                    </div>

                    <div class="my-auto">
                        <blockquote class="font-serif text-white mb-4" style="font-size: 2.15rem; line-height: 1.28;">
                            “Every confection tells a quiet story of cultured butter, patience, and warm hospitality.”
                        </blockquote>
                        <p class="mb-0" style="color: #E6DDD4; max-width: 460px;">
                            Portal administrasi katalog menu dessert untuk pengelolaan data sajian, foto produk, serta laporan PDF &amp; Excel.
                        </p>
                    </div>

                    <div class="small" style="color: var(--creme-gold);">
                        <a href="{{ route('home') }}" class="text-decoration-none" style="color: var(--creme-gold);">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Publik
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right Form Panel --}}
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-sm-5">
                <div class="login-card">
                    <div class="d-lg-none mb-3">
                        <a href="{{ route('home') }}" class="brand-mark">
                            <span class="brand-mark-title">Crème &amp; Co.</span>
                            <span class="brand-mark-sub">Patisserie</span>
                        </a>
                    </div>

                    <h1 class="fs-2 fw-bold mb-1">Masuk Admin</h1>
                    <p class="text-muted-warm small mb-4">
                        Gunakan email atau username Anda untuk mengelola katalog menu dessert.
                    </p>

                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 small py-2 px-3 mb-3">
                            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 mb-3">
                            <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="login" class="form-label fw-semibold small">Email atau Username</label>
                            <div class="input-group creme-input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text"
                                       class="form-control @error('login') is-invalid @enderror"
                                       id="login"
                                       name="login"
                                       value="{{ old('login') }}"
                                       placeholder="faddelsentosa@gmail.com atau fadel"
                                       required
                                       autofocus>
                            </div>
                            @error('login')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <div class="input-group creme-input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="Masukkan password Anda"
                                       required>
                                <button type="button"
                                        class="btn border border-start-0"
                                        style="background-color: var(--creme-bg); border-color: var(--creme-border) !important; border-radius: 0 12px 12px 0;"
                                        id="togglePassword"
                                        title="Lihat/Sembunyikan Password">
                                    <i class="bi bi-eye text-muted-warm"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-muted-warm" for="remember">
                                    Ingat sesi saya
                                </label>
                            </div>
                            <a href="{{ route('home') }}" class="small text-caramel text-decoration-none fw-semibold">
                                Lihat Website
                            </a>
                        </div>

                        <button type="submit" class="btn btn-creme-primary w-100 py-2.5 mb-4">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                        </button>
                    </form>

                    {{-- Kotak Informasi Kredensial Demo Wajib UAS --}}
                    <div class="demo-credentials-box mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="eyebrow-label" style="font-size: 0.7rem;">Kredensial Login Demo Admin</span>
                            <button type="button" class="btn btn-sm btn-creme-outline py-0 px-2 small" id="fillDemoBtn">
                                Isi Otomatis
                            </button>
                        </div>
                        <div class="small" style="line-height: 1.65;">
                            <div><strong>Email:</strong> <code>faddelsentosa@gmail.com</code></div>
                            <div><strong>Username:</strong> <code>fadel</code></div>
                            <div><strong>Password:</strong> <code>password123</code></div>
                        </div>
                    </div>

                    <div class="text-center small text-muted-warm pt-2 border-top" style="border-color: var(--creme-border) !important;">
                        Rekayasa Web | SI UNPAM
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('togglePassword');
    const passInput = document.getElementById('password');
    const loginInput = document.getElementById('login');
    const fillDemoBtn = document.getElementById('fillDemoBtn');

    if (toggleBtn && passInput) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            this.innerHTML = isHidden
                ? '<i class="bi bi-eye-slash text-muted-warm"></i>'
                : '<i class="bi bi-eye text-muted-warm"></i>';
        });
    }

    if (fillDemoBtn) {
        fillDemoBtn.addEventListener('click', function () {
            loginInput.value = 'fadel';
            passInput.value = 'password123';
        });
    }
});
</script>
@endpush
