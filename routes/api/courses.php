<?php

// Course catalogue, course page, buying and workbook links (React frontend).
// Loaded inside Route::prefix('v1')->name('api.v1.') in routes/api.php.

use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\CoursePurchaseApiController;
use Illuminate\Support\Facades\Route;

// Public pages; "owned" / progress / unlocked lessons when a user's token is sent
Route::middleware('student.api.optional')->group(function () {
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{slug}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('courses/{slug}/purchase-status', [CoursePurchaseApiController::class, 'status'])->name('courses.purchase-status');
    Route::get('c/{keyword}', [CourseController::class, 'short'])
        ->where('keyword', '[A-Za-z0-9-]{1,40}')->name('courses.short');
});

// Signed-in users only
Route::middleware('student.api')->group(function () {
    Route::post('courses/{slug}/buy', [CoursePurchaseApiController::class, 'buy'])
        ->middleware('throttle:10,1,api-course-buy')->name('courses.buy');
    Route::post('courses/{slug}/lessons/{lesson}/complete', [CourseController::class, 'toggleComplete'])
        ->whereNumber('lesson')->middleware('throttle:60,1,api-lesson-complete')->name('courses.lessons.complete');
    Route::get('courses/{slug}/workbook-link', [CourseController::class, 'workbookLink'])
        ->middleware('throttle:30,1,api-workbook')->name('courses.workbook-link');
});
