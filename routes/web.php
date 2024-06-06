<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;

Route::get('/', [WebController::class, 'home'])->name('web.home');
Route::get('/about', [WebController::class, 'about'])->name('web.about');
Route::get('/products', [WebController::class, 'products'])->name('web.products');
Route::get('/quote', [WebController::class, 'quote'])->name('web.quote');

/**
 * Protected routes
 */

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/slides', \App\Livewire\Slider\Index::class)->name('slides.index');
});
