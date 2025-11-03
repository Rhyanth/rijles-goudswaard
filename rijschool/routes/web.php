<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;

// Homepage → toont de diensten-overzichtpagina
Route::get('/', [ServiceController::class, 'index'])->name('home');

// Optioneel: aparte route voor diensten
Route::get('/diensten', [ServiceController::class, 'index'])->name('services.index');

// Contactpagina (optioneel)
Route::get('/contact', function () {
    return view('contact'); // maak later resources/views/contact.blade.php
})->name('contact');
