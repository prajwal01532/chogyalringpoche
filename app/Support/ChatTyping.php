<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * "Typing…" indicators for the user ↔ Rinpoche chat, like Messenger.
 * Each side pings while it types; a ping lasts a few seconds, so the indicator
 * disappears on its own when typing stops (or right away when the message is sent).
 */
class ChatTyping
{
    /** Seconds a single "I am typing" ping stays visible. */
    public const TTL = 6;

    private const STUDENTS_KEY = 'chat:typing:students';

    /** A user is (or stopped) typing to Rinpoche — the admins see it. */
    public static function student(int $studentId, bool $typing): void
    {
        $map = self::fresh(Cache::get(self::STUDENTS_KEY, []));

        if ($typing) {
            $map[$studentId] = time() + self::TTL;
        } else {
            unset($map[$studentId]);
        }

        Cache::put(self::STUDENTS_KEY, $map, self::TTL * 2);
    }

    /** @return int[] ids of the users typing right now */
    public static function studentsTyping(): array
    {
        return array_keys(self::fresh(Cache::get(self::STUDENTS_KEY, [])));
    }

    /** An admin is (or stopped) typing a reply to this user — the user sees it. */
    public static function admin(int $studentId, bool $typing): void
    {
        $typing
            ? Cache::put("chat:typing:admin:$studentId", true, self::TTL)
            : Cache::forget("chat:typing:admin:$studentId");
    }

    public static function adminTypingTo(int $studentId): bool
    {
        return (bool) Cache::get("chat:typing:admin:$studentId", false);
    }

    private static function fresh(mixed $map): array
    {
        $now = time();

        return array_filter(is_array($map) ? $map : [], fn ($until) => $until > $now);
    }
}
