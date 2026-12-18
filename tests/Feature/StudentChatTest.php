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
            ->assertJsonPath('messages.0.body', "Hello, Pema\n\nNew course\n\nShamatha opens soon.")
            ->assertJsonPath('messages.0.parts.subject', 'New course')
            ->assertJsonPath('unread', 1);

        $this->postJson(route('student.chat.read'))->assertOk();
        $this->assertNotNull($student->messages()->first()->pivot->read_at);
    }

    public function test_user_can_reply_react_and_unsend_but_only_in_their_own_chat(): void
    {
        $student = $this->student();
        $other = $this->student('dawa@example.com');
        $question = ChatMessage::create(['student_id' => $student->id, 'from_admin' => true, 'body' => 'How is your practice?']);
        $foreign = ChatMessage::create(['student_id' => $other->id, 'from_admin' => true, 'body' => 'Private']);

        $this->actingAs($student, 'student');
        $reply = $this->postJson(route('student.chat.store'), ['body' => 'Going well', 'reply_to' => $question->id])
            ->assertCreated()->assertJsonPath('message.reply.id', $question->id)->json('message');
        $this->postJson(route('student.chat.store'), ['body' => 'x', 'reply_to' => $foreign->id])
            ->assertCreated()->assertJsonPath('message.reply', null);

        $this->postJson(route('student.chat.react', $question->id), ['emoji' => '🙏'])->assertOk()->assertJsonPath('message.reactions.mine', '🙏');
        $this->postJson(route('student.chat.react', $question->id), ['emoji' => '🙏'])->assertOk()->assertJsonPath('message.reactions', null);
        $this->postJson(route('student.chat.react', $question->id), ['emoji' => 'nope'])->assertUnprocessable();
        $this->postJson(route('student.chat.react', $foreign->id), ['emoji' => '🙏'])->assertNotFound();

        $this->postJson(route('student.chat.unsend', $question->id))->assertForbidden();
        $this->postJson(route('student.chat.unsend', $reply['id']))->assertOk()
            ->assertJsonPath('message.unsent', true)->assertJsonPath('message.body', '');
        $this->getJson(route('student.chat'))->assertJsonPath('messages.1.unsent', true)->assertDontSee('Going well');
    }

    public function test_remove_for_you_hides_only_on_that_side_and_admins_still_see_what_users_removed(): void
    {
        $student = $this->student();
        $fromUser = $student->chatMessages()->create(['body' => 'Please delete this later']);
        $unsent = $student->chatMessages()->create(['body' => 'Oops wrong chat', 'unsent_at' => now()]);
        $fromAdmin = ChatMessage::create(['student_id' => $student->id, 'from_admin' => true, 'body' => 'Welcome!']);

        $this->actingAs($student, 'student');
        $this->postJson(route('student.chat.remove', $fromUser->id))->assertOk();
        $this->getJson(route('student.chat'))->assertJsonCount(2, 'messages')->assertDontSee('Please delete this later');

        // The admins still see both the removed and the unsent message, labelled
        $this->actingAs($this->admin());
        $lw = Livewire::test(Chats::class)->call('select', $student->id)
            ->assertSee('Please delete this later')->assertSee('removed this from their chat')
            ->assertSee('Oops wrong chat')->assertSee('unsent this');

        // Admin: react, reply, remove for you (user keeps it), unsend own message (user sees it as unsent)
        $lw->call('react', $fromAdmin->id, '❤️')
            ->call('startReply', $fromUser->id)->set('reply', 'Of course')->call('sendReply')->assertHasNoErrors()
            ->call('unsend', $fromUser->id)   // not the admin's own message: ignored
            ->call('unsend', $fromAdmin->id)
            ->call('removeForMe', $unsent->id)
            ->assertDontSee('Oops wrong chat');
        $this->assertNull($fromUser->fresh()->unsent_at);
        $this->assertSame($fromUser->id, ChatMessage::where('body', 'Of course')->value('reply_to_id'));

        $this->actingAs($student, 'student');
        $this->getJson(route('student.chat'))
            ->assertJsonPath('messages.0.unsent', true)          // the unsent one the admin removed for themselves
            ->assertJsonPath('messages.1.id', $fromAdmin->id)
            ->assertJsonPath('messages.1.unsent', true)
            ->assertJsonPath('messages.1.body', '')
            ->assertDontSee('Welcome!');
    }

    public function test_users_and_admins_can_send_photos_and_documents_that_only_the_chat_can_open(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Storage::fake('public');
        $student = $this->student();
        $other = $this->student('dawa@example.com');

        $this->actingAs($student, 'student');
        $photo = $this->post(route('student.chat.store'), ['body' => 'My shrine', 'file' => \Illuminate\Http\UploadedFile::fake()->image('shrine.jpg', 600, 400)], ['Accept' => 'application/json'])
            ->assertCreated()->assertJsonPath('message.file.kind', 'image')->assertJsonPath('message.body', 'My shrine')->json('message');
        $pdf = $this->post(route('student.chat.store'), ['file' => \Illuminate\Http\UploadedFile::fake()->create('notes.pdf', 120, 'application/pdf')], ['Accept' => 'application/json'])
            ->assertCreated()->assertJsonPath('message.file.name', 'notes.pdf')->json('message');
        $this->post(route('student.chat.store'), ['file' => \Illuminate\Http\UploadedFile::fake()->create('x.html', 1, 'text/html')], ['Accept' => 'application/json'])->assertUnprocessable();
        $this->post(route('student.chat.store'), ['file' => \Illuminate\Http\UploadedFile::fake()->create('big.pdf', 26000, 'application/pdf')], ['Accept' => 'application/json'])->assertUnprocessable();
        $this->post(route('student.chat.store'), [], ['Accept' => 'application/json'])->assertUnprocessable();

        $this->get($photo['file']['url'])->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get($pdf['file']['url'])->assertOk();

        // Another user cannot open it
        $this->actingAs($other, 'student')->get(route('student.chat.file', $photo['id']))->assertNotFound();

        // After unsending, the user can no longer open it, but the admins still can
        $this->actingAs($student, 'student')->postJson(route('student.chat.unsend', $photo['id']))->assertOk()->assertJsonPath('message.file', null);
        $this->get(route('student.chat.file', $photo['id']))->assertNotFound();
        $this->actingAs($this->admin())->get(route('admin.chat.file', $photo['id']))->assertOk();

        // The admin sends a photo and a document with a reply
        Livewire::test(Chats::class)->call('select', $student->id)
            ->assertSee(route('admin.chat.file', $pdf['id']))
            ->set('uploads', [\Illuminate\Http\UploadedFile::fake()->image('teaching.png'), \Illuminate\Http\UploadedFile::fake()->create('text.docx', 50, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')])
            ->set('reply', 'Read this: https://chogyalrinpoche.com/courses')
            ->call('sendReply')->assertHasNoErrors()->assertSet('uploads', []);
        $sent = ChatMessage::where('from_admin', true)->orderBy('id')->get();
        $this->assertCount(2, $sent);
        $this->assertSame(['image', 'file'], $sent->pluck('attachment_kind')->all());
        $this->assertSame('Read this: https://chogyalrinpoche.com/courses', $sent[0]->body);

        $this->actingAs($student, 'student')->getJson(route('student.chat'))
            ->assertJsonPath('messages.2.file.kind', 'image')
            ->assertJsonPath('messages.3.file.name', 'text.docx');
        $this->get(route('student.chat.file', $sent[1]->id))->assertOk()->assertDownload('text.docx');
    }

    public function test_links_in_messages_are_clickable_and_nothing_else_becomes_html(): void
    {
        $html = (string) ChatMessage::linkify('Watch https://youtu.be/abc?x=1&y=2, or www.example.com. <script>alert(1)</script> javascript:alert(1)');

        $this->assertStringContainsString('<a href="https://youtu.be/abc?x=1&amp;y=2" target="_blank" rel="noopener noreferrer nofollow" class="chat-link">', $html);
        $this->assertStringContainsString('<a href="https://www.example.com"', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('href="javascript', $html);
    }

    public function test_voice_messages_and_audio_files_play_in_the_chat(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Storage::fake('public');
        $student = $this->student();

        $this->actingAs($student, 'student');
        // A recorded voice message (Chrome records WebM, which is often detected as video/webm)
        $voice = $this->post(route('student.chat.store'), [
            'file' => \Illuminate\Http\UploadedFile::fake()->create('voice-message.webm', 30, 'video/webm'),
            'voice' => '1', 'duration' => '7',
        ], ['Accept' => 'application/json'])->assertCreated()
            ->assertJsonPath('message.file.kind', 'voice')->assertJsonPath('message.file.duration', 7)->json('message');
        $this->assertSame('audio/webm', ChatMessage::find($voice['id'])->attachment_mime);
        $this->get($voice['file']['url'])->assertOk()->assertHeader('Content-Type', 'audio/webm');

        // An mp3 file plays too (and is not a download)
        $song = $this->post(route('student.chat.store'), ['file' => \Illuminate\Http\UploadedFile::fake()->create('chant.mp3', 40, 'audio/mpeg')], ['Accept' => 'application/json'])
            ->assertCreated()->assertJsonPath('message.file.kind', 'audio')->json('message');
        $this->assertStringStartsWith('inline', $this->get($song['file']['url'])->headers->get('Content-Disposition'));

        // The admin records one back
        $this->actingAs($this->admin());
        Livewire::test(Chats::class)->call('select', $student->id)
            ->assertSee('🎵 chant.mp3', false)->assertSee('chatVoicePlayer', false)
            ->set('voiceNote', \Illuminate\Http\UploadedFile::fake()->create('voice-message.m4a', 20, 'audio/mp4'))
            ->call('sendVoice', 4)->assertHasNoErrors();
        $reply = ChatMessage::where('from_admin', true)->latest('id')->first();
        $this->assertSame(['voice', 4, ''], [$reply->attachment_kind, $reply->attachment_duration, $reply->body]);
    }
}
