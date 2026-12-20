<?php

// Website user (student) accounts for the React frontend: sign-in / register / password reset / emailed links,
// and the user's own dashboard. Loaded inside Route::prefix('v1')->name('api.v1.') in routes/api.php.
// Throttles copy the matching web routes in routes/web.php.

use App\Http\Controllers\Api\V1\StudentAuthApiController;
use App\Http\Controllers\Api\V1\StudentDashboardApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('auth.')->controller(StudentAuthApiController::class)->group(function () {
    Route::post('register', 'register')->middleware('throttle:5,1,api-auth-register')->name('register');
    Route::post('login', 'login')->middleware('throttle:10,1,api-auth-login')->name('login');
    Route::post('magic-link', 'sendLink')->middleware('throttle:5,1,api-auth-magic-link')->name('magic-link');
    Route::post('forgot-password', 'sendReset')->middleware('throttle:5,1,api-auth-forgot-password')->name('forgot-password');
    Route::post('reset-password', 'reset')->middleware('throttle:10,1,api-auth-reset-password')->name('reset-password');

    // Emailed links. The email opens the React page /auth/link?u=<this signed URL>, which POSTs it to /auth/link.
    // The signed GET routes also answer directly (Accept: application/json).
    Route::post('link', 'consumeLink')->middleware('throttle:30,1,api-auth-link')->name('link');
    Route::get('signin-link/{student}', 'signInLink')->middleware(['signed', 'throttle:30,1,api-auth-signin-link'])->whereNumber('student')->name('signin-link');
    Route::get('verify-link/{student}', 'verifyLink')->middleware(['signed', 'throttle:30,1,api-auth-verify-link'])->whereNumber('student')->name('verify-link');

    Route::middleware('student.api')->group(function () {
        Route::post('logout', 'logout')->name('logout');
        Route::get('me', 'me')->name('me');
    });
});

Route::prefix('me')->name('me.')->middleware('student.api')->controller(StudentDashboardApiController::class)->group(function () {
    Route::get('dashboard', 'dashboard')->name('dashboard');
    Route::get('messages/{message}', 'message')->whereNumber('message')->name('message');
    Route::post('account', 'updateAccount')->name('account');
    Route::post('avatar', 'updateAvatar')->middleware('throttle:10,1,api-auth-avatar')->name('avatar');
    Route::post('avatar/remove', 'removeAvatar')->name('avatar.remove');
});
