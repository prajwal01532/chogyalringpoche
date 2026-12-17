<?php

namespace Tests\Feature;

use App\Mail\StudentSignInLink;
use App\Models\Course;
use App\Models\CoursePurchase;
use App\Models\Student;
use App\Services\Dodo\DodoPayments;
use Database\Seeders\CourseCatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

/** The $9.99 micro-course catalogue: Enroll Now cards, release dates, PDF workbooks, keyword short links. */
class CourseCatalogueTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.dodo.api_key' => 'dodo_test_fake',
            'services.dodo.webhook_key' => 'whsec_MfKQ9r8GKYqrTwjUPD8ILPZIo2LaLaSw',
            'services.site_sync.remote_url' => null,
        ]);
        Storage::fake('local');

        $this->course = Course::create([
            'title' => 'Foundations of Tummo', 'slug' => 'tummo', 'category' => 'Vajrayana',
            'excerpt' => 'Inner fire. Vase breathing.', 'content' => '<p>About</p>', 'price' => 9.99, 'currency' => 'USD',
            'duration' => '15 min', 'lessons_count' => 4, 'workbook_label' => '8-page PDF practice guide',
            'social_keyword' => 'tummo', 'is_active' => true,
        ]);
        $this->course->lessons()->create(['title' => 'One', 'video_url' => 'https://youtu.be/aaaaaaaaaaa', 'is_free' => true]);
        $this->course->lessons()->create(['title' => 'Two', 'video_url' => 'https://youtu.be/bbbbbbbbbbb']);
    }

    private function withWorkbook(): void
    {
        Storage::disk('local')->put('course-workbooks/tummo.pdf', '%PDF-1.4 fake');
        $this->course->update(['workbook_path' => 'course-workbooks/tummo.pdf']);
    }

    private function buyer(?Course $course = null): Student
    {
        $student = Student::create(['email' => 'buyer@example.com']);
        CoursePurchase::create(['student_id' => $student->id, 'course_id' => ($course ?? $this->course)->id, 'status' => CoursePurchase::PAID]);

        return $student;
    }

    public function test_catalogue_card_shows_price_length_pdf_and_enroll_now(): void
    {
        $this->get('/courses')->assertOk()
            ->assertSee('$9.99')
            ->assertSee('2 lessons · 15 min', false)   // the real lesson count follows the lessons added
            ->assertSee('8-page PDF practice guide')
            ->assertSee('Enroll Now')
            ->assertSee(route('student.sign-in', ['course' => 'tummo']), false); // guests sign in first
    }

    public function test_enroll_now_goes_to_dodo_for_a_signed_in_student(): void
    {
        $student = \App\Models\Student::create(['email' => 'pema@example.com', 'name' => 'Pema']);
        $this->actingAs($student, 'student')->get('/courses')->assertSee(route('courses.buy', 'tummo'));

        $dodo = Mockery::mock(DodoPayments::class);
        $dodo->shouldReceive('checkout')->once()
            ->withArgs(fn ($course, $email) => $course->is($this->course) && $email === 'pema@example.com')
            ->andReturn('https://test.checkout.dodopayments.com/session/cks_1');
        $this->app->instance(DodoPayments::class, $dodo);

        $this->post('/courses/tummo/buy')->assertRedirect('https://test.checkout.dodopayments.com/session/cks_1');
    }

    public function test_coming_soon_course_is_shown_but_cannot_be_bought(): void
    {
        $this->course->update(['release_date' => now()->addWeeks(3)->toDateString()]);

        $this->get('/courses')->assertOk()->assertSee('Coming soon')->assertSee('Opens')->assertDontSee('Enroll Now');
        $this->get('/courses/tummo')->assertOk()->assertSee('Opens')->assertDontSee(route('courses.buy', 'tummo'));
        $this->actingAs(\App\Models\Student::create(['email' => 'a'.uniqid().'@example.com']), 'student')->post('/courses/tummo/buy')->assertNotFound();
    }

    public function test_course_opens_on_its_release_date(): void
    {
        $this->course->update(['release_date' => now()->toDateString()]);

        $this->assertTrue($this->course->fresh()->isReleased());
        $this->assertTrue(DodoPayments::canSell($this->course->fresh()));
    }

    public function test_course_without_lessons_is_never_sold(): void
    {
        $this->course->lessons()->delete();

        $this->assertFalse(DodoPayments::canSell($this->course->fresh()));
        $this->get('/courses')->assertOk()->assertDontSee('Enroll Now');
        $this->actingAs(\App\Models\Student::create(['email' => 'a'.uniqid().'@example.com']), 'student')->post('/courses/tummo/buy')->assertNotFound();
    }

    public function test_workbook_is_only_for_buyers_and_admins(): void
    {
        $this->withWorkbook();

        // Guests are sent to sign in; the file is never reachable through /storage
        $this->get('/courses/tummo/workbook')->assertRedirect(route('student.sign-in', ['course' => 'tummo']));
        $this->get('/storage/course-workbooks/tummo.pdf')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
        // Free visitors see the workbook locked, never the download link
        $this->get('/courses/tummo')->assertSee('PDF workbook locked')
            ->assertDontSee(route('courses.workbook', 'tummo'));

        // A signed-in student who did not buy it
        $other = Student::create(['email' => 'other@example.com']);
        $this->actingAs($other, 'student')->get('/courses/tummo/workbook')->assertForbidden();
        Auth::guard('student')->logout();

        // The buyer
        $this->actingAs($this->buyer(), 'student')->get('/courses/tummo/workbook')
            ->assertOk()->assertDownload('foundations-of-tummo-workbook.pdf');
        $this->get('/courses/tummo')->assertSee('Download PDF workbook')->assertDontSee('PDF workbook locked');
        $this->get('/my-courses')->assertSee(route('courses.workbook', 'tummo'));
    }

    public function test_refunded_buyer_loses_the_workbook(): void
    {
        $this->withWorkbook();
        $student = $this->buyer();
        CoursePurchase::query()->update(['status' => CoursePurchase::REFUNDED]);

        $this->actingAs($student->fresh(), 'student')->get('/courses/tummo/workbook')->assertForbidden();
    }

    public function test_purchase_email_carries_a_working_signed_workbook_link(): void
    {
        $this->withWorkbook();
        $student = $this->buyer();

        $mail = new StudentSignInLink($student, $this->course);
        $this->assertNotNull($mail->workbookUrl);
        $mail->assertSeeInHtml('8-page PDF practice guide');

        $this->get($mail->workbookUrl)->assertOk()->assertDownload();
        $this->get($mail->workbookUrl . 'x')->assertRedirect(); // tampered → sign in
    }

    public function test_sign_in_email_has_no_workbook_link_for_a_course_not_owned(): void
    {
        $this->withWorkbook();
        $student = Student::create(['email' => 'x@example.com']);

        $this->assertNull((new StudentSignInLink($student, $this->course))->workbookUrl);
    }

    public function test_keyword_short_link(): void
    {
        $this->assertSame('TUMMO', $this->course->social_keyword);
        $this->get('/c/tummo')->assertRedirect(route('courses.detail', 'tummo'));
        $this->get('/c/TUMMO')->assertRedirect(route('courses.detail', 'tummo'));
        $this->get('/c/nothing')->assertRedirect(route('courses.index'));
    }

    public function test_admin_course_pages_show_the_catalogue_fields(): void
    {
        $this->withWorkbook();
        $this->actingAs(\App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret-pass']));
        $resource = \App\Filament\Resources\Courses\CourseResource::class;

        $this->get($resource::getUrl())->assertOk()->assertSee('TUMMO');
        $this->get($resource::getUrl('create'))->assertOk()->assertSee('PDF workbook')->assertSee('Social keyword');
        $this->get($resource::getUrl('edit', ['record' => $this->course]))->assertOk()->assertSee('/c/tummo');

        // Admins can download the workbook to check it
        $this->get('/courses/tummo/workbook')->assertOk();
    }
    public function test_catalogue_seeder_updates_existing_course_and_adds_the_others_once(): void
    {
        $existing = Course::create([
            'title' => 'Tummo: The Ancient Himalayan Secret of Inner Fire', 'slug' => 'tummo-old', 'category' => 'Meditation',
            'excerpt' => 'Mine.', 'content' => '<p>My text</p>', 'price' => 19, 'currency' => 'USD', 'is_active' => true,
        ]);
        $this->course->delete();

        $this->seed(CourseCatalogueSeeder::class);
        $this->seed(CourseCatalogueSeeder::class);

        $this->assertSame(4, Course::count());
        $existing->refresh();
        $this->assertSame('Tummo: The Ancient Himalayan Secret of Inner Fire', $existing->title);
        $this->assertSame('<p>My text</p>', $existing->content);
        $this->assertSame('9.99', $existing->price);
        $this->assertSame('TUMMO', $existing->social_keyword);
        $this->assertSame('8-page PDF practice guide', $existing->workbook_label);

        $this->assertFalse(Course::where('social_keyword', 'DZOGCHEN')->value('is_active'));
        $this->assertSame('2027-01-14', Course::where('social_keyword', 'NADI')->first()->release_date->toDateString());
        Course::all()->each(fn (Course $c) => $this->assertSame('$9.99', $c->price_label));
    }
}
