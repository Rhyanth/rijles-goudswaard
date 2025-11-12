<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LessonPackageController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Hier definieer je alle routes voor je applicatie.
|
*/

// Homepagina (kan je teamgenoot laten beheren)
Route::get('/', function () {
    return view('welcome'); // of route naar homepage van je team
})->name('home');

// Overzicht van alle lessenpakketten
Route::get('/lesson-packages', [LessonPackageController::class, 'index'])
    ->name('lesson-packages.index');

// Detailpagina van een specifiek pakket
Route::get('/lesson-packages/{package}', [LessonPackageController::class, 'show'])
    ->name('lesson-packages.show');

// Dashboard (alleen voor ingelogde & geverifieerde gebruikers)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profielroutes (alleen voor ingelogde gebruikers)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Laad authenticatieroutes (login, register, logout, etc.)
require __DIR__.'/auth.php';
