<?php

namespace Tests\Feature;

use App\Filament\Pages\Chats;
use App\Filament\Resources\StudentMessages\Pages\ManageStudentMessages;
use App\Models\ChatMessage;
use App\Models\Student;
use App\Models\StudentMessage;
use App\Models\User;
use App\Support\ChatTyping;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Admin → "Messages to users" (send to all or chosen users) and the chat "typing…" indicators. */
class AdminUserMessagesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret-pass']);
    }

    private function students(): array
    {
        return [
            Student::create(['email' => 'pema@example.com', 'name' => 'Pema']),
            Student::create(['email' => 'tenzin@example.com', 'name' => 'Tenzin']),
            Student::create(['email' => 'dawa@example.com', 'name' => 'Dawa']),
        ];
    }

    public function test_new_message_form_lists_users_to_choose(): void
    {
        $this->students();
        $this->actingAs($this->admin());

        Livewire::test(ManageStudentMessages::class)
            ->assertSee('New message')
            ->mountAction('newMessage')
            ->assertFormFieldExists('audience', function ($field) {
                return $field->getOptions()['all'] === 'All users (3)';
            })
            ->assertFormFieldHidden('students')
            ->fillForm(['audience' => 'selected'])
            ->assertFormFieldVisible('students')
            ->assertFormFieldExists('students', function ($field) {
                return count($field->getOptions()) === 3 && in_array('tenzin@example.com', $field->getDescriptions(), true);
            });
    }

    public function test_admin_sends_one_message_to_all_users(): void
    {
        $this->students();
        $this->actingAs($this->admin());

        Livewire::test(ManageStudentMessages::class)
            ->callAction('newMessage', ['audience' => 'all', 'subject' => 'Losar', 'body' => 'Happy new year', 'email' => false])
            ->assertHasNoActionErrors();

        $message = StudentMessage::sole();
        $this->assertSame(3, $message->recipients()->count());
        $this->assertSame(3, ChatMessage::where('student_message_id', $message->id)->count());
    }

    public function test_admin_sends_only_to_the_ticked_users(): void
    {
        [$pema, $tenzin, $dawa] = $this->students();
        $this->actingAs($this->admin());

        Livewire::test(ManageStudentMessages::class)
            ->callAction('newMessage', ['audience' => 'selected', 'students' => [$pema->id, $dawa->id], 'subject' => 'Retreat', 'body' => 'See you', 'email' => false])
            ->assertHasNoActionErrors();

        $ids = StudentMessage::sole()->recipients()->pluck('students.id')->sort()->values()->all();
        $this->assertSame([$pema->id, $dawa->id], $ids);
        $this->assertSame(0, $tenzin->chatMessages()->count());
    }

    public function test_choosing_users_but_ticking_none_sends_nothing(): void
    {
        $this->students();
        $this->actingAs($this->admin());

        Livewire::test(ManageStudentMessages::class)
            ->callAction('newMessage', ['audience' => 'selected', 'students' => [], 'subject' => 'x', 'body' => 'y', 'email' => false])
            ->assertHasActionErrors(['students' => 'required']);

        $this->assertSame(0, StudentMessage::count());
    }

    public function test_typing_shows_on_both_sides_and_clears_on_send(): void
    {
        [$pema] = $this->students();

        // The user types → the admin sees it
        $this->actingAs($pema, 'student')->postJson(route('student.chat.typing'), ['typing' => true])->assertOk();
        $this->assertSame([$pema->id], ChatTyping::studentsTyping());

        // Sending clears it
        $this->actingAs($pema, 'student')->postJson(route('student.chat.store'), ['body' => 'Hello'])->assertCreated();
        $this->assertSame([], ChatTyping::studentsTyping());

        // The admin types → the user sees it
        $this->actingAs($this->admin());
        Livewire::test(Chats::class)->set('selected', $pema->id)->call('typing', true);
        $this->actingAs($pema, 'student')->getJson(route('student.chat'))->assertJsonPath('typing', true);
    }
}
