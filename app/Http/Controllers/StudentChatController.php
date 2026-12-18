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

    /** One of the signed-in user's own chat messages (404 for anyone else's). */
    private function message(int $id): ChatMessage
    {
        return $this->student()->chatMessages()->whereKey($id)->firstOrFail();
    }

    /**
     * GET /my-courses/chat?after={id}&since={cursor}
     * The whole conversation (last 200 messages), or when polling: the messages newer than "after", plus
     * "changed": older messages that were reacted to, unsent, removed or read since the last poll's cursor.
     */
    public function index(Request $request): JsonResponse
    {
        $student = $this->student();
        $after = max(0, (int) $request->query('after', 0));
        $cursor = now()->toDateTimeString();

        $messages = $after > 0
            ? $student->visibleChatMessages()->with('replyTo')->where('id', '>', $after)->limit(200)->get()
            : $student->visibleChatMessages()->with('replyTo')->reorder('id', 'desc')->limit(200)->get()->reverse()->values();

        $changed = [];
        $since = $request->query('since');
        if ($after > 0 && is_string($since) && strtotime($since)) {
            // 2 s overlap so nothing saved in the same second as the last poll is missed
            $from = \Illuminate\Support\Carbon::parse($since)->subSeconds(2)->toDateTimeString();
            $changed = $student->chatMessages()->with('replyTo')
                ->where('id', '<=', $after)->where('updated_at', '>=', $from)
                ->limit(200)->get()
                ->map(fn (ChatMessage $m) => $m->removed_by_student_at ? ['id' => $m->id, 'removed' => true] : $m->toChatArray())
                ->values();
        }

        return response()->json([
            'messages' => $messages->map->toChatArray()->values(),
            'changed' => $changed,
            'cursor' => $cursor,
            'unread' => $student->chatMessages()->unreadByStudent()->count(),
            'typing' => ChatTyping::adminTypingTo($student->id),
            // Changes when an admin clears the chat: the chat box then starts fresh
            'cleared' => $student->chat_cleared_at?->toIso8601String(),
        ]);
    }

    /** POST /my-courses/chat/{message}/react — set, change or (same emoji / empty) clear the user's reaction. */
    public function react(Request $request, int $message): JsonResponse
    {
        $data = $request->validate(['emoji' => ['nullable', 'string', 'in:' . implode(',', ChatMessage::REACTIONS)]]);
        $msg = $this->message($message);
        abort_if($msg->isUnsent() || $msg->removed_by_student_at, 422);

        $emoji = $data['emoji'] ?? null;
        $msg->update(['student_reaction' => $emoji && $emoji !== $msg->student_reaction ? $emoji : null]);

        return response()->json(['message' => $msg->load('replyTo')->toChatArray()]);
    }

    /** POST /my-courses/chat/{message}/remove — "Remove for you": gone from the user's chat; the admins still see it. */
    public function remove(int $message): JsonResponse
    {
        $msg = $this->message($message);
        $msg->update(['removed_by_student_at' => $msg->removed_by_student_at ?? now()]);

        return response()->json(['ok' => true]);
    }

    /**
     * POST /my-courses/chat/{message}/unsend — "Unsend for everyone", only for the user's own messages.
     * The user sees "You unsent a message"; the admins still see the text, labelled as unsent by the user.
     */
    public function unsend(int $message): JsonResponse
    {
        $msg = $this->message($message);
        abort_if($msg->from_admin, 403);
        $msg->update(['unsent_at' => $msg->unsent_at ?? now()]);

        return response()->json(['message' => $msg->load('replyTo')->toChatArray()]);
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
            'body' => ['nullable', 'required_without:file', 'string', 'max:' . ChatMessage::MAX_LENGTH],
            'file' => ['nullable', ...ChatMessage::attachmentRules()],
            'voice' => ['nullable', 'boolean'],
            'duration' => ['nullable', 'integer', 'min:0', 'max:3600'],
            'reply_to' => ['nullable', 'integer'],
        ], [
            'file.max' => __('site.chat.file_too_big'),
            'file.mimes' => __('site.chat.file_type'),
        ]);

        $body = trim(str_replace("\r\n", "\n", (string) ($data['body'] ?? '')));
        if ($body === '' && !$request->hasFile('file')) {
            return response()->json(['message' => __('validation.required', ['attribute' => 'message'])], 422);
        }

        ChatTyping::student($this->student()->id, false);

        // A reply can only quote a message of this same chat that the user can still see
        $replyTo = !empty($data['reply_to'])
            ? $this->student()->visibleChatMessages()->whereKey($data['reply_to'])->whereNull('unsent_at')->value('id')
            : null;

        $message = $this->student()->chatMessages()->create([
            'from_admin' => false,
            'body' => $body,
            'reply_to_id' => $replyTo,
            ...($request->hasFile('file')
                ? ChatMessage::storeAttachment($request->file('file'), $this->student()->id, $request->boolean('voice'), isset($data['duration']) ? (int) $data['duration'] : null)
                : []),
        ]);

        return response()->json(['message' => $message->load('replyTo')->toChatArray()], 201);
    }

    /** GET /my-courses/chat/{message}/file — a file in the user's own chat (not one that was unsent or they removed). */
    public function file(int $message): \Symfony\Component\HttpFoundation\Response
    {
        $msg = $this->message($message);
        abort_if(!$msg->hasAttachment() || $msg->isUnsent() || $msg->removed_by_student_at, 404);

        return self::serveAttachment($msg);
    }

    /** Sends a chat file: photos, videos and PDFs open in the browser, other files download. Shared with the admin route. */
    public static function serveAttachment(ChatMessage $msg): \Symfony\Component\HttpFoundation\Response
    {
        $disk = \Illuminate\Support\Facades\Storage::disk('local');
        abort_unless($disk->exists($msg->attachment_path), 404);

        $headers = [
            'Content-Type' => $msg->attachmentIsInline() ? $msg->attachment_mime : 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=86400',
            'Content-Security-Policy' => "default-src 'none'; img-src 'self'; media-src 'self'; style-src 'unsafe-inline'",
        ];

        return response()->file($disk->path($msg->attachment_path), $headers)
            ->setContentDisposition($msg->attachmentIsInline() ? 'inline' : 'attachment', $msg->attachment_name, \Illuminate\Support\Str::ascii($msg->attachment_name) ?: 'file');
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
