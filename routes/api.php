<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\DessertApiController;
use App\Http\Controllers\Api\PublicApiController;
use Illuminate\Support\Facades\Route;

// Public REST API Endpoints
Route::post('/login', [AuthApiController::class, 'login'])->name('api.login');
Route::get('/desserts', [DessertApiController::class, 'index'])->name('api.desserts.index');
Route::get('/desserts/{id}', [DessertApiController::class, 'show'])->name('api.desserts.show');
Route::get('/company-profile', [PublicApiController::class, 'companyProfile'])->name('api.company-profile');
Route::get('/testimonials', [PublicApiController::class, 'testimonials'])->name('api.testimonials');
Route::post('/contact', [PublicApiController::class, 'storeContact'])->name('api.contact.store');

// Protected REST API Endpoints (Bearer Token)
Route::middleware('api.token')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout'])->name('api.logout');
    Route::get('/me', [AuthApiController::class, 'me'])->name('api.me');

    Route::post('/desserts', [DessertApiController::class, 'store'])->name('api.desserts.store');
    Route::put('/desserts/{id}', [DessertApiController::class, 'update'])->name('api.desserts.update');
    Route::patch('/desserts/{id}', [DessertApiController::class, 'update'])->name('api.desserts.patch');
    Route::delete('/desserts/{id}', [DessertApiController::class, 'destroy'])->name('api.desserts.destroy');
});
