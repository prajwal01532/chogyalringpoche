<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\StudentChatController;
use App\Models\ChatMessage;
use App\Support\WebPush;
use Illuminate\Http\JsonResponse;

/** The bits of the chat box that the Blade partial (student/partials/chat.blade.php) embeds in the page. */
class ChatApiController extends Controller
{
    /** GET /api/v1/chat/config */
    public function config(): JsonResponse
    {
        $sound = public_path('sounds/new-message.mp3');

        return response()->json([
            'reactions' => ChatMessage::REACTIONS,
            'max_file_kb' => ChatMessage::ATTACHMENT_MAX_KB,
            'file_types' => ChatMessage::ATTACHMENT_TYPES,
            'voice_max' => ChatMessage::VOICE_MAX_SECONDS,
            'max_length' => ChatMessage::MAX_LENGTH,
            'rinpoche_name' => ChatMessage::RINPOCHE_NAME,
            'rinpoche_avatar' => ChatMessage::rinpocheAvatarUrl(),
            'sound_url' => file_exists($sound) ? asset('sounds/new-message.mp3').'?v='.filemtime($sound) : null,
            'vapid_public_key' => WebPush::publicKey(),
        ]);
    }

    /**
     * GET /api/v1/chat/files/{message}?expires=…&signature=… — only reachable through the signed URL that
     * the owner's own chat JSON contains. Same checks as StudentChatController::file.
     */
    public function file(int $message): \Symfony\Component\HttpFoundation\Response
    {
        $msg = ChatMessage::whereKey($message)->firstOrFail();
        abort_if(!$msg->hasAttachment() || $msg->isUnsent() || $msg->removed_by_student_at, 404);

        return StudentChatController::serveAttachment($msg);
    }
}
