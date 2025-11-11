<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LessonPackageController;

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Show route voor individuele lespakketten
Route::get('/lessonpackages', [LessonPackageController::class, 'show'])
    ->name('lesson-packages.show');

// Optional: beveiligde routes (auth) als nodig
Route::middleware(['auth'])->group(function () {
    Route::post('/lesson-packages/{package}/purchase', [LessonPackageController::class, 'purchase'])
        ->name('lesson-packages.purchase');

    Route::get('/lesson-packages/{package}/start', [LessonPackageController::class, 'start'])
        ->name('lesson-packages.start');

    Route::get('/my-packages', [LessonPackageController::class, 'myPackages'])
        ->name('lesson-packages.my-packages');
});
