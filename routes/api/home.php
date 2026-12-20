<?php

use App\Http\Controllers\Api\V1\HomeController;
use Illuminate\Support\Facades\Route;

// Home page (livewire/components/hero.blade.php) and site footer (livewire/components/footer.blade.php).
Route::get('pages/home', [HomeController::class, 'home'])->name('pages.home');
Route::get('home/events', [HomeController::class, 'events'])->name('home.events');
Route::post('subscribe', [HomeController::class, 'subscribe'])->middleware('throttle:10,1,api-subscribe')->name('subscribe');
Route::get('pages/footer', [HomeController::class, 'footer'])->name('pages.footer');
