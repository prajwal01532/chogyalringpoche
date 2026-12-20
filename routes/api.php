<?php

use App\Http\Controllers\Api\SiteSyncController;
use App\Http\Middleware\VerifySiteSyncToken;
use Illuminate\Support\Facades\Route;

// Receives blog post and course changes from the local admin (see App\Services\SiteSync\SiteSync).
Route::prefix('site-sync')
    ->middleware([VerifySiteSyncToken::class, 'throttle:120,1'])
    ->group(function () {
        Route::post('{type}/delete', [SiteSyncController::class, 'delete']);
        Route::post('{type}', [SiteSyncController::class, 'save']);
    });

// Dodo Payments webhooks: unlock / lock bought courses (signature-checked in the controller).
Route::post('webhooks/dodo', \App\Http\Controllers\DodoWebhookController::class)->name('webhooks.dodo');

// JSON API for the React frontend (frontend/). One file per area in routes/api/.
// Language: X-Locale header. Signed-in website user: "Authorization: Bearer <token>" (student.api middleware).
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('site', [\App\Http\Controllers\Api\V1\SiteController::class, 'show'])->name('site');

    foreach (glob(__DIR__.'/api/*.php') as $file) {
        require $file;
    }
});
