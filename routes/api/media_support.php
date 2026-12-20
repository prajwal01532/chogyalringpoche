<?php

use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\MediaController;
use App\Http\Controllers\Api\V1\SupportController;
use Illuminate\Support\Facades\Route;

// Media (livewire/media + /media/{type}/{index} closure), Support BIA (donations, corporate), Contact (+ form).
Route::get('pages/media', [MediaController::class, 'page'])->name('pages.media');
Route::get('media/{type}/{index}', [MediaController::class, 'show'])->name('media.show');

Route::get('pages/donations', [SupportController::class, 'donations'])->name('pages.donations');
Route::get('pages/corporate', [SupportController::class, 'corporate'])->name('pages.corporate');

Route::get('pages/contact', [ContactController::class, 'page'])->name('pages.contact');
Route::post('contact/validate', [ContactController::class, 'validateField'])->middleware('throttle:60,1,contact-validate')->name('contact.validate');
Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:5,1,contact-send')->name('contact.store');
