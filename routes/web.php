<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;

Route::get('/', [WebController::class, 'home'])->name('web.home');
Route::get('/about', [WebController::class, 'about'])->name('web.about');
Route::get('/personal-insurance', [WebController::class, 'personalInsurance'])->name('web.personal-insurance');
Route::get('/commercial-insurance', [WebController::class, 'commercialInsurance'])->name('web.commercial-insurance');
Route::get('/quote', [WebController::class, 'quote'])->name('web.quote');

/**
 * Protected routes
 */

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->prefix('admin')->group(function () {
    Route::get('/leads', \App\Livewire\Lead\Index::class)->name('lead.index');
    Route::get('/leads/{lead}', \App\Livewire\Lead\Details::class)->name('lead.details');
    Route::get('/slides', \App\Livewire\Slider\Index::class)->name('slides.index');
});
