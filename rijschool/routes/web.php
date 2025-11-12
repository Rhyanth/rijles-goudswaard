<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TrialLessonController;
use App\Http\Controllers\LessonPackageController;


// Homepagina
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
    return view('welcome'); // of route naar homepage van je team
})->name('home');

// Overzicht van alle lessenpakketten
Route::get('/lesson-packages', [LessonPackageController::class, 'index'])
    ->name('lesson-packages.index');



