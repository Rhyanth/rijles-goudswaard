<?php

use App\Http\Controllers\RouteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PakketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminRouteController;

// Publiek: bezoekers
Route::get('/', function () {
    return view('public.home'); // homepagina
})->name('home');

// Authenticated users
Route::middleware(['auth'])->group(function () {

    // Profiel routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes voor users (role: user of admin)
    Route::middleware('auth', 'role:user')->group(function () {
        Route::get('/user/dashboard', [RouteController::class, 'index'])->name('user.dashboard');

        Route::get('/user/route/{route}', [RouteController::class, 'show'])->name('routes.show');

        Route::get('/user/packages', [PakketController::class, 'index'])->name('user.packages.index');
        Route::get('/user/packages/{pakket}', [PakketController::class, 'show'])->name('user.packages.show');
    });

    // Admin routes (volledige CRUD)
    Route::middleware('auth', 'role:admin')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('routes', AdminRouteController::class);
            Route::resource('pakketten', PakketController::class);
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');
        });
    });
});

require __DIR__ . '/auth.php';

