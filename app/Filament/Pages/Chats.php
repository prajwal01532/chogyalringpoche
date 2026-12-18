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
use Livewire\WithFileUploads;

/**
 * Users' chats with Chogyal Rinpoche: the admins read them and reply as Rinpoche.
 * Users write from the chat box on their dashboard (/my-courses).
 */
class Chats extends Page
{
    use WithFileUploads;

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

    /** Photos, videos or documents picked to send with the next reply. */
    public array $uploads = [];

    /** A voice message the admin just recorded (uploaded by the recorder, then sent by sendVoice). */
    public $voiceNote = null;

    /** The message the admin is replying to (shown above the reply box). */
    public ?int $replyToId = null;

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

    public function mount(): void
    {
        $this->tz = \App\Support\BrowserTimezone::get();
    }

    /** The browser's zone (old spellings like "Asia/Katmandu" are fine). */
    public function setTimezone(string $tz): void
    {
        $this->tz = \App\Support\BrowserTimezone::valid($tz) ? $tz : \App\Support\BrowserTimezone::get();
    }

    public function select(int $studentId): void
    {
        if ($this->selected && $this->selected !== $studentId) {
            ChatTyping::admin($this->selected, false);
        }
        $this->selected = $studentId;
        $this->reply = '';
        $this->replyToId = null;
        $this->uploads = [];
        $this->voiceNote = null;
        $this->resetErrorBag();
        $this->dispatch('chat-switch'); // stops a voice recording that was going on
    }

    public function sendReply(): void
    {
        $this->validate([
            'reply' => ['nullable', 'required_without:uploads', 'string', 'max:' . ChatMessage::MAX_LENGTH],
            'uploads' => ['array', 'max:10'],
            'uploads.*' => ChatMessage::attachmentRules(),
        ], [
            'uploads.*.max' => 'A file is too big (max 25 MB). For a longer video, share a link instead.',
            'uploads.*.mimes' => 'This kind of file can’t be sent. Photos, videos, PDF, Word, Excel, PowerPoint, text, ZIP and audio are fine.',
        ]);

        $student = Student::findOrFail($this->selected);
        $body = trim(str_replace("\r\n", "\n", (string) $this->reply));
        if ($body === '' && !$this->uploads) {
            return;
        }

        ChatTyping::admin($student->id, false);

        // Only a message of this same conversation can be quoted
        $replyTo = $this->replyToId
            ? ChatMessage::where('student_id', $student->id)->visibleToAdmin()->whereNull('unsent_at')->whereKey($this->replyToId)->value('id')
            : null;

        // Each file is its own message; the text goes with the first one
        $files = array_values($this->uploads) ?: [null];
        foreach ($files as $i => $file) {
            ChatMessage::create([
                'student_id' => $student->id,
                'from_admin' => true,
                'user_id' => auth()->id(),
                'body' => $i === 0 ? $body : '',
                'reply_to_id' => $i === 0 ? $replyTo : null,
                ...($file ? ChatMessage::storeAttachment($file, $student->id) : []),
            ]);
        }

        $this->reply = '';
        $this->replyToId = null;
        $this->uploads = [];
        $this->dispatch('chat-sent');
    }

    /** Right-click → "Clear chat": deletes the whole conversation for the admin and for the user. */
    public function clearChat(int $studentId): void
    {
        $student = Student::findOrFail($studentId);
        $student->clearChat();

        if ($this->selected === $student->id) {
            $this->replyToId = null;
            $this->uploads = [];
            $this->reply = '';
        }

        \Filament\Notifications\Notification::make()
            ->title('Chat with ' . $student->display_name . ' cleared')
            ->body('It is empty now for you and for ' . $student->display_name . '.')
            ->success()
            ->send();
    }

    /** A message of the open conversation (never another user's). */
    private function threadMessage(int $id): ChatMessage
    {
        return ChatMessage::where('student_id', $this->selected)->whereKey($id)->firstOrFail();
    }

    public function startReply(int $id): void
    {
        $msg = $this->threadMessage($id);
        $this->replyToId = $msg->isUnsent() ? null : $msg->id;
        $this->dispatch('chat-reply');
    }

    /** Sends the recorded voice message ($voiceNote) to the open conversation. */
    public function sendVoice(int $duration = 0): void
    {
        $this->validate(['voiceNote' => ['required', ...ChatMessage::attachmentRules()]]);
        $student = Student::findOrFail($this->selected);

        ChatMessage::create([
            'student_id' => $student->id,
            'from_admin' => true,
            'user_id' => auth()->id(),
            'body' => '',
            ...ChatMessage::storeAttachment($this->voiceNote, $student->id, voice: true, duration: $duration),
        ]);

        ChatTyping::admin($student->id, false);
        $this->voiceNote = null;
        $this->dispatch('chat-sent');
    }

    public function removeUpload(int $index): void
    {
        unset($this->uploads[$index]);
        $this->uploads = array_values($this->uploads);
    }

    public function cancelReply(): void
    {
        $this->replyToId = null;
    }

    /** Rinpoche's reaction: set, change, or the same emoji again clears it. */
    public function react(int $id, string $emoji): void
    {
        if (!in_array($emoji, ChatMessage::REACTIONS, true)) {
            return;
        }
        $msg = $this->threadMessage($id);
        if ($msg->isUnsent()) {
            return;
        }
        $msg->update(['admin_reaction' => $msg->admin_reaction === $emoji ? null : $emoji]);
    }

    /** "Remove for you": hidden from the admins only; the user still sees it. */
    public function removeForMe(int $id): void
    {
        $msg = $this->threadMessage($id);
        $msg->update(['removed_by_admin_at' => $msg->removed_by_admin_at ?? now()]);
        if ($this->replyToId === $id) {
            $this->replyToId = null;
        }
    }

    /** "Unsend for everyone" (Rinpoche's own messages only): the user sees "Message unsent". */
    public function unsend(int $id): void
    {
        $msg = $this->threadMessage($id);
        if (!$msg->from_admin) {
            return;
        }
        $msg->update(['unsent_at' => $msg->unsent_at ?? now()]);
        if ($this->replyToId === $id) {
            $this->replyToId = null;
        }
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
        // changes in the open conversation: reactions, unsends and removals by the user
        $changed = $this->selected ? ChatMessage::where('student_id', $this->selected)->max('updated_at') : '';

        return ChatMessage::max('id') . ':' . $unseen . ':' . $changed;
    }

    /** Conversations, newest activity first, with each one's last message and unread count. */
    public function getConversations(): Collection
    {
        $latest = ChatMessage::query()->visibleToAdmin()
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
                'last.unsent_at as last_unsent_at',
                'last.attachment_kind as last_attachment_kind',
                'last.attachment_name as last_attachment_name',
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

        return ChatMessage::where('student_id', $this->selected)->visibleToAdmin()
            ->with(['sender:id,name', 'replyTo'])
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
            'replyingTo' => $this->replyToId ? ChatMessage::find($this->replyToId) : null,
            'reactions' => ChatMessage::REACTIONS,
        ];
    }
}
