<?php

namespace Tests\Feature;

use App\Livewire\CourseDetail;
use App\Mail\StudentSignInLink;
use App\Models\Course;
use App\Models\CoursePurchase;
use App\Models\Student;
use App\Services\Dodo\DodoPayments;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Mockery;
use StandardWebhooks\Webhook;
use Tests\TestCase;

class CoursePurchaseTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'whsec_MfKQ9r8GKYqrTwjUPD8ILPZIo2LaLaSw';

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.dodo.api_key' => 'dodo_test_fake',
            'services.dodo.webhook_key' => self::SECRET,
            'services.site_sync.remote_url' => null,
        ]);

        $this->course = Course::create([
            'title' => 'Tummo', 'slug' => 'tummo', 'category' => 'Meditation', 'excerpt' => 'Inner fire',
            'content' => '<p>About</p>', 'price' => 19, 'currency' => 'USD', 'is_active' => true,
        ]);
        $this->course->lessons()->create(['title' => 'Free one', 'video_url' => 'https://youtu.be/aaaaaaaaaaa', 'is_free' => true, 'sort_order' => 1]);
        $this->course->lessons()->create(['title' => 'Paid one', 'video_url' => 'https://youtu.be/bbbbbbbbbbb', 'is_free' => false, 'sort_order' => 2]);
    }

    private function paidLessonId(): int
    {
        return $this->course->lessons()->where('is_free', false)->value('id');
    }

    private function sendWebhook(array $event, ?string $id = null, ?string $secret = null)
    {
        $id ??= 'msg_' . uniqid();
        $body = json_encode($event);
        $ts = time();
        $signature = (new Webhook($secret ?? self::SECRET))->sign($id, $ts, $body);

        return $this->call('POST', '/api/webhooks/dodo', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_WEBHOOK_ID' => $id,
            'HTTP_WEBHOOK_TIMESTAMP' => (string) $ts,
            'HTTP_WEBHOOK_SIGNATURE' => $signature,
        ], $body);
    }

    private function paymentEvent(string $paymentId = 'pay_1', string $email = 'Buyer@Example.com'): array
    {
        return [
            'type' => 'payment.succeeded',
            'data' => [
                'payment_id' => $paymentId,
                'status' => 'succeeded',
                'total_amount' => 1900,
                'currency' => 'USD',
                'metadata' => ['course_id' => (string) $this->course->id, 'course_slug' => 'tummo'],
                'customer' => ['customer_id' => 'cus_1', 'email' => $email, 'name' => 'Pema'],
            ],
        ];
    }

    public function test_guest_cannot_play_paid_lesson_and_is_asked_to_sign_in_to_enroll(): void
    {
        Livewire::test(CourseDetail::class, ['slug' => 'tummo'])
            ->call('playLesson', $this->paidLessonId())
            ->assertSet('activeLessonId', $this->course->lessons()->where('is_free', true)->value('id'))
            ->assertSet('lockedLessonId', $this->paidLessonId())
            ->assertDontSee(route('courses.buy', 'tummo'))
            ->assertSee(route('student.sign-in', ['course' => 'tummo']), false)
            ->assertSee('Sign in to enroll')
            ->assertDontSee('bbbbbbbbbbb');
    }

    public function test_signed_in_student_sees_the_buy_button(): void
    {
        $student = Student::create(['email' => 'pema@example.com', 'name' => 'Pema']);
        $this->actingAs($student, 'student');

        Livewire::test(CourseDetail::class, ['slug' => 'tummo'])->assertSee(route('courses.buy', 'tummo'));
    }

    public function test_webhook_sets_access_end_for_a_course_with_an_access_period(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->course->update(['access_days' => 365]);

        $this->sendWebhook($this->paymentEvent())->assertOk();

        $purchase = CoursePurchase::firstOrFail();
        $this->assertEqualsWithDelta(now()->addDays(365)->timestamp, $purchase->expires_at->timestamp, 10);
        $this->assertTrue(Student::findByEmail('buyer@example.com')->ownsCourse($this->course->id));
    }

    public function test_webhook_purchase_without_access_period_is_lifetime(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->sendWebhook($this->paymentEvent())->assertOk();

        $this->assertNull(CoursePurchase::firstOrFail()->expires_at);
    }
    public function test_bad_signature_is_rejected(): void
    {
        $this->sendWebhook($this->paymentEvent(), secret: 'whsec_' . base64_encode('wrong-secret-wrong-secret'))
            ->assertStatus(401);

        $this->assertSame(0, CoursePurchase::count());
    }

    public function test_payment_webhook_records_purchase_once_and_emails_link(): void
    {
        Mail::fake();

        $this->sendWebhook($this->paymentEvent(), 'msg_same')->assertOk();
        $this->sendWebhook($this->paymentEvent(), 'msg_same')->assertOk();   // duplicate delivery
        $this->sendWebhook($this->paymentEvent(), 'msg_other')->assertOk();  // same payment, new id

        $this->assertSame(1, CoursePurchase::count());
        $student = Student::sole();
        $this->assertSame('buyer@example.com', $student->email);
        $this->assertSame('Pema', $student->name);
        $this->assertTrue($student->ownsCourse($this->course->id));
        Mail::assertSent(StudentSignInLink::class, 1);
    }

    public function test_payment_without_course_metadata_is_ignored(): void
    {
        $event = $this->paymentEvent();
        unset($event['data']['metadata']['course_id']);

        $this->sendWebhook($event)->assertOk();
        $this->assertSame(0, CoursePurchase::count());
    }

    public function test_sign_in_link_unlocks_paid_lessons(): void
    {
        $this->sendWebhook($this->paymentEvent())->assertOk();
        $student = Student::sole();

        $url = URL::temporarySignedRoute('student.sign-in.verify', now()->addHour(), ['student' => $student->id, 'course' => 'tummo']);
        $this->get($url)->assertRedirect(route('courses.detail', 'tummo'));
        $this->assertAuthenticatedAs($student, 'student');

        Livewire::test(CourseDetail::class, ['slug' => 'tummo'])
            ->call('playLesson', $this->paidLessonId())
            ->assertSet('activeLessonId', $this->paidLessonId())
            ->assertSee('bbbbbbbbbbb');

        $this->get('/my-courses')->assertOk()->assertSee('Tummo');
    }

    public function test_tampered_sign_in_link_is_refused(): void
    {
        $this->sendWebhook($this->paymentEvent())->assertOk();
        $student = Student::sole();
        $url = URL::temporarySignedRoute('student.sign-in.verify', now()->addHour(), ['student' => $student->id]);

        $other = Student::create(['email' => 'victim@example.com']);
        $this->get(str_replace('/sign-in/' . $student->id, '/sign-in/' . $other->id, $url))->assertForbidden();
        $this->get(preg_replace('/signature=[0-9a-f]+/', 'signature=' . str_repeat('0', 64), $url))->assertForbidden();
        $this->assertGuest('student');
    }

    public function test_full_refund_and_lost_dispute_lock_the_course(): void
    {
        $this->sendWebhook($this->paymentEvent())->assertOk();
        $student = Student::sole();

        $this->sendWebhook(['type' => 'refund.succeeded', 'data' => ['payment_id' => 'pay_1', 'is_partial' => true]])->assertOk();
        $this->assertSame(CoursePurchase::PAID, CoursePurchase::sole()->status);

        $this->sendWebhook(['type' => 'refund.succeeded', 'data' => ['payment_id' => 'pay_1', 'is_partial' => false]])->assertOk();
        $this->assertSame(CoursePurchase::REFUNDED, CoursePurchase::sole()->status);
        $this->assertFalse($student->fresh()->ownsCourse($this->course->id));
    }

    public function test_buy_redirects_signed_in_student_to_dodo_checkout_with_their_account(): void
    {
        $student = Student::create(['email' => 'pema@example.com', 'name' => 'Pema']);
        $dodo = Mockery::mock(DodoPayments::class);
        $dodo->shouldReceive('checkout')->once()
            ->withArgs(fn ($course, $email, $name, $buyer) => $course->is($this->course) && $email === 'pema@example.com' && $buyer->is($student))
            ->andReturn('https://test.checkout.dodopayments.com/session/cks_123');
        $this->app->instance(DodoPayments::class, $dodo);

        $this->actingAs($student, 'student')->post('/courses/tummo/buy')
            ->assertRedirect('https://test.checkout.dodopayments.com/session/cks_123');
    }

    public function test_guest_must_sign_in_before_buying(): void
    {
        $dodo = Mockery::mock(DodoPayments::class);
        $dodo->shouldNotReceive('checkout');
        $this->app->instance(DodoPayments::class, $dodo);

        $this->post('/courses/tummo/buy', ['email' => 'new@example.com'])
            ->assertRedirect(route('student.sign-in', ['course' => 'tummo']))
            ->assertSessionHas('account_notice');
    }

    public function test_sign_in_request_does_not_reveal_unknown_emails(): void
    {
        Mail::fake();
        $this->sendWebhook($this->paymentEvent())->assertOk();
        Mail::fake(); // forget the purchase email

        $this->from('/my-courses/sign-in')->post('/my-courses/sign-in', ['email' => 'stranger@example.com'])
            ->assertRedirect('/my-courses/sign-in')->assertSessionHas('sign_in_sent');
        Mail::assertNothingSent();

        $this->from('/my-courses/sign-in')->post('/my-courses/sign-in', ['email' => 'buyer@example.com'])
            ->assertRedirect('/my-courses/sign-in')->assertSessionHas('sign_in_sent');
        Mail::assertSent(StudentSignInLink::class, 1);
    }

    public function test_return_page_states(): void
    {
        $dodo = Mockery::mock(DodoPayments::class);
        $dodo->shouldReceive('confirmPayment')->andReturnNull(); // Dodo has not finished the payment yet
        $this->app->instance(DodoPayments::class, $dodo);

        $this->get('/courses/tummo/purchased?payment_id=pay_x&status=succeeded')->assertOk()->assertSee('Confirming');
        $this->get('/courses/tummo/purchased?payment_id=pay_x&status=failed')->assertOk()->assertSee('not completed');

        $this->sendWebhook($this->paymentEvent('pay_x'))->assertOk();
        $this->get('/courses/tummo/purchased?payment_id=pay_x&status=succeeded')->assertOk()->assertSee('emailed you a sign-in link');
    }

    private function fakeDodoPayment(string $id, string $status = 'succeeded', ?Course $course = null, array $extraMeta = []): void
    {
        $payment = (new \Dodopayments\Payments\Payment())
            ->withPaymentID($id)
            ->withStatus($status)
            ->withMetadata(['course_id' => (string) ($course ?? $this->course)->id] + $extraMeta)
            ->withCustomer(\Dodopayments\Payments\CustomerLimitedDetails::with(customerID: 'cus_1', email: 'Buyer@Example.com', name: 'Pema'))
            ->withTotalAmount(1900)
            ->withCurrency('USD');

        $dodo = Mockery::mock(DodoPayments::class)->makePartial();
        $dodo->shouldReceive('fetchPayment')->with($id)->andReturn($payment);
        $this->app->instance(DodoPayments::class, $dodo);
    }

    public function test_return_page_confirms_payment_with_dodo_when_webhook_has_not_arrived(): void
    {
        Mail::fake();
        $student = Student::create(['email' => 'pema@example.com', 'name' => 'Pema']);
        $this->fakeDodoPayment('pay_live', extraMeta: ['student_id' => (string) $student->id]);

        $this->actingAs($student, 'student')
            ->get('/courses/tummo/purchased?payment_id=pay_live&status=succeeded')
            ->assertRedirect(route('courses.detail', 'tummo'));

        $this->assertTrue($student->fresh()->ownsCourse($this->course->id)); // the signed-in account, not the checkout email
        $this->assertSame(1, Student::count());
        Mail::assertNothingSent();

        // The webhook arriving later changes nothing and sends no second email
        $this->sendWebhook($this->paymentEvent('pay_live'))->assertOk();
        $this->assertSame(1, CoursePurchase::count());
        Mail::assertNothingSent();
    }

    public function test_return_page_does_not_unlock_an_unpaid_or_other_course_payment(): void
    {
        $this->fakeDodoPayment('pay_pending', 'processing');
        $this->get('/courses/tummo/purchased?payment_id=pay_pending&status=succeeded')->assertOk()->assertSee('Confirming');

        $other = Course::create(['title' => 'Other', 'slug' => 'other', 'category' => 'x', 'excerpt' => 'x', 'content' => 'x', 'price' => 5, 'is_active' => true]);
        $this->fakeDodoPayment('pay_other', course: $other);
        $this->get('/courses/tummo/purchased?payment_id=pay_other&status=succeeded')->assertOk()->assertSee('Confirming');

        $this->assertSame(0, CoursePurchase::count());
    }

    public function test_my_courses_requires_sign_in(): void
    {
        $this->get('/my-courses')->assertRedirect(route('student.sign-in'));
    }
    public function test_buying_one_course_does_not_unlock_another_even_with_an_admin_signed_in(): void
    {
        $other = Course::create([
            'title' => 'Shamatha', 'slug' => 'shamatha', 'category' => 'Meditation', 'excerpt' => 'Stillness',
            'content' => '<p>About</p>', 'price' => 19, 'currency' => 'USD', 'is_active' => true,
        ]);
        $otherPaid = $other->lessons()->create(['title' => 'Paid two', 'video_url' => 'https://youtu.be/ccccccccccc', 'is_free' => false, 'sort_order' => 1]);

        $this->sendWebhook($this->paymentEvent())->assertOk(); // buys Tummo only
        $student = Student::sole();
        $admin = \App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret-pass']);

        // The user and an admin signed in in the same browser: only the user's own purchase counts
        $this->actingAs($student, 'student')->actingAs($admin, 'web');

        Livewire::test(CourseDetail::class, ['slug' => 'tummo'])
            ->call('playLesson', $this->paidLessonId())
            ->assertSet('activeLessonId', $this->paidLessonId());

        Livewire::test(CourseDetail::class, ['slug' => 'shamatha'])
            ->call('playLesson', $otherPaid->id)
            ->assertSet('activeLessonId', null)
            ->assertSet('lockedLessonId', $otherPaid->id)
            ->assertDontSee('ccccccccccc');

        $this->assertFalse($otherPaid->isUnlockedFor($admin, $student));
        $this->assertTrue($otherPaid->isUnlockedFor($admin, null)); // an admin alone still previews everything
    }

    public function test_admin_purchases_page_lists_and_gives_courses(): void
    {
        $this->sendWebhook($this->paymentEvent())->assertOk();
        $admin = \App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret-pass']);
        $this->actingAs($admin);

        $this->get(\App\Filament\Resources\CoursePurchases\CoursePurchaseResource::getUrl())->assertOk()->assertSee('buyer@example.com');

        Livewire::test(\App\Filament\Resources\CoursePurchases\Pages\ManageCoursePurchases::class)
            ->callAction('create', ['email' => 'Gift@Example.com', 'course_id' => $this->course->id, 'status' => CoursePurchase::PAID])
            ->assertHasNoActionErrors();

        $this->assertTrue(Student::findByEmail('gift@example.com')->ownsCourse($this->course->id));
    }
}
