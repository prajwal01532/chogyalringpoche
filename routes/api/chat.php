<?php

use App\Http\Controllers\Api\V1\ChatApiController;
use App\Http\Controllers\PushController;
use App\Http\Controllers\StudentChatController;
use Illuminate\Support\Facades\Route;

// Chat with Chogyal Rinpoche + phone/computer notifications for the React frontend.
// The same controllers as the Blade site (routes/web.php my-courses/chat*, push/*): student.api signs the
// token's user in on the "student" guard, which is what they read. Own throttle counters (3rd argument).
Route::middleware('student.api')->group(function () {
    Route::get('chat/config', [ChatApiController::class, 'config'])->middleware('throttle:60,1,api-chat-config')->name('chat.config');

    Route::prefix('chat')->controller(StudentChatController::class)->group(function () {
        Route::get('/', 'index')->middleware('throttle:150,1,api-chat-poll')->name('chat');
        Route::post('/', 'store')->middleware('throttle:20,1,api-chat-send')->name('chat.store');
        Route::post('/typing', 'typing')->middleware('throttle:60,1,api-chat-typing')->name('chat.typing');
        Route::post('/read', 'markRead')->middleware('throttle:60,1,api-chat-read')->name('chat.read');
        Route::post('/{message}/react', 'react')->whereNumber('message')->middleware('throttle:60,1,api-chat-act')->name('chat.react');
        Route::post('/{message}/remove', 'remove')->whereNumber('message')->middleware('throttle:60,1,api-chat-act')->name('chat.remove');
        Route::post('/{message}/unsend', 'unsend')->whereNumber('message')->middleware('throttle:60,1,api-chat-act')->name('chat.unsend');
    });

    Route::controller(PushController::class)->group(function () {
        Route::post('push/subscribe', 'subscribe')->middleware('throttle:30,1,api-push')->name('push.subscribe');
        Route::post('push/unsubscribe', 'unsubscribe')->middleware('throttle:30,1,api-push')->name('push.unsubscribe');
        Route::get('push/inbox', 'inbox')->middleware('throttle:120,1,api-push-inbox')->name('push.inbox');
    });
});

// A file in the user's chat, for <img>/<audio>/<video> (which cannot send the Bearer token): the chat JSON
// gives each of the user's own files a temporary signed URL to this route (ChatMessage::toChatArray).
Route::get('chat/files/{message}', [ChatApiController::class, 'file'])
    ->whereNumber('message')->middleware(['signed', 'throttle:120,1,api-chat-file'])->name('chat.file');
