<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class RazorpayController extends Controller
{
    public function createOrder(Request $request)
    {
        $api = new Api(
            env('RAZORPAY_KEY'),
            env('RAZORPAY_SECRET')
        );

        $order = $api->order->create([
            'receipt' => 'order_' . time(),
            'amount'  => $request->amount * 100,
            'currency'=> 'INR'
        ]);

        return response()->json([
            'order_id' => $order->id,
            'amount'   => $order->amount,
            'key'      => env('RAZORPAY_KEY')
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $api = new Api(
            env('RAZORPAY_KEY'),
            env('RAZORPAY_SECRET')
        );

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Payment Successful 🎉'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Payment Failed ❌'
            ]);
        }
    }
}
