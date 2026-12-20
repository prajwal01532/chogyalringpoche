<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\PushSubscription;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Phone/computer notifications for chat messages.
 *  - subscribe / unsubscribe: the browser registers itself for whoever is signed in (a user, an admin, or both)
 *  - inbox: what public/sw.js shows when a push arrives (asked as the signed-in person, so nothing private is
 *    ever sent through the push service itself)
 *  - adminAlerts: the light poll every admin page makes, to play a sound when a user writes
 */
class PushController extends Controller
{
    private function admin(): ?\App\Models\User
    {
        $user = auth('web')->user();

        return $user && method_exists($user, 'canAccessPanel') && $user->canAccessPanel(\Filament\Facades\Filament::getPanel('admin')) ? $user : null;
    }

    public function subscribe(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'url:https', 'max:1000'],
            'keys.p256dh' => ['nullable', 'string', 'max:255'],
            'keys.auth' => ['nullable', 'string', 'max:255'],
        ]);

        $student = auth('student')->id();
        $admin = $this->admin()?->id;
        abort_unless($student || $admin, 401);

        $hash = PushSubscription::hashOf($data['endpoint']);
        $sub = PushSubscription::firstOrNew(['endpoint_hash' => $hash]);
        $sub->fill([
            'endpoint' => $data['endpoint'],
            'p256dh' => $data['keys']['p256dh'] ?? null,
            'auth' => $data['keys']['auth'] ?? null,
        ]);
        // Only fill in who is signed in now; signing in on the other side later adds to it
        if ($student) {
            $sub->student_id = $student;
        }
        if ($admin) {
            $sub->user_id = $admin;
        }
        $sub->save();

        return response()->json(['ok' => true]);
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        $request->validate(['endpoint' => ['required', 'string', 'max:1000']]);
        PushSubscription::where('endpoint_hash', PushSubscription::hashOf($request->input('endpoint')))->delete();

        return response()->json(['ok' => true]);
    }

    /** GET /push/inbox — the notifications this browser should show now. */
    public function inbox(): JsonResponse
    {
        $items = [];
        $icon = asset('images/notification-icon.png');

        if ($studentId = auth('student')->id()) {
            $unread = ChatMessage::where('student_id', $studentId)->unreadByStudent()->latest('id');
            if ($last = $unread->first()) {
                $count = $unread->count();
                $items[] = [
                    'tag' => 'chat-user',
                    'id' => $last->id,
                    'title' => __('site.chat.notify_title') . ($count > 1 ? " ({$count})" : ''),
                    'body' => $last->isUnsent() ? __('site.chat.they_unsent') : $last->snippet(140),
                    // The React frontend (API request) opens its own /my-courses; the Blade site keeps its route
                    'url' => request()->is('api/*')
                        ? (\App\Support\Frontend::url('/my-courses') ?? '/my-courses') . '#messages'
                        : route('student.courses') . '#messages',
                    'icon' => $icon,
                ];
            }
        }

        if ($this->admin()) {
            $unread = ChatMessage::unreadByAdmin()->whereNull('unsent_at')->latest('id');
            if ($last = $unread->first()) {
                $count = $unread->count();
                $name = Student::find($last->student_id)?->display_name ?? 'User';
                $items[] = [
                    'tag' => 'chat-admin',
                    'id' => $last->id,
                    'title' => $name . ($count > 1 ? " · {$count} unread" : ''),
                    'body' => $last->snippet(140),
                    'url' => url('/admin/chats?user=' . $last->student_id),
                    'icon' => $icon,
                ];
            }
        }

        return response()->json(['items' => $items])->header('Cache-Control', 'no-store');
    }

    /** GET /admin/chat-alerts — the newest message from a user, for the sound on every admin page. */
    public function adminAlerts(): JsonResponse
    {
        abort_unless($this->admin(), 403);

        // The newest message from a user, read or not: the Chats page marks a message read the moment it
        // shows it, and the sound must still play for it
        $last = ChatMessage::where('from_admin', false)->whereNull('unsent_at')->latest('id')->first();

        return response()->json([
            'unread' => ChatMessage::unreadByAdmin()->whereNull('unsent_at')->count(),
            'last' => $last ? [
                'id' => $last->id,
                'name' => Student::find($last->student_id)?->display_name ?? 'User',
                'body' => $last->snippet(120),
                'url' => url('/admin/chats?user=' . $last->student_id),
            ] : null,
        ])->header('Cache-Control', 'no-store');
    }
}
