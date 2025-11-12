<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TrialLessonController;

// Homepagina
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Servicepagina
Route::get('/service', [ServiceController::class, 'index'])->name('service.index');

// Dashboard (beveiligd)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes voor ingelogde gebruikers
Route::middleware('auth')->group(function () {

    // Profiel routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Video routes: volledige CRUD
    Route::resource('videos', VideoController::class)->except(['show']);

    // Admin pagina overzicht proeflessen
    Route::resource('adminproefles', TrialLessonController::class)->except(['show']);
});

// Klanten pagina: view-only, geen auth verplicht
Route::get('/leer-video', [VideoController::class, 'showAll'])->name('videos.showAll');

// =======================
// Routes voor Boek Proefles (bezoekers)
// =======================
Route::get('/proefles', [TrialLessonController::class, 'create'])->name('proefles.create');
Route::post('/proefles', [TrialLessonController::class, 'store'])->name('proefles.store');

require __DIR__.'/auth.php';
