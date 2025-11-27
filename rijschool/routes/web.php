<?php

use App\Http\Controllers\RouteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TrialLessonController;
use App\Http\Controllers\LessonPackageController;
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

    });


    Route::middleware('auth', 'role:admin')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {

            Route::get('/dashboard', function () {
                return view('admin.dashboard', [
                    'userCount' => \App\Models\User::count(),
                    'packageCount' => 0,
                    'lessonCount' => 0,
                    'activeUsers' => \App\Models\User::where('created_at', '>=', now()->subDays(30))->count(),
                    'activities' => []
                ]);
            })->name('dashboard');

            // Gebruik AdminRouteController (met de import hierboven)
            Route::resource('routes', AdminRouteController::class);
        });
    });

// Servicepagina
Route::get('/service', [ServiceController::class, 'index'])->name('service.index');

// Dashboard (alleen voor ingelogde gebruikers)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


    // Video routes: volledige CRUD
    Route::resource('videos', VideoController::class)->except(['show']);

    // Admin pagina overzicht proeflessen
    Route::resource('adminproefles', TrialLessonController::class)->except(['show']);
});


// Overzicht van alle lessenpakketten
Route::get('/lesson-packages', [LessonPackageController::class, 'index'])
    ->name('lesson-packages.index');

// Detailpagina van een specifiek pakket
Route::get('/lesson-packages/{package}', [LessonPackageController::class, 'show'])
    ->name('lesson-packages.show');

require __DIR__ . '/auth.php';
