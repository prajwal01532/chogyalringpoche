<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Student;
use App\Support\ChatTyping;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** The signed-in user's chat with Chogyal Rinpoche (the chat box on /my-courses). */
class StudentChatController extends Controller
{
    private function student(): Student
    {
        return Auth::guard('student')->user();
    }

    /**
     * GET /my-courses/chat?after={id}
     * The whole conversation (last 200 messages), or only the messages newer than "after" when polling.
     */
    public function index(Request $request): JsonResponse
    {
        $student = $this->student();
        $after = max(0, (int) $request->query('after', 0));

        $messages = $after > 0
            ? $student->chatMessages()->where('id', '>', $after)->limit(200)->get()
            : $student->chatMessages()->reorder('id', 'desc')->limit(200)->get()->reverse()->values();

        return response()->json([
            'messages' => $messages->map->toChatArray()->values(),
            'unread' => $student->chatMessages()->unreadByStudent()->count(),
            'typing' => ChatTyping::adminTypingTo($student->id),
        ]);
    }

    /** POST /my-courses/chat/typing — the user is typing (or stopped): the admins see "Typing…". */
    public function typing(Request $request): JsonResponse
    {
        ChatTyping::student($this->student()->id, $request->boolean('typing', true));

        return response()->json(['ok' => true]);
    }

    /** POST /my-courses/chat — the user sends a message. */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:' . ChatMessage::MAX_LENGTH],
        ]);

        $body = trim(str_replace("\r\n", "\n", $data['body']));
        if ($body === '') {
            return response()->json(['message' => __('validation.required', ['attribute' => 'message'])], 422);
        }

        ChatTyping::student($this->student()->id, false);

        $message = $this->student()->chatMessages()->create([
            'from_admin' => false,
            'body' => $body,
        ]);

        return response()->json(['message' => $message->toChatArray()], 201);
    }

    /** POST /my-courses/chat/read — the chat box is open: Rinpoche's messages are now read. */
    public function markRead(): JsonResponse
    {
        $student = $this->student();
        $unread = $student->chatMessages()->unreadByStudent();

        // Keep the admin's "read" count of broadcast messages in step
        $broadcastIds = (clone $unread)->whereNotNull('student_message_id')->pluck('student_message_id');
        if ($broadcastIds->isNotEmpty()) {
            $student->messages()->newPivotStatement()
                ->where('student_id', $student->id)
                ->whereIn('student_message_id', $broadcastIds)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $unread->update(['read_at' => now()]);

        return response()->json(['unread' => 0]);
    }
}
