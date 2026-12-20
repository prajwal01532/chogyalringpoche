<?php

namespace App\Services\Dodo;

use App\Models\Course;
use App\Models\CoursePurchase;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Dodopayments\Client;
use RuntimeException;

/**
 * Selling courses through Dodo Payments (Merchant of Record).
 *
 * Flow: the buyer clicks "Buy" → checkout() makes a hosted checkout session → they pay on Dodo's page →
 * Dodo sends a signed webhook to /api/webhooks/dodo (DodoWebhookController), which records the purchase.
 * The return page also asks Dodo's API for the payment (confirmPayment), so the course unlocks at once even
 * when the webhook is late or cannot reach the site (e.g. on a local copy). Neither trusts the browser.
 */
class DodoPayments
{
    private ?Client $client = null;

    /** Are the API key and webhook key set on this copy of the site? */
    public static function configured(): bool
    {
        return filled(config('services.dodo.api_key')) && filled(config('services.dodo.webhook_key'));
    }

    public static function mode(): string
    {
        return config('services.dodo.environment') === 'live_mode' ? 'live_mode' : 'test_mode';
    }

    /** Course price in the smallest currency unit (USD 19.00 → 1900), or null when the course is free. */
    public static function priceInMinorUnits(Course $course): ?int
    {
        if ($course->price === null || (float) $course->price <= 0) {
            return null;
        }

        return (int) round((float) $course->price * 100);
    }

    /**
     * Can this course be bought on the site right now? It needs Dodo set up, a price, a release date that has
     * arrived, and at least one lesson, so nobody ever pays for a course that has nothing in it yet.
     */
    public static function canSell(Course $course): bool
    {
        return self::configured()
            && self::priceInMinorUnits($course) !== null
            && $course->isReleased()
            && $course->lessons()->exists();
    }

    public function client(): Client
    {
        if (!self::configured()) {
            throw new RuntimeException('Dodo Payments is not set up: add DODO_PAYMENTS_API_KEY and DODO_PAYMENTS_WEBHOOK_KEY to .env');
        }

        return $this->client ??= new Client(
            bearerToken: config('services.dodo.api_key'),
            webhookKey: config('services.dodo.webhook_key'),
            baseUrl: self::mode() === 'live_mode' ? 'https://live.dodopayments.com' : 'https://test.dodopayments.com',
        );
    }

    /**
     * The Dodo product that sells this course at its current price, created or repriced as needed.
     * The price always comes from the course on the server, never from the browser.
     */
    public function productIdFor(Course $course): string
    {
        $price = self::priceInMinorUnits($course);
        if ($price === null) {
            throw new RuntimeException("Course {$course->id} is free and cannot be sold.");
        }

        $currency = strtoupper($course->currency ?: 'USD');
        $priceSpec = [
            'type' => 'one_time_price',
            'currency' => $currency,
            'price' => $price,
            'discount' => 0,
            'purchasingPowerParity' => false,
        ];

        $sameMode = $course->dodo_product_id && $course->dodo_product_mode === self::mode();

        if ($sameMode && (int) $course->dodo_product_price === $price && $course->dodo_product_currency === $currency) {
            return $course->dodo_product_id;
        }

        if ($sameMode) {
            // The admin changed the course price: reprice the existing product (affects new buyers only).
            $this->client()->products->update($course->dodo_product_id, name: $course->title, price: $priceSpec);
            $productId = $course->dodo_product_id;
        } else {
            $product = $this->client()->products->create(
                name: $course->title,
                price: $priceSpec,
                taxCategory: 'edtech',
                description: mb_substr(strip_tags((string) $course->excerpt), 0, 500) ?: null,
                metadata: ['course_id' => (string) $course->id, 'course_slug' => $course->slug],
            );
            $productId = $product->productID;
        }

        // saveQuietly: these columns are site-local and must not trigger a SiteSync push.
        $course->forceFill([
            'dodo_product_id' => $productId,
            'dodo_product_mode' => self::mode(),
            'dodo_product_price' => $price,
            'dodo_product_currency' => $currency,
        ])->saveQuietly();

        return $productId;
    }

    /**
     * Start a hosted checkout for one course and return the URL to send the buyer to.
     * The signed-in student's id goes in the metadata, so the course lands on that account.
     * $returnUrl / $cancelUrl default to the Blade pages (the React frontend passes its own pages).
     */
    public function checkout(Course $course, ?string $email = null, ?string $name = null, ?Student $student = null, ?string $returnUrl = null, ?string $cancelUrl = null): string
    {
        $customer = null;
        if (filled($email)) {
            $customer = ['email' => $email];
            if (filled($name)) {
                $customer['name'] = $name;
            }
        }

        $session = $this->client()->checkoutSessions->create(
            productCart: [['productID' => $this->productIdFor($course), 'quantity' => 1]],
            customer: $customer,
            metadata: array_filter([
                'course_id' => (string) $course->id,
                'course_slug' => $course->slug,
                'student_id' => $student ? (string) $student->id : null,
            ]),
            returnURL: $returnUrl ?? route('courses.purchased', $course->slug),
            cancelURL: $cancelUrl ?? route('courses.detail', $course->slug),
        );

        if (!$session->checkoutURL) {
            throw new RuntimeException('Dodo did not return a checkout URL.');
        }

        return $session->checkoutURL;
    }

    /**
     * Ask Dodo's API whether this payment succeeded and, if it did, record it like the webhook would.
     * Used by the page Dodo sends the buyer back to; the payment id comes from the browser, but its status,
     * course and buyer come from Dodo itself, so a made-up or someone else's id unlocks nothing new.
     */
    /** @return array{purchase: CoursePurchase, emailTo: array{student: Student, course: Course}|null}|null */
    public function confirmPayment(string $paymentId, Course $course): ?array
    {
        try {
            $payment = $this->fetchPayment($paymentId);
        } catch (\Throwable $e) {
            Log::warning('Could not look up Dodo payment', ['payment_id' => $paymentId, 'error' => $e->getMessage()]);
            return null;
        }

        $status = $payment->status instanceof \BackedEnum ? $payment->status->value : (string) $payment->status;
        if ($status !== 'succeeded' || (string) ($payment->metadata['course_id'] ?? '') !== (string) $course->id) {
            return null;
        }

        $emailTo = DB::transaction(fn () => self::recordPayment([
            'payment_id' => $payment->paymentID,
            'status' => $status,
            'metadata' => $payment->metadata,
            'customer' => [
                'email' => $payment->customer->email,
                'name' => $payment->customer->name ?? null,
                'customer_id' => $payment->customer->customerID ?? null,
            ],
            'total_amount' => $payment->totalAmount,
            'currency' => $payment->currency instanceof \BackedEnum ? $payment->currency->value : $payment->currency,
        ]));

        $purchase = CoursePurchase::where('dodo_payment_id', $paymentId)->first();

        return $purchase ? ['purchase' => $purchase, 'emailTo' => $emailTo] : null;
    }

    /** One payment as Dodo has it (its own API, with this site's key). */
    public function fetchPayment(string $paymentId): \Dodopayments\Payments\Payment
    {
        return $this->client()->payments->retrieve($paymentId);
    }

    /**
     * Record a succeeded Dodo payment (webhook payload shape). Safe to call more than once for one payment.
     *
     * @return array{student: Student, course: Course}|null who to email, for a new purchase
     */
    public static function recordPayment(array $payment): ?array
    {
        $courseId = $payment['metadata']['course_id'] ?? null;
        $paymentId = $payment['payment_id'] ?? null;
        $email = $payment['customer']['email'] ?? null;

        // Not a course sale made by this site (e.g. a payment link created in the dashboard).
        if (!$courseId || !$paymentId || !$email) {
            Log::info('Dodo payment.succeeded without course metadata, ignored', ['payment_id' => $paymentId]);
            return null;
        }
        if (($payment['status'] ?? 'succeeded') !== 'succeeded') {
            return null;
        }

        $course = Course::find((int) $courseId);
        if (!$course) {
            // Throwing makes Dodo retry and leaves it visible in the log; the course may have been deleted.
            throw new RuntimeException("Paid course {$courseId} not found (payment {$paymentId})");
        }

        // The buyer's account: the signed-in student who started checkout (metadata), else the email paid with.
        $student = null;
        if (filled($payment['metadata']['student_id'] ?? null)) {
            $student = Student::find((int) $payment['metadata']['student_id']);
        }
        $student ??= Student::firstOrCreate(['email' => Student::normaliseEmail($email)]);
        $student->fill(array_filter([
            'name' => $student->name ?: ($payment['customer']['name'] ?? null),
            'dodo_customer_id' => $payment['customer']['customer_id'] ?? null,
        ]))->save();

        $purchase = CoursePurchase::lockForUpdate()->firstOrNew(['dodo_payment_id' => $paymentId]);
        $isNew = !$purchase->exists;
        $purchase->fill([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => $payment['total_amount'] ?? null,
            'currency' => $payment['currency'] ?? null,
            'status' => $purchase->exists ? $purchase->status : CoursePurchase::PAID,
            'paid_at' => $purchase->paid_at ?? now(),
            // Courses with an access period (e.g. 365 days) end then; others are lifetime
            'expires_at' => $purchase->exists ? $purchase->expires_at : CoursePurchase::expiryFor($course),
        ])->save();

        return $isNew ? ['student' => $student, 'course' => $course] : null;
    }
}
