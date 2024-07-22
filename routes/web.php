<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;

Route::get('/', [WebController::class, 'home'])->name('web.home');
Route::get('/about', [WebController::class, 'about'])->name('web.about');
Route::get('/personal-insurance', [WebController::class, 'personalInsurance'])->name('web.personal-insurance');
Route::get('/commercial-insurance', [WebController::class, 'commercialInsurance'])->name('web.commercial-insurance');
Route::get('/commercial-insurance/truck-insurance', [WebController::class, 'autoInsurance'])->name('web.truck-insurance');
Route::get('/commercial-insurance/general-liability-insurance', [WebController::class, 'generalInsurance'])->name('web.general-liability-insurance');
Route::get('/commercial-insurance/professional-liability-insurance', [WebController::class, 'professionalInsurance'])->name('web.professional-liability-insurance');
Route::get('/contact', [WebController::class, 'contact'])->name('web.contact');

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
