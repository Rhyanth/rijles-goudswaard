<?php

use App\Http\Controllers\PackageDisplayController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TrialLessonController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\AdminRouteController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;



// Publieke pagina's
// Publieke pagina's
Route::get('/', [PackageDisplayController::class, 'home'])->name('home');
Route::get('/tarieven', [PackageDisplayController::class, 'tarieven'])->name('tarieven');
Route::get('/over-ons', function () {
    return view('public.about');
})->name('about');


Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');

// Contact routes
Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// Winkelmandje routes (beschikbaar voor iedereen, ook niet-ingelogde bezoekers)
Route::post('/cart/add/{package}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{packageId}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/cart/purchase', [CartController::class, 'purchase'])->name('cart.purchase');
Route::get('/cart/auth', [CartController::class, 'authGateway'])->name('cart.auth.gateway');
Route::get('/checkout-gate', function () {
    return view('checkout-gate');
})->name('checkout.gate');
Route::get('/cart/auth-gateway', [CartController::class, 'authGateway'])->name('cart.auth-gateway');


// Authenticated users
Route::middleware(['auth'])->group(function () {

    // Profiel routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes voor users (role: user of admin)
    Route::middleware('auth', 'role:user,admin')->group(function () {
        Route::get('/user/dashboard', [RouteController::class, 'myPackages'])->name('user.dashboard');
        Route::get('/user/route/{route}', [RouteController::class, 'show'])->name('routes.show');
        Route::get('/user/packages', [RouteController::class, 'myPackages'])->name('user.packages');
        // Klanten pagina: view-only, geen auth verplicht
        Route::get('/leer-video', [VideoController::class, 'showAll'])->name('videos.showAll');

    });


    Route::middleware('auth', 'role:admin')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {

            Route::get('/dashboard', function () {
                return view('admin.dashboard', [
                    'userCount' => \App\Models\User::count(),
                    'packageCount' => \App\Models\Package::count(), 'lessonCount' => 0,
                    'activeUsers' => \App\Models\User::where('created_at', '>=', now()->subDays(30))->count(),
                    'activities' => []
                ]);
            })->name('dashboard');

            // Gebruik AdminRouteController (met de import hierboven)
            Route::resource('routes', AdminRouteController::class);
            Route::resource('packages', PackageController::class);
        });
    });

// Servicepagina
    Route::get('/service', [ServiceController::class, 'index'])->name('service.index');

//// Dashboard (alleen voor ingelogde gebruikers)
//    Route::get('/dashboard', function () {
//        return view('dashboard');
//    })->middleware(['auth', 'verified'])->name('dashboard');



    // Admin pagina overzicht proeflessen
    Route::resource('adminproefles', TrialLessonController::class)->except(['show']);
});

require __DIR__ . '/auth.php';
