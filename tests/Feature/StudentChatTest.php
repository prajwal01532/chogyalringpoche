<?php

namespace Tests\Feature;

use App\Filament\Pages\Chats;
use App\Models\ChatMessage;
use App\Models\Student;
use App\Models\StudentMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** A user's chat with Chogyal Rinpoche: the dashboard chat box and the admin "Chats" page. */
class StudentChatTest extends TestCase
{
    use RefreshDatabase;

    private function student(string $email = 'pema@example.com'): Student
    {
        return Student::create(['email' => $email, 'name' => 'Pema']);
    }

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret-pass']);
    }

    public function test_guests_cannot_use_the_chat(): void
    {
        $this->getJson(route('student.chat'))->assertUnauthorized();
        $this->postJson(route('student.chat.store'), ['body' => 'Hi'])->assertUnauthorized();
        $this->assertDatabaseCount('chat_messages', 0);
    }

    public function test_dashboard_shows_the_chat_box_with_rinpoche(): void
    {
        $this->actingAs($this->student(), 'student')->get('/my-courses')->assertOk()
            ->assertSee('Chogyal Rinpoche')
            ->assertSee('images/chogyal-rinpoche-avatar.jpg')
            ->assertSee('studentChat(', false);
    }

    public function test_a_user_message_is_stored_and_returned(): void
    {
        $student = $this->student();
        $this->actingAs($student, 'student');

        $this->postJson(route('student.chat.store'), ['body' => "  Namaste Rinpoche,\r\nhow should I start?  "])
            ->assertCreated()
            ->assertJsonPath('message.mine', true)
            ->assertJsonPath('message.body', "Namaste Rinpoche,\nhow should I start?");

        $this->assertDatabaseHas('chat_messages', [
            'student_id' => $student->id,
            'from_admin' => false,
            'body' => "Namaste Rinpoche,\nhow should I start?",
            'read_at' => null,
        ]);

        $json = $this->getJson(route('student.chat'))->assertOk()->json();
        $this->assertCount(1, $json['messages']);
        $this->assertNotEmpty($json['messages'][0]['at']);

        // Polling with "after" returns only newer messages
        $this->getJson(route('student.chat', ['after' => $json['messages'][0]['id']]))->assertJsonCount(0, 'messages');
    }

    public function test_empty_or_too_long_messages_are_refused(): void
    {
        $this->actingAs($this->student(), 'student');

        $this->postJson(route('student.chat.store'), ['body' => '   '])->assertUnprocessable();
        $this->postJson(route('student.chat.store'), ['body' => str_repeat('a', ChatMessage::MAX_LENGTH + 1)])->assertUnprocessable();
        $this->assertDatabaseCount('chat_messages', 0);
    }

    public function test_users_only_see_their_own_chat(): void
    {
        $pema = $this->student();
        $other = $this->student('other@example.com');
        $other->chatMessages()->create(['body' => 'Private question']);

        $this->actingAs($pema, 'student')->getJson(route('student.chat'))
            ->assertJsonCount(0, 'messages')
            ->assertDontSee('Private question');
    }

    public function test_admin_reads_and_replies_as_rinpoche_and_the_user_sees_it(): void
    {
        $student = $this->student();
        $question = $student->chatMessages()->create(['body' => 'How long should I sit?']);

        $this->actingAs($admin = $this->admin());
        $this->assertSame('1', Chats::getNavigationBadge());
        $this->get(Chats::getUrl())->assertOk()->assertSee('Pema')->assertSee('How long should I sit?');

        Livewire::test(Chats::class)
            ->call('select', $student->id)
            ->assertSee('How long should I sit?')
            ->set('reply', 'Start with ten minutes each morning.')
            ->call('sendReply')
            ->assertHasNoErrors()
            ->assertSet('reply', '');

        // Opening the conversation marked the question read
        $this->assertNotNull($question->fresh()->read_at);
        $this->assertNull(Chats::getNavigationBadge());
        $this->assertDatabaseHas('chat_messages', [
            'student_id' => $student->id,
            'from_admin' => true,
            'user_id' => $admin->id,
            'body' => 'Start with ten minutes each morning.',
        ]);

        // The user sees the reply as an incoming message, unread until the chat box is opened
        $this->actingAs($student, 'student');
        $this->getJson(route('student.chat'))
            ->assertJsonPath('messages.1.mine', false)
            ->assertJsonPath('messages.1.body', 'Start with ten minutes each morning.')
            ->assertJsonPath('unread', 1);

        $this->postJson(route('student.chat.read'))->assertOk();
        $this->getJson(route('student.chat'))->assertJsonPath('unread', 0);
    }

    public function test_admin_cannot_send_an_empty_reply(): void
    {
        $student = $this->student();
        $this->actingAs($this->admin());

        Livewire::test(Chats::class)->call('select', $student->id)->set('reply', '')->call('sendReply')->assertHasErrors('reply');
        $this->assertDatabaseCount('chat_messages', 0);
    }

    public function test_broadcast_messages_land_in_the_chat_and_reading_them_updates_the_broadcast(): void
    {
        $student = $this->student();
        StudentMessage::send([$student], 'New course', 'Shamatha opens soon.', email: false);

        $this->actingAs($student, 'student');
        $this->getJson(route('student.chat'))
            ->assertJsonPath('messages.0.body', "New course\n\nShamatha opens soon.")
            ->assertJsonPath('unread', 1);

        $this->postJson(route('student.chat.read'))->assertOk();
        $this->assertNotNull($student->messages()->first()->pivot->read_at);
    }
}
