<?php

namespace App\Http\Controllers;

use App\Mail\StudentSignInLink;
use App\Models\Course;
use App\Models\CoursePurchase;
use App\Services\Dodo\DodoPayments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class CoursePurchaseController extends Controller
{
    /** POST /courses/{slug}/buy — send the signed-in student to Dodo's checkout page. */
    public function buy(Request $request, string $slug, DodoPayments $dodo): RedirectResponse
    {
        $course = Course::active()->where('slug', $slug)->firstOrFail();
        $student = Auth::guard('student')->user();

        // Enrolling and paying need an account: sign in (or register) first, then come back to this course.
        if (!$student) {
            return redirect()->route('student.sign-in', ['course' => $slug])
                ->with('account_notice', __('site.account.sign_in_to_enroll'));
        }

        if ($student->ownsCourse($course->id)) {
            return redirect()->route('courses.detail', $slug);
        }

        if (!DodoPayments::canSell($course)) {
            abort(404);
        }

        try {
            $url = $dodo->checkout($course, $student->email, $student->name, $student);
        } catch (Throwable $e) {
            Log::error('Could not start Dodo checkout', ['course' => $course->id, 'error' => $e->getMessage()]);

            return redirect()->route('courses.detail', $slug)
                ->with('purchase_error', __('site.courses_page.checkout_failed'));
        }

        return redirect()->away($url);
    }

    /**
     * GET /courses/{slug}/purchased — where Dodo sends the buyer back.
     * The query string is only a hint: the payment is looked up with Dodo's API (or arrives by webhook).
     */
    public function purchased(Request $request, string $slug, DodoPayments $dodo): View|RedirectResponse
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

        // Signed in as the buyer and the payment is confirmed: straight to the lessons.
        if ($purchase && $student && $purchase->student_id === $student->id && $purchase->status === CoursePurchase::PAID) {
            return redirect()->route('courses.detail', $slug)->with('purchase_success', true);
        }

        $state = match (true) {
            $purchase !== null => 'confirmed',
            in_array($status, ['failed', 'cancelled', 'expired'], true) => 'failed',
            default => 'waiting',
        };

        return view('courses.purchased', [
            'course' => $course,
            'state' => $state,
        ]);
    }
}
