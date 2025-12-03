<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Subscription;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentGatewayService
{
    /**
     * Create a payment request to the gateway
     * 
     * @param Order $order
     * @return array Payment data (e.g., payment_url, qr_code, etc.)
     */
    public function createPayment(Order $order): array
    {
        // TODO: Implement actual payment gateway integration
        // Example for Midtrans:
        // $serverKey = config('services.midtrans.server_key');
        // $isProduction = config('services.midtrans.is_production');
        // $apiUrl = $isProduction 
        //     ? 'https://app.midtrans.com/snap/v1/transactions'
        //     : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
        
        // $response = Http::withBasicAuth($serverKey, '')
        //     ->post($apiUrl, [
        //         'transaction_details' => [
        //             'order_id' => $order->invoice_number,
        //             'gross_amount' => $order->amount,
        //         ],
        //         'customer_details' => [
        //             'first_name' => $order->user->name,
        //             'email' => $order->user->email,
        //         ],
        //         'item_details' => [
        //             [
        //                 'id' => $order->payload['plan'],
        //                 'price' => $order->amount,
        //                 'quantity' => 1,
        //                 'name' => $order->payload['plan_name'] . ' Membership',
        //             ],
        //         ],
        //     ]);
        
        // if ($response->successful()) {
        //     return [
        //         'success' => true,
        //         'payment_url' => $response->json('redirect_url'),
        //         'token' => $response->json('token'),
        //     ];
        // }
        
        // For now, return mock data
        return [
            'success' => true,
            'payment_url' => '#',
            'qr_code' => 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($order->invoice_number),
        ];
    }

    /**
     * Handle payment callback/webhook
     * 
     * @param array $data Webhook data from payment gateway
     * @return bool
     */
    public function handleCallback(array $data): bool
    {
        try {
            // TODO: Verify webhook signature
            // Example for Midtrans:
            // $serverKey = config('services.midtrans.server_key');
            // $signatureKey = $data['signature_key'];
            // $orderId = $data['order_id'];
            // $statusCode = $data['status_code'];
            // $grossAmount = $data['gross_amount'];
            // 
            // $calculatedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
            // 
            // if ($signatureKey !== $calculatedSignature) {
            //     Log::error('Invalid signature', $data);
            //     return false;
            // }

            $invoiceNumber = $data['order_id'] ?? null;
            $status = $data['transaction_status'] ?? null;

            if (!$invoiceNumber) {
                return false;
            }

            $order = Order::where('invoice_number', $invoiceNumber)->first();

            if (!$order) {
                Log::warning('Order not found: ' . $invoiceNumber);
                return false;
            }

            // Handle different payment statuses
            if (in_array($status, ['capture', 'settlement'])) {
                $order->markAsPaid();
                $this->createSubscription($order);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error('Payment callback error: ' . $e->getMessage(), [
                'data' => $data,
                'exception' => $e,
            ]);
            return false;
        }
    }

    /**
     * Create subscription after successful payment
     * 
     * @param Order $order
     * @return Subscription
     */
    private function createSubscription(Order $order): Subscription
    {
        $plan = $order->payload['plan'];
        
        $expiredAt = match ($plan) {
            Subscription::MEMBER_VISIT => now()->addDay(),
            default => now()->addMonth(),
        };

        return Subscription::create([
            'user_id' => $order->user_id,
            'membership' => $plan,
            'start_at' => now(),
            'expired_at' => $expiredAt,
        ]);
    }
}
