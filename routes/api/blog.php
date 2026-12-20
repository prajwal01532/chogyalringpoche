<?php

use App\Http\Controllers\Api\V1\BlogController;
use Illuminate\Support\Facades\Route;

// Blog list and article (App\Livewire\Blog, BlogDetail)
Route::get('blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
