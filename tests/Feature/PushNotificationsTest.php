<?php

namespace Tests\Feature;

use App\Filament\Pages\Chats;
use App\Models\ChatMessage;
use App\Models\PushSubscription;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

/** New-message notifications: the chat on every page, Web Push to phones/computers, admin alerts. */
class PushNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private const ENDPOINT = 'https://fcm.googleapis.com/fcm/send/test-device';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutDefer();
    }

    private function student(): Student
    {
        return Student::create(['email' => 'pema@example.com', 'name' => 'Pema']);
    }

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret-pass']);
    }

    public function test_the_chat_box_is_on_every_page_for_a_signed_in_user_only(): void
    {
        $this->get('/about')->assertOk()->assertDontSee('studentChat(', false);
        $this->actingAs($this->student(), 'student')->get('/about')->assertOk()
            ->assertSee('studentChat(', false)
            ->assertSee('window.siteSound', false);
    }

    public function test_guests_cannot_subscribe(): void
    {
        $this->postJson(route('push.subscribe'), ['endpoint' => self::ENDPOINT])->assertUnauthorized();
        $this->assertDatabaseCount('push_subscriptions', 0);
    }

    public function test_a_user_browser_subscribes_once(): void
    {
        $student = $this->student();
        $this->actingAs($student, 'student');
        $payload = ['endpoint' => self::ENDPOINT, 'keys' => ['p256dh' => 'abc', 'auth' => 'def']];

        $this->postJson(route('push.subscribe'), $payload)->assertOk();
        $this->postJson(route('push.subscribe'), $payload)->assertOk();

        $this->assertDatabaseCount('push_subscriptions', 1);
        $this->assertDatabaseHas('push_subscriptions', ['student_id' => $student->id, 'user_id' => null]);
        $this->postJson(route('push.subscribe'), ['endpoint' => 'http://insecure.example/x'])->assertUnprocessable();
    }

    public function test_a_message_from_rinpoche_wakes_the_users_devices_only(): void
    {
        Http::fake(['*' => Http::response('', 201)]);
        $pema = $this->student();
        $other = Student::create(['email' => 'tenzin@example.com', 'name' => 'Tenzin']);
        PushSubscription::create(['student_id' => $pema->id, 'endpoint' => self::ENDPOINT, 'endpoint_hash' => PushSubscription::hashOf(self::ENDPOINT)]);
        PushSubscription::create(['student_id' => $other->id, 'endpoint' => self::ENDPOINT . '-2', 'endpoint_hash' => PushSubscription::hashOf(self::ENDPOINT . '-2')]);

        $admin = $this->admin();
        $this->actingAs($admin);
        Livewire::test(Chats::class)->call('select', $pema->id)->set('reply', 'Tashi delek')->call('sendReply');

        Http::assertSentCount(1);
        Http::assertSent(fn (Request $r) => $r->url() === self::ENDPOINT
            && str_starts_with($r->header('Authorization')[0], 'vapid t=')
            && $r->body() === ''); // no message text goes through the push service
    }

    public function test_a_user_message_wakes_admin_devices_and_a_gone_device_is_forgotten(): void
    {
        Http::fake(['*' => Http::response('', 410)]);
        $admin = $this->admin();
        PushSubscription::create(['user_id' => $admin->id, 'endpoint' => self::ENDPOINT, 'endpoint_hash' => PushSubscription::hashOf(self::ENDPOINT)]);

        $this->actingAs($this->student(), 'student')->postJson(route('student.chat.store'), ['body' => 'A question'])->assertCreated();

        Http::assertSentCount(1);
        $this->assertDatabaseCount('push_subscriptions', 0);
    }

    public function test_inbox_shows_only_the_signed_in_persons_unread_messages(): void
    {
        $student = $this->student();
        ChatMessage::create(['student_id' => $student->id, 'from_admin' => true, 'body' => 'Practice well']);

        $this->getJson(route('push.inbox'))->assertOk()->assertExactJson(['items' => []]);
        $this->actingAs($student, 'student')->getJson(route('push.inbox'))->assertOk()
            ->assertJsonPath('items.0.body', 'Practice well')
            ->assertJsonPath('items.0.url', route('student.courses') . '#messages')
            ->assertJsonCount(1, 'items');
    }

    public function test_admin_alerts_give_the_newest_unread_user_message(): void
    {
        $student = $this->student();
        ChatMessage::create(['student_id' => $student->id, 'from_admin' => false, 'body' => 'First']);
        ChatMessage::create(['student_id' => $student->id, 'from_admin' => false, 'body' => 'Second']);

        $this->getJson(route('admin.chat.alerts'))->assertUnauthorized();
        $this->actingAs($this->admin())->getJson(route('admin.chat.alerts'))->assertOk()
            ->assertJsonPath('unread', 2)
            ->assertJsonPath('last.name', 'Pema')
            ->assertJsonPath('last.body', 'Second');
    }

    public function test_admin_alerts_still_report_a_message_the_open_chats_page_already_marked_read(): void
    {
        $student = $this->student();
        ChatMessage::create(['student_id' => $student->id, 'from_admin' => false, 'body' => 'Seen at once', 'read_at' => now()]);

        $this->actingAs($this->admin())->getJson(route('admin.chat.alerts'))->assertOk()
            ->assertJsonPath('unread', 0)
            ->assertJsonPath('last.body', 'Seen at once');
    }

    public function test_admin_can_clear_a_chat_for_both_sides_and_the_users_chat_box_starts_fresh(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $pema = $this->student();
        $tenzin = Student::create(['email' => 'tenzin@example.com', 'name' => 'Tenzin']);
        $this->actingAs($pema, 'student')->post(route('student.chat.store'), [
            'body' => 'A photo', 'file' => \Illuminate\Http\UploadedFile::fake()->image('a.jpg'),
        ], ['Accept' => 'application/json'])->assertCreated();
        $path = ChatMessage::where('student_id', $pema->id)->value('attachment_path');
        ChatMessage::create(['student_id' => $pema->id, 'from_admin' => true, 'body' => 'Reply']);
        ChatMessage::create(['student_id' => $tenzin->id, 'from_admin' => false, 'body' => 'Other chat']);
        \Illuminate\Support\Facades\Storage::disk('local')->assertExists($path);

        $before = $this->getJson(route('student.chat'))->assertOk()->json('cleared');
        $this->assertNull($before);

        $this->actingAs($this->admin());
        Livewire::test(Chats::class)->call('select', $pema->id)->call('clearChat', $pema->id)->assertOk();

        $this->assertSame(0, ChatMessage::where('student_id', $pema->id)->count());
        $this->assertSame(1, ChatMessage::where('student_id', $tenzin->id)->count()); // others untouched
        \Illuminate\Support\Facades\Storage::disk('local')->assertMissing($path);

        $this->actingAs($pema->fresh(), 'student')->getJson(route('student.chat'))->assertOk()
            ->assertJsonCount(0, 'messages')
            ->assertJsonPath('unread', 0)
            ->assertJsonPath('cleared', $pema->fresh()->chat_cleared_at->toIso8601String());
    }
}
