<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// Root redirects to default locale
Route::get('/', fn () => redirect('/fr'));

// Localized routes
Route::prefix('{locale}')
    ->where(['locale' => 'fr|en'])
    ->middleware(SetLocale::class)
    ->group(function () {
        // Public pages
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('/cabinet', [PageController::class, 'about'])->name('about');
        Route::get('/contact', [PageController::class, 'contact'])->name('contact');
        Route::post('/contact', [ContactFormController::class, 'store'])->name('contact.store');

        // Auth (guest only)
        Route::middleware('guest')->group(function () {
            Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
            Route::post('/connexion', [AuthController::class, 'login']);
            Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
            Route::post('/inscription', [AuthController::class, 'register']);
        });

        // Logout (authenticated)
        Route::post('/deconnexion', [AuthController::class, 'logout'])
            ->middleware('auth')
            ->name('logout');

        // Patient dashboard (authenticated)
        Route::get('/espace-patient', [DashboardController::class, 'index'])
            ->middleware('auth')
            ->name('dashboard');
    });
