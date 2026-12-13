<?php

use App\Http\Controllers\AdminApiDocsController;
use App\Http\Controllers\AdminCompanyProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminMessageController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminTestimonialController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DessertController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// =====================================================================
// FRONTEND PUBLIK — MULTI-HALAMAN (TANPA LOGIN)
// =====================================================================
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/menu', [FrontendController::class, 'menu'])->name('menu');
Route::get('/menu/{dessert}', [FrontendController::class, 'showMenu'])->name('menu.show');
Route::get('/gallery', [FrontendController::class, 'gallery'])->name('gallery');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontendController::class, 'storeContact'])->name('contact.store');

// =====================================================================
// AUTENTIKASI MANUAL (GUEST ONLY)
// =====================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// =====================================================================
// BACKEND ENTERPRISE ADMIN PANEL (MIDDLEWARE AUTH)
// =====================================================================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/admin', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Wajib didefinisikan SEBELUM resource /admin/desserts
    Route::get('/admin/desserts/export-pdf', [DessertController::class, 'exportPdf'])
        ->name('desserts.export-pdf');
    Route::get('/admin/desserts/export-excel', [DessertController::class, 'exportExcel'])
        ->name('desserts.export-excel');

    Route::resource('/admin/desserts', DessertController::class)
        ->parameters(['desserts' => 'dessert'])
        ->except(['show']);

    // Manajemen Profil Perusahaan & About
    Route::get('/admin/company-profile', [AdminCompanyProfileController::class, 'edit'])
        ->name('admin.company-profile.edit');
    Route::put('/admin/company-profile', [AdminCompanyProfileController::class, 'update'])
        ->name('admin.company-profile.update');

    // Manajemen Pesan Kontak
    Route::get('/admin/messages', [AdminMessageController::class, 'index'])
        ->name('admin.messages.index');
    Route::patch('/admin/messages/{contactMessage}/read', [AdminMessageController::class, 'markAsRead'])
        ->name('admin.messages.read');
    Route::delete('/admin/messages/{contactMessage}', [AdminMessageController::class, 'destroy'])
        ->name('admin.messages.destroy');

    // Manajemen Testimoni Klien
    Route::get('/admin/testimonials', [AdminTestimonialController::class, 'index'])
        ->name('admin.testimonials.index');
    Route::post('/admin/testimonials', [AdminTestimonialController::class, 'store'])
        ->name('admin.testimonials.store');
    Route::delete('/admin/testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy'])
        ->name('admin.testimonials.destroy');

    // Pengaturan Profil Admin
    Route::get('/admin/profile', [AdminProfileController::class, 'edit'])
        ->name('admin.profile.edit');
    Route::put('/admin/profile', [AdminProfileController::class, 'update'])
        ->name('admin.profile.update');

    // Dokumentasi REST API & Live Tester
    Route::get('/admin/api-docs', [AdminApiDocsController::class, 'index'])
        ->name('admin.api-docs');
});
