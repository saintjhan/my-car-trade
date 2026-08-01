<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\VerifyEmaillController;
use App\Http\Controllers\OptionsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/api/cities', [OptionsController::class, 'citiesByState'])->name('api.cities');
Route::get('/api/models', [OptionsController::class, 'modelsByMaker'])->name('api.models');

// Auth
Route::get('/register', [RegisterUserController::class, 'create'])->name('register');
Route::post('/register', [RegisterUserController::class, 'store'])->name('register');

Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store'])->name('login');
Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

// Verify Email
Route::get('/email/verify', [VerifyEmaillController::class , 'emailNotice'])
->name('verification.notice');


Route::get('/email/verify/{id}/{hash}', [VerifyEmaillController::class , 'emailVerify'])
->middleware(['signed'])->name('verification.verify');

Route::post('/email/verification-notification', [VerifyEmaillController::class, 'resend'])
->middleware(['auth', 'throttle:6,1'])->name('verification.send');
// Car

// Public Routes
Route::get('car/search', [CarController::class, 'search'])->name('car.search');

// Authenticated Routes
Route::middleware(['auth','verified'])->group(function () {
    Route::prefix('/car')->group(function () {
        Route::get('/watchlist', [CarController::class, 'watchlist'])->name('car.watchlist');
        Route::get('/', [CarController::class, 'index'])->name('car.index');
        Route::get('/create', [CarController::class, 'create'])->name('car.create');
        Route::post('', [CarController::class, 'store'])->name('car.store');
        Route::get('/{car}/edit', [CarController::class, 'edit'])->name('car.edit')->can('edit', 'car');
        Route::put('/update/{car}', [CarController::class, 'update'])->name('car.update')->can('edit', 'car');
        Route::delete('/{car}', [CarController::class, 'destroy'])->name('car.destroy')->can('delete', 'car');
        Route::post('/{car}/favourite', [CarController::class, 'toggleFavourite'])->name('car.favourite');
    });
});

// Public route for viewing a single car
Route::get('car/{car}', [CarController::class, 'show'])->name('car.show');