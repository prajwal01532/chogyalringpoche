<?php

namespace App\Filament\Pages;

use App\Models\ChatMessage;
use App\Models\Student;
use App\Support\ChatTyping;
use Carbon\CarbonInterface;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Url;

/**
 * Users' chats with Chogyal Rinpoche: the admins read them and reply as Rinpoche.
 * Users write from the chat box on their dashboard (/my-courses).
 */
class Chats extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|\UnitEnum|null $navigationGroup = 'Users';

    protected static ?string $navigationLabel = 'Chats';

    protected static ?string $title = 'Chats with users';

    protected static ?string $slug = 'chats';

    protected static ?int $navigationSort = -1;

    protected string $view = 'filament.pages.chats';

    #[Url(as: 'user')]
    public ?int $selected = null;

    public string $reply = '';

    public string $search = '';

    /** The admin's browser time zone, so times read as their own local time. */
    public string $tz = 'UTC';

    public static function getNavigationBadge(): ?string
    {
        $count = ChatMessage::unreadByAdmin()->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public function setTimezone(string $tz): void
    {
        $this->tz = in_array($tz, timezone_identifiers_list(), true) ? $tz : 'UTC';
    }

    public function select(int $studentId): void
    {
        if ($this->selected && $this->selected !== $studentId) {
            ChatTyping::admin($this->selected, false);
        }
        $this->selected = $studentId;
        $this->reply = '';
        $this->resetErrorBag();
    }

    public function sendReply(): void
    {
        $this->validate([
            'reply' => ['required', 'string', 'max:' . ChatMessage::MAX_LENGTH],
        ]);

        $student = Student::findOrFail($this->selected);
        $body = trim(str_replace("\r\n", "\n", $this->reply));
        if ($body === '') {
            return;
        }

        ChatTyping::admin($student->id, false);

        ChatMessage::create([
            'student_id' => $student->id,
            'from_admin' => true,
            'user_id' => auth()->id(),
            'body' => $body,
        ]);

        $this->reply = '';
        $this->dispatch('chat-sent');
    }

    /** The admin is typing (or stopped) in the open conversation: the user sees "typing…". */
    #[Renderless]
    public function typing(bool $typing = true): void
    {
        if ($this->selected) {
            ChatTyping::admin($this->selected, $typing);
        }
    }

    /**
     * Cheap check every ~1.5 s, without redrawing the page: who is typing, and a signature that changes
     * when there is a new message anywhere or the open conversation's replies were seen — then the page refreshes.
     */
    #[Renderless]
    public function pulse(): array
    {
        return [
            'typing' => ChatTyping::studentsTyping(),
            'sig' => $this->signature(),
        ];
    }

    public function signature(): string
    {
        $unseen = $this->selected
            ? ChatMessage::where('student_id', $this->selected)->where('from_admin', true)->whereNull('read_at')->count()
            : 0;

        return ChatMessage::max('id') . ':' . $unseen;
    }

    /** Conversations, newest activity first, with each one's last message and unread count. */
    public function getConversations(): Collection
    {
        $latest = ChatMessage::query()
            ->select('student_id', DB::raw('MAX(id) as last_id'))
            ->groupBy('student_id');

        $unread = ChatMessage::query()
            ->select('student_id', DB::raw('COUNT(*) as unread'))
            ->where('from_admin', false)->whereNull('read_at')
            ->groupBy('student_id');

        return Student::query()
            ->joinSub($latest, 'latest', 'latest.student_id', '=', 'students.id')
            ->leftJoinSub($unread, 'unread', 'unread.student_id', '=', 'students.id')
            ->join('chat_messages as last', 'last.id', '=', 'latest.last_id')
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(fn ($w) => $w->where('students.name', 'like', $term)->orWhere('students.email', 'like', $term));
            })
            ->orderByDesc('latest.last_id')
            ->limit(100)
            ->get([
                'students.*',
                'last.body as last_body',
                'last.from_admin as last_from_admin',
                'last.created_at as last_at',
                DB::raw('COALESCE(unread.unread, 0) as unread_count'),
            ]);
    }

    public function getThread(): Collection
    {
        if (!$this->selected) {
            return collect();
        }

        // Opening a conversation marks the user's messages as read
        ChatMessage::where('student_id', $this->selected)->unreadByAdmin()->update(['read_at' => now()]);

        return ChatMessage::where('student_id', $this->selected)
            ->with('sender:id,name')
            ->orderByDesc('id')->limit(300)->get()->reverse()->values();
    }

    public function localTime(CarbonInterface|string|null $time): ?\Illuminate\Support\Carbon
    {
        return $time ? \Illuminate\Support\Carbon::parse($time)->timezone($this->tz) : null;
    }

    /** Today / Yesterday / weekday (this week) / full date — like Messenger. */
    public function dayLabel(\Illuminate\Support\Carbon $at): string
    {
        $today = now($this->tz)->startOfDay();
        $days = (int) $at->copy()->startOfDay()->diffInDays($today);

        return match (true) {
            $days === 0 => 'Today',
            $days === 1 => 'Yesterday',
            $days < 7 => $at->format('l'),
            $at->year === $today->year => $at->format('D, M j'),
            default => $at->format('D, M j, Y'),
        };
    }

    public function shortWhen(\Illuminate\Support\Carbon $at): string
    {
        $today = now($this->tz)->startOfDay();
        $days = (int) $at->copy()->startOfDay()->diffInDays($today);

        return match (true) {
            $days === 0 => $at->format('g:i A'),
            $days < 7 => $at->format('D'),
            default => $at->format('M j'),
        };
    }

    protected function getViewData(): array
    {
        $thread = $this->getThread(); // first: it marks the open conversation read

        return [
            'conversations' => $this->getConversations(),
            'thread' => $thread,
            'current' => $this->selected ? Student::find($this->selected) : null,
            'avatar' => ChatMessage::rinpocheAvatarUrl(),
            'sig' => $this->signature(),
            'typingNow' => ChatTyping::studentsTyping(),
        ];
    }
}
