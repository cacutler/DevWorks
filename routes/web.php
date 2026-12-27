<?php

use App\Http\Controllers\RequestsController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::middleware(['auth'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});
Route::middleware(['auth'])->group(function () {
    Route::post('requests/{requestRecord}/claim', [RequestsController::class, 'claim'])->name('requests.claim');
    Route::resource('requests', RequestsController::class)->parameters(['requests' => 'requestRecord']);
    Route::resource('reviews', ReviewController::class)->parameters(['reviews' => 'review']);
    Route::resource('testimonials', TestimonialController::class);
});
require __DIR__.'/settings.php';
