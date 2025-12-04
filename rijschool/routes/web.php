<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PackageDisplayController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TrialLessonController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\AdminRouteController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;

// ---------------------------
// Publieke pagina's
// ---------------------------
Route::get('/', [PackageDisplayController::class, 'home'])->name('home');
Route::get('/tarieven', [PackageDisplayController::class, 'tarieven'])->name('tarieven');
Route::get('/over-ons', function () {
    return view('public.about');
})->name('about');
Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
Route::get('/service', [ServiceController::class, 'index'])->name('service.index');

// ---------------------------
// Winkelmandje routes (Public)
// ---------------------------
Route::post('/cart/add/{package}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{packageId}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');

// Auth gateway voor checkout (voor zowel gasten als ingelogde gebruikers)
Route::get('/cart/auth-gateway', [CartController::class, 'authGateway'])->name('cart.auth.gateway');
Route::get('/checkout-gate', function () {
    return view('checkout-gate');
})->name('checkout.gate');

// Checkout en purchase alleen voor ingelogde gebruikers
Route::middleware(['auth'])->group(function () {
    Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/cart/purchase', [CartController::class, 'purchase'])->name('cart.purchase');
});

// ---------------------------
// Authenticated users
// ---------------------------
Route::middleware(['auth'])->group(function () {

    // Profiel routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes voor users (role: user of admin)
    Route::middleware(['role:user,admin'])->group(function () {
        Route::get('/user/dashboard', [RouteController::class, 'myPackages'])->name('user.dashboard');
        Route::get('/user/route/{route}', [RouteController::class, 'show'])->name('routes.show');
        Route::get('/user/packages', [RouteController::class, 'myPackages'])->name('user.packages');

        // Video routes voor ingelogde gebruikers
        Route::get('/videos', [VideoController::class, 'showAll'])->name('videos.showAll');
        
        // Proeflessen beheer (voor alle ingelogde gebruikers)
        Route::resource('adminproefles', TrialLessonController::class)->except(['show']);
    });

    // ---------------------------
    // Admin routes
    // ---------------------------
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Admin Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard', [
                'userCount' => \App\Models\User::count(),
                'packageCount' => \App\Models\Package::count(),
                'lessonCount' => 0,
                'activeUsers' => \App\Models\User::where('created_at', '>=', now()->subDays(30))->count(),
                'activities' => []
            ]);
        })->name('dashboard');

        // Admin Routes beheer
        Route::resource('routes', AdminRouteController::class);
        
        // Admin Packages beheer
        Route::resource('packages', PackageController::class);
        
        // Admin Videos beheer
        Route::get('videos', [VideoController::class, 'index'])->name('videos.index');
        Route::post('videos', [VideoController::class, 'store'])->name('videos.store');
        Route::put('videos/{video}', [VideoController::class, 'update'])->name('videos.update');
        Route::delete('videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');
    });
});

// ---------------------------
// Auth routes
// ---------------------------
require __DIR__ . '/auth.php';