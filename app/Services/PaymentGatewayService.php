<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Subscription;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentGatewayService
{
    public $clientKey = null;

    public function __construct()
    {
        $this->configureMidtrans();
    }

    private function configureMidtrans()
    {
        $this->clientKey = env("MIDTRANS_CLIENT_KEY");
        Config::$clientKey = env("MIDTRANS_CLIENT_KEY");
        Config::$serverKey = env('MIDTRANS_SECRET_KEY');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true; // Set 3DS transaction for credit card to true
        Config::$appendNotifUrl = "https://example.com/test1,https://example.com/test2";
    }

    /**
     * Create a payment instance and returns a redirect url
     * 
     * @param Order $order
     * @return string Midtrans redirect url
     */
    public function createPayment(Order $order): string
    {
        $userDetails = [
            'first_name' => $order->user->name,
            'email' => $order->user->email,
            'phone' => $order->user->phone,
            'billing_address' => $order->user->address,
            'shipping_address' => $order->user->address
        ];

        $orderDetails = [
            'order_id' => $order->invoice_number,
            'gross_amount' => $order->amount
        ];

        $plan = Subscription::getPlan($order->membership);

        $itemDetails = [
            [
                'id' => $order->id . $order->membership,
                'price' => $plan['price'],
                'quantity' => 1,
                'name' => $plan['name'] . ' Membership'
            ]
        ];

        $transaction = [
            'transaction_details' => $orderDetails,
            'customer_details' => $userDetails,
            'item_details' => $itemDetails,
        ];

        return Snap::createTransaction($transaction)->redirect_url;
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
                Subscription::createSubscription($order);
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
}
