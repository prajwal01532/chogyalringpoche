<?php

// About, Projects and Events pages (React frontend). Loaded inside Route::prefix('v1')->name('api.v1.') in routes/api.php.

use App\Http\Controllers\Api\V1\AboutController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('pages/about', [AboutController::class, 'show'])->name('pages.about');

Route::get('pages/projects', [ProjectController::class, 'index'])->name('pages.projects');
Route::get('projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('pages/events', [EventController::class, 'index'])->name('pages.events');
Route::get('events/{slug}', [EventController::class, 'show'])->name('events.show');
