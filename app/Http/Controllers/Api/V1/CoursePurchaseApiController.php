<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Mail\StudentSignInLink;
use App\Models\Course;
use App\Models\CoursePurchase;
use App\Services\Dodo\DodoPayments;
use App\Support\Frontend;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Buying a course from the React frontend: the same checks as App\Http\Controllers\CoursePurchaseController. */
class CoursePurchaseApiController extends Controller
{
    /** POST /api/v1/courses/{slug}/buy → {checkout_url} (or {owned: true} when already bought). */
    public function buy(string $slug, DodoPayments $dodo): JsonResponse
    {
        $course = Course::active()->where('slug', $slug)->firstOrFail();
        $student = Auth::guard('student')->user();

        // Enrolling and paying need an account (the route also requires a token)
        if (!$student) {
            return response()->json(['message' => __('site.account.sign_in_to_enroll')], 401);
        }

        if ($student->ownsCourse($course->id)) {
            return response()->json(['owned' => true]);
        }

        if (!DodoPayments::canSell($course)) {
            abort(404);
        }

        try {
            $url = $dodo->checkout(
                $course,
                $student->email,
                $student->name,
                $student,
                Frontend::or('/courses/' . $course->slug . '/purchased', route('courses.purchased', $course->slug)),
                Frontend::or('/courses/' . $course->slug, route('courses.detail', $course->slug)),
            );
        } catch (Throwable $e) {
            Log::error('Could not start Dodo checkout', ['course' => $course->id, 'error' => $e->getMessage()]);

            return response()->json(['message' => __('site.courses_page.checkout_failed'), 'purchase_error' => __('site.courses_page.checkout_failed')], 502);
        }

        return response()->json(['checkout_url' => $url]);
    }

    /**
     * GET /api/v1/courses/{slug}/purchase-status?payment_id=&status= — CoursePurchaseController::purchased.
     * state: confirmed | failed | waiting; redirect = signed in as the buyer and paid (go straight to the lessons).
     */
    public function status(Request $request, string $slug, DodoPayments $dodo): JsonResponse
    {
        $course = Course::active()->where('slug', $slug)->firstOrFail();
        $status = (string) $request->query('status', '');
        $paymentId = (string) $request->query('payment_id', '');

        $purchase = $paymentId !== ''
            ? CoursePurchase::where('dodo_payment_id', $paymentId)->where('course_id', $course->id)->first()
            : null;

        $student = Auth::guard('student')->user();

        // Not recorded yet (webhook late, or it cannot reach this copy of the site): ask Dodo directly.
        if (!$purchase && $paymentId !== '' && !in_array($status, ['failed', 'cancelled', 'expired'], true) && DodoPayments::configured()) {
            $confirmed = $dodo->confirmPayment($paymentId, $course);
            $purchase = $confirmed['purchase'] ?? null;

            // A buyer who is not signed in as that account gets the sign-in link by email.
            $emailTo = $confirmed['emailTo'] ?? null;
            if ($emailTo && $student?->id !== $emailTo['student']->id) {
                try {
                    Mail::to($emailTo['student']->email)->send(new StudentSignInLink($emailTo['student'], $emailTo['course']));
                } catch (Throwable $e) {
                    Log::error('Could not send course sign-in email', ['student' => $emailTo['student']->id, 'error' => $e->getMessage()]);
                }
            }
        }

        $owned = $purchase && $student && $purchase->student_id === $student->id && $purchase->status === CoursePurchase::PAID;

        $state = match (true) {
            $purchase !== null => 'confirmed',
            in_array($status, ['failed', 'cancelled', 'expired'], true) => 'failed',
            default => 'waiting',
        };

        return response()->json([
            'state' => $state,
            'owned' => (bool) $owned,
            'course' => ['slug' => $course->slug, 'title' => $course->title],
        ]);
    }
}
