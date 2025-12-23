<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;

class RazorpayWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        // ------------------------------------
        // 1. VERIFY WEBHOOK SIGNATURE
        // ------------------------------------
        $webhookSecret = env('RAZORPAY_WEBHOOK_SECRET');
        $payload   = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');

        try {
            $api = new Api(
                env('RAZORPAY_KEY'),
                env('RAZORPAY_SECRET')
            );

            $api->utility->verifyWebhookSignature(
                $payload,
                $signature,
                $webhookSecret
            );
        } catch (\Exception $e) {
            Log::error('Razorpay webhook signature failed', [
                'error' => $e->getMessage()
            ]);

            return response('Invalid signature', 400);
        }

        // ------------------------------------
        // 2. PARSE EVENT
        // ------------------------------------
        $event = json_decode($payload, true);

        Log::info('Razorpay Webhook Received', [
            'event' => $event['event'] ?? null
        ]);

        // ------------------------------------
        // 3. PAYMENT SUCCESS
        // ------------------------------------
        if (($event['event'] ?? '') === 'payment.captured') {

            $payment = $event['payload']['payment']['entity'];

            Payment::updateOrCreate(
                [
                    'razorpay_payment_id' => $payment['id']
                ],
                [
                    'razorpay_order_id' => $payment['order_id'] ?? null,
                    'amount'   => $payment['amount'] / 100,
                    'currency' => $payment['currency'],
                    'status'   => 'success',
                    'razorpay_data' => $payment
                ]
            );

            Log::info('Payment marked SUCCESS', [
                'payment_id' => $payment['id']
            ]);
        }

        // ------------------------------------
        // 4. PAYMENT FAILED
        // ------------------------------------
        if (($event['event'] ?? '') === 'payment.failed') {

            $payment = $event['payload']['payment']['entity'];

            Payment::updateOrCreate(
                [
                    'razorpay_payment_id' => $payment['id']
                ],
                [
                    'razorpay_order_id' => $payment['order_id'] ?? null,
                    'amount'   => $payment['amount'] / 100,
                    'currency' => $payment['currency'],
                    'status'   => 'failed',
                    'razorpay_data' => $payment
                ]
            );

            Log::warning('Payment marked FAILED', [
                'payment_id' => $payment['id']
            ]);
        }

        // ------------------------------------
        // 5. FINAL RESPONSE TO RAZORPAY
        // ------------------------------------
        return response('Webhook processed', 200);
    }
}
