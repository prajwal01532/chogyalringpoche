<?php

namespace Tests\Feature;

use App\Filament\Resources\Students\Pages\ListStudents;
use App\Filament\Resources\Students\StudentResource;
use App\Livewire\CourseDetail;
use App\Mail\StudentMessageMail;
use App\Mail\StudentPasswordReset;
use App\Mail\StudentSignInLink;
use App\Mail\StudentVerifyEmail;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\CoursePurchase;
use App\Models\Student;
use App\Models\StudentMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

/** Register / password sign-in, the user dashboard (progress, access left, countdowns, messages) and admin messaging. */
class StudentAccountTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.site_sync.remote_url' => null]);
        Mail::fake();

        $this->course = Course::create([
            'title' => 'Tummo', 'slug' => 'tummo', 'category' => 'Vajrayana', 'excerpt' => 'Inner fire.',
            'content' => '<p>About</p>', 'price' => 9.99, 'currency' => 'USD', 'is_active' => true,
        ]);
        $this->course->lessons()->create(['title' => 'One', 'video_url' => 'https://youtu.be/aaaaaaaaaaa', 'duration' => '2:00', 'is_free' => true, 'sort_order' => 1]);
        $this->course->lessons()->create(['title' => 'Two', 'video_url' => 'https://youtu.be/bbbbbbbbbbb', 'duration' => '5 min', 'sort_order' => 2]);
        $this->course->lessons()->create(['title' => 'Three', 'video_url' => 'https://youtu.be/ccccccccccc', 'duration' => '8 min', 'sort_order' => 3]);
    }

    private function buyer(array $attributes = [], array $purchase = []): Student
    {
        $student = Student::create($attributes + ['email' => 'pema@example.com', 'name' => 'Pema', 'email_verified_at' => now()]);
        CoursePurchase::create($purchase + ['student_id' => $student->id, 'course_id' => $this->course->id, 'status' => CoursePurchase::PAID, 'paid_at' => now()]);

        return $student;
    }

    // ----- register / sign in -----

    public function test_register_then_sign_in_with_password_without_confirming_first(): void
    {
        $this->post('/my-courses/register', [
            'name' => 'Tenzin', 'email' => 'Tenzin@Example.com', 'password' => 'lotus-1234', 'password_confirmation' => 'lotus-1234',
        ])->assertRedirect(route('student.sign-in'));

        $student = Student::findByEmail('tenzin@example.com');
        $this->assertNotNull($student);
        $this->assertNull($student->email_verified_at);
        Mail::assertSent(StudentVerifyEmail::class, 1);

        // Not confirmed yet, but the password signs in anyway (to the courses page, not the dashboard)
        $this->post('/my-courses/login', ['email' => 'tenzin@example.com', 'password' => 'lotus-1234'])->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($student, 'student');
        Mail::assertSent(StudentVerifyEmail::class, 1);
        Auth::guard('student')->logout();

        // Signing in from a course page goes back to that course
        $this->post('/my-courses/login', ['email' => 'tenzin@example.com', 'password' => 'lotus-1234', 'course' => 'tummo'])->assertRedirect(route('courses.detail', 'tummo'));
        Auth::guard('student')->logout();

        // The link in the email confirms and signs in
        $this->get((new StudentVerifyEmail($student))->url)->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($student, 'student');
        $this->assertNotNull($student->fresh()->email_verified_at);

        Auth::guard('student')->logout();
        $this->post('/my-courses/login', ['email' => 'tenzin@example.com', 'password' => 'wrong-pass'])->assertSessionHasErrors('password');
        $this->post('/my-courses/login', ['email' => 'TENZIN@example.com', 'password' => 'lotus-1234'])->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($student, 'student');
        $this->assertNotNull($student->fresh()->last_login_at);
    }

    public function test_registering_an_existing_email_never_changes_that_account(): void
    {
        $buyer = $this->buyer(['password' => null]);

        $this->post('/my-courses/register', [
            'name' => 'Someone else', 'email' => 'pema@example.com', 'password' => 'attacker-1', 'password_confirmation' => 'attacker-1',
        ])->assertRedirect(route('student.sign-in'));

        $this->assertSame(1, Student::count());
        $this->assertNull($buyer->fresh()->password);
        $this->assertSame('Pema', $buyer->fresh()->name);
        Mail::assertSent(StudentPasswordReset::class, fn ($m) => $m->hasTo('pema@example.com'));
        Mail::assertNotSent(StudentVerifyEmail::class);
    }

    public function test_forgot_password_sets_a_password_and_signs_in(): void
    {
        $buyer = $this->buyer(['password' => null, 'email_verified_at' => null]);

        $this->post('/my-courses/forgot-password', ['email' => 'pema@example.com'])->assertSessionHas('account_notice');
        $this->post('/my-courses/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('account_notice');

        $url = null;
        Mail::assertSent(StudentPasswordReset::class, function ($mail) use (&$url) {
            $url = $mail->url;
            return true;
        });
        Mail::assertSent(StudentPasswordReset::class, 1);

        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $token = basename((string) parse_url($url, PHP_URL_PATH));
        $this->get($url)->assertOk()->assertSee('pema@example.com');

        $this->post('/my-courses/reset-password', [
            'token' => $token, 'email' => $query['email'], 'password' => 'new-pass-99', 'password_confirmation' => 'new-pass-99',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($buyer, 'student');
        $this->assertNotNull($buyer->fresh()->email_verified_at);
        $this->assertTrue(Auth::guard('student')->getProvider()->validateCredentials($buyer->fresh(), ['password' => 'new-pass-99']));
    }

    public function test_email_link_to_an_unconfirmed_account_removes_a_password_set_by_someone_else(): void
    {
        // Someone registered this address with their own password but cannot confirm it
        $student = Student::create(['email' => 'pema@example.com', 'password' => 'squatter-1']);

        $url = URL::temporarySignedRoute('student.sign-in.verify', now()->addMinutes(30), ['student' => $student->id]);
        $this->get($url)->assertRedirect(route('courses.index'));

        $this->assertNull($student->fresh()->password);
        $this->assertNotNull($student->fresh()->email_verified_at);
    }

    public function test_sign_in_link_is_now_sent_to_every_account(): void
    {
        Student::create(['email' => 'reg@example.com', 'email_verified_at' => now()]);

        $this->post('/my-courses/sign-in', ['link_email' => 'reg@example.com'])->assertSessionHas('sign_in_sent');
        Mail::assertSent(StudentSignInLink::class, 1);
    }

    // ----- dashboard -----

    public function test_dashboard_shows_progress_time_left_access_countdown_and_messages(): void
    {
        $student = $this->buyer(purchase: ['expires_at' => now()->addDays(30)->addHour()]);
        $student->lessonCompletions()->create(['course_lesson_id' => $this->course->lessons()->first()->id]);

        Course::create([
            'title' => 'Shamatha Stillness', 'slug' => 'shamatha', 'category' => 'Meditation', 'excerpt' => 'Calm.',
            'content' => '<p>x</p>', 'price' => 9.99, 'is_active' => true, 'release_date' => now()->addDays(23)->toDateString(),
        ]);
        StudentMessage::send([$student], 'Welcome to the course', "Line one\nLine two", email: false);

        $this->actingAs($student, 'student')->get('/my-courses')->assertOk()
            ->assertSee('Namaste, Pema')
            ->assertSee('1 of 3 lessons done')
            ->assertSee('13 min left')               // 5 min + 8 min not done yet
            ->assertSee('30 days of access left')
            ->assertSee('Shamatha Stillness')
            ->assertSee('23')
            ->assertSee('Chogyal Rinpoche');          // the chat box, where the message now appears
        $this->getJson(route('student.chat'))->assertJsonPath('messages.0.body', "Welcome to the course\n\nLine one\nLine two");

        // Reading a message marks it read; another user cannot open it
        $msg = StudentMessage::first();
        $this->get(route('student.message', $msg->id))->assertOk()->assertSee('Line one<br />', false);
        $this->assertNotNull($student->messages()->first()->pivot->read_at);

        $other = Student::create(['email' => 'other@example.com']);
        $this->actingAs($other, 'student')->get(route('student.message', $msg->id))->assertNotFound();
    }

    public function test_dashboard_needs_sign_in(): void
    {
        $this->get('/my-courses')->assertRedirect(route('student.sign-in'));
    }

    public function test_account_password_change_needs_the_current_password(): void
    {
        $student = $this->buyer(['password' => 'old-pass-1']);
        $this->actingAs($student, 'student');

        $this->post('/my-courses/account', ['name' => 'Pema D', 'current_password' => 'nope', 'password' => 'new-pass-1', 'password_confirmation' => 'new-pass-1'])
            ->assertSessionHasErrors('current_password');

        $this->post('/my-courses/account', ['name' => 'Pema D', 'current_password' => 'old-pass-1', 'password' => 'new-pass-1', 'password_confirmation' => 'new-pass-1'])
            ->assertSessionHas('account_notice');

        $fresh = $student->fresh();
        $this->assertSame('Pema D', $fresh->name);
        $this->assertTrue(Auth::guard('student')->getProvider()->validateCredentials($fresh, ['password' => 'new-pass-1']));
    }

    // ----- access period -----

    public function test_expired_access_locks_the_course_and_offers_to_buy_again(): void
    {
        $student = $this->buyer(purchase: ['expires_at' => now()->subDay()]);
        $paid = $this->course->lessons()->where('is_free', false)->first();

        $this->assertFalse($student->ownsCourse($this->course->id));
        $this->assertFalse($paid->isUnlockedFor(null, $student));

        $this->actingAs($student, 'student')->get('/my-courses')->assertSee('Access ended')->assertSee('Buy again');
        $this->get('/courses/tummo')->assertSee('Your access to this course ended on');
    }

    public function test_webhook_purchase_gets_the_course_access_period(): void
    {
        $this->course->update(['access_days' => 365]);

        $this->assertNull(CoursePurchase::expiryFor($this->course->fresh()->setAttribute('access_days', null)));
        $this->assertEqualsWithDelta(now()->addDays(365)->timestamp, CoursePurchase::expiryFor($this->course->fresh())->timestamp, 5);
        $this->assertSame('365 days of access', $this->course->fresh()->access_label);
    }

    // ----- progress -----

    public function test_buyer_marks_lessons_complete_and_moves_to_the_next(): void
    {
        $student = $this->buyer();
        [$one, $two] = $this->course->lessons()->get()->all();

        $this->actingAs($student, 'student');
        Livewire::test(CourseDetail::class, ['slug' => 'tummo'])
            ->call('playLesson', $one->id)
            ->assertSee('Mark as complete')
            ->call('toggleComplete', $one->id)
            ->assertSet('activeLessonId', $two->id)
            ->assertSee('1 of 3 lessons done');

        $this->assertSame(1, $student->lessonCompletions()->count());

        // Clicking again un-marks it
        Livewire::test(CourseDetail::class, ['slug' => 'tummo'])->call('toggleComplete', $one->id);
        $this->assertSame(0, $student->lessonCompletions()->count());
    }

    public function test_non_buyer_cannot_mark_lessons(): void
    {
        $this->actingAs(Student::create(['email' => 'x@example.com']), 'student');
        Livewire::test(CourseDetail::class, ['slug' => 'tummo'])->call('toggleComplete', $this->course->lessons()->first()->id);

        $this->assertDatabaseCount('lesson_completions', 0);
    }

    public function test_lesson_durations_are_read_from_free_text(): void
    {
        $cases = ['24:10' => 1450, '1:02:03' => 3723, '5 min' => 300, '1 h 20 min' => 4800, '90 s' => 90, '12' => 720, '8分钟' => 480, '' => 0, 'soon' => 0];
        foreach ($cases as $text => $seconds) {
            $this->assertSame($seconds, (new CourseLesson(['duration' => $text]))->duration_seconds, "\"{$text}\"");
        }
        $this->assertSame('1 h 15 min', Course::formatSeconds(4500));
    }

    // ----- admin -----

    public function test_admin_sees_users_and_messages_the_selected_ones(): void
    {
        $pema = $this->buyer();
        $tashi = Student::create(['email' => 'tashi@example.com', 'name' => 'Tashi']);
        $left = Student::create(['email' => 'left@example.com']);

        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret-pass']);
        $this->actingAs($admin);

        $this->get(StudentResource::getUrl())->assertOk()->assertSee('pema@example.com')->assertSee('tashi@example.com');
        $this->get(StudentResource::getUrl('view', ['record' => $pema]))->assertOk()
            ->assertSee('Tummo')->assertSee('0/3 lessons')->assertSee('Lifetime');

        Livewire::test(ListStudents::class)
            ->callTableBulkAction('message', [$pema, $tashi], data: [
                'subject' => 'New course opens', 'body' => 'Shamatha opens next week.', 'email' => true,
            ])
            ->assertHasNoTableBulkActionErrors();

        $message = StudentMessage::firstOrFail();
        $this->assertSame('New course opens', $message->subject);
        $this->assertEqualsCanonicalizing([$pema->id, $tashi->id], $message->recipients()->pluck('students.id')->all());
        $this->assertSame($admin->id, $message->user_id);
        Mail::assertQueued(StudentMessageMail::class, 2);
        Mail::assertNotQueued(StudentMessageMail::class, fn ($m) => $m->hasTo('left@example.com'));

        $this->get(\App\Filament\Resources\StudentMessages\StudentMessageResource::getUrl())->assertOk()->assertSee('New course opens');
    }
}
