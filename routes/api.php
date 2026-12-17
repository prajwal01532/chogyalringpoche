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
