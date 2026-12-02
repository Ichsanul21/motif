<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WhatsAppController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/work', [PageController::class, 'work'])->name('work');
Route::get('/work/{slug}', [PageController::class, 'album'])->name('work.album');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::get('/wa', WhatsAppController::class)->name('whatsapp')->middleware('throttle:30,1');

Route::prefix('en')->name('en.')->group(function (): void {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/work', [PageController::class, 'work'])->name('work');
    Route::get('/work/{slug}', [PageController::class, 'album'])->name('work.album');
    Route::get('/services', [PageController::class, 'services'])->name('services');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
});

Route::get('/internal/leads', [LeadController::class, 'index'])
    ->name('leads.index')
    ->middleware('lead.access');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
