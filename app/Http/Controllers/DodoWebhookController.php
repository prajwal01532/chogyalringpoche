<?php

namespace App\Http\Controllers;

use App\Mail\StudentSignInLink;
use App\Models\Course;
use App\Models\CoursePurchase;
use App\Models\Student;
use App\Services\Dodo\DodoPayments;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use StandardWebhooks\Webhook;
use Throwable;

/**
 * POST /api/webhooks/dodo — the only place that unlocks or locks a bought course.
 *
 * In the Dodo dashboard (Developer → Webhooks) point an endpoint at https://<site>/api/webhooks/dodo
 * with these events: payment.succeeded, refund.succeeded, dispute.opened, dispute.won, dispute.lost,
 * dispute.cancelled. Its signing secret goes in DODO_PAYMENTS_WEBHOOK_KEY.
 */
class DodoWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $secret = config('services.dodo.webhook_key');
        if (blank($secret)) {
            Log::error('Dodo webhook received but DODO_PAYMENTS_WEBHOOK_KEY is not set.');
            return response()->json(['error' => 'Not configured'], 503);
        }

        // Verify the signature on the exact raw bytes (Standard Webhooks, the scheme Dodo uses).
        $body = $request->getContent();
        $webhookId = (string) $request->header('webhook-id');
        try {
            (new Webhook($secret))->verify($body, [
                'webhook-id' => $webhookId,
                'webhook-signature' => (string) $request->header('webhook-signature'),
                'webhook-timestamp' => (string) $request->header('webhook-timestamp'),
            ]);
        } catch (Throwable) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $event = json_decode($body, true);
        $type = $event['type'] ?? '';
        $data = $event['data'] ?? [];

        $emailTo = null;

        try {
            // Claim the webhook id and apply its changes in one transaction: a retry after a failure runs again,
            // a duplicate delivery after success does nothing.
            DB::transaction(function () use ($webhookId, $type, $data, &$emailTo) {
                $claimed = DB::table('dodo_webhook_events')->insertOrIgnore([
                    'webhook_id' => $webhookId,
                    'type' => $type,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                if ($claimed === 0) {
                    return;
                }

                $emailTo = match ($type) {
                    'payment.succeeded' => DodoPayments::recordPayment($data),
                    'refund.succeeded' => $this->refundSucceeded($data),
                    'dispute.opened', 'dispute.lost' => $this->setStatus($data['payment_id'] ?? null, CoursePurchase::DISPUTED),
                    'dispute.won', 'dispute.cancelled' => $this->setStatus($data['payment_id'] ?? null, CoursePurchase::PAID),
                    default => null,
                };
            });
        } catch (Throwable $e) {
            Log::error('Dodo webhook processing failed', ['webhook_id' => $webhookId, 'type' => $type, 'error' => $e->getMessage()]);
            return response()->json(['error' => 'Processing failed'], 500); // Dodo retries
        }

        // After the commit: email the buyer a sign-in link. A mail failure must not undo the purchase.
        if ($emailTo) {
            try {
                Mail::to($emailTo['student']->email)->send(new StudentSignInLink($emailTo['student'], $emailTo['course']));
            } catch (Throwable $e) {
                Log::error('Could not send course sign-in email', ['student' => $emailTo['student']->id, 'error' => $e->getMessage()]);
            }
        }

        return response()->json(['received' => true]);
    }

    private function refundSucceeded(array $refund): null
    {
        // A partial refund (e.g. a goodwill discount) keeps the course unlocked; a full refund locks it.
        if (!($refund['is_partial'] ?? false)) {
            $this->setStatus($refund['payment_id'] ?? null, CoursePurchase::REFUNDED);
        }

        return null;
    }

    private function setStatus(?string $paymentId, string $status): null
    {
        if ($paymentId) {
            CoursePurchase::where('dodo_payment_id', $paymentId)->update(['status' => $status]);
        }

        return null;
    }
}
