<?php

namespace App\Http\Controllers;

use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function __construct(
        private PaymentGatewayService $paymentService
    ) {}

    /**
     * Handle payment gateway webhook
     */
    public function handle(Request $request)
    {
        Log::info('Payment webhook received', $request->all());

        $success = $this->paymentService->handleCallback($request->all());

        if ($success) {
            return response()->json([
                'status' => 'success',
                'message' => 'Payment processed successfully'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to process payment'
        ], 400);
    }
}
