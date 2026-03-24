<?php

namespace App\Services;

use App\Models\VendorApplication;
use App\Models\Payment;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected Api $razorpay;

    public function __construct()
    {
        $this->razorpay = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );
    }

    /**
     * Create Razorpay order
     */
    public function createOrder(VendorApplication $application): array
    {
        try {
            $order = $this->razorpay->order->create([
                'amount' => $application->total_amount * 100, // Amount in paise
                'currency' => 'INR',
                'receipt' => 'rcpt_' . $application->id,
                'notes' => [
                    'application_id' => $application->id,
                    'event_id' => $application->event_id,
                    'vendor_id' => $application->vendor_id,
                ]
            ]);

            // Update application with payment order id
            $application->update([
                'payment_id' => $order['id'],
            ]);

            return [
                'order_id' => $order['id'],
                'amount' => $order['amount'],
                'currency' => $order['currency'],
                'key' => config('services.razorpay.key'),
            ];

        } catch (\Exception $e) {
            Log::error('Razorpay order creation failed: ' . $e->getMessage());
            throw new \Exception('Failed to create payment order');
        }
    }

    /**
     * Verify payment signature
     */
    public function verifyPayment(array $attributes): bool
    {
        try {
            $this->razorpay->utility->verifyPaymentSignature($attributes);
            return true;
        } catch (\Exception $e) {
            Log::error('Payment verification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Process successful payment
     */
    public function processSuccessfulPayment(
        VendorApplication $application,
        string $paymentId,
        string $orderId,
        string $signature,
        array $paymentData = []
    ): Payment {
        // Verify signature
        $verified = $this->verifyPayment([
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);

        if (!$verified) {
            throw new \Exception('Payment signature verification failed');
        }

        // Update application
        $application->update([
            'payment_status' => 'success',
            'paid_at' => now(),
        ]);

        // Create payment record
        $payment = Payment::create([
            'application_id' => $application->id,
            'vendor_id' => $application->vendor_id,
            'amount' => $application->total_amount,
            'payment_gateway' => 'razorpay',
            'transaction_id' => $paymentId,
            'status' => 'success',
            'payment_method' => $paymentData['method'] ?? null,
            'paid_at' => now(),
            'gateway_response' => $paymentData,
        ]);

        return $payment;
    }

    /**
     * Process failed payment
     */
    public function processFailedPayment(
        VendorApplication $application,
        string $reason = 'Payment failed'
    ): void {
        $application->update([
            'payment_status' => 'failed',
        ]);

        // Optionally release the stall
        if ($application->stall) {
            $application->stall->update(['status' => 'available']);
        }

        Log::warning("Payment failed for application {$application->id}: {$reason}");
    }

    /**
     * Initiate refund
     */
    public function initiateRefund(VendorApplication $application): void
    {
        try {
            $payment = $application->payment;
            
            if (!$payment || $payment->status !== 'success') {
                throw new \Exception('No successful payment found to refund');
            }

            $refund = $this->razorpay->refund->create([
                'payment_id' => $payment->transaction_id,
                'amount' => $application->total_amount * 100,
            ]);

            // Update payment status
            $payment->update([
                'status' => 'refunded',
                'refunded_at' => now(),
                'gateway_response' => array_merge(
                    $payment->gateway_response ?? [],
                    ['refund' => $refund->toArray()]
                ),
            ]);

            // Update application
            $application->update([
                'payment_status' => 'refunded',
            ]);

            Log::info("Refund initiated for application {$application->id}");

        } catch (\Exception $e) {
            Log::error('Refund failed: ' . $e->getMessage());
            throw new \Exception('Failed to process refund');
        }
    }

    /**
     * Handle payment webhook
     */
    public function handleWebhook(array $payload): void
    {
        $event = $payload['event'] ?? null;

        switch ($event) {
            case 'payment.captured':
                $this->handlePaymentCaptured($payload['payload']['payment']['entity']);
                break;

            case 'payment.failed':
                $this->handlePaymentFailed($payload['payload']['payment']['entity']);
                break;

            case 'refund.processed':
                $this->handleRefundProcessed($payload['payload']['refund']['entity']);
                break;

            default:
                Log::info('Unhandled webhook event: ' . $event);
        }
    }

    protected function handlePaymentCaptured(array $payment): void
    {
        $orderId = $payment['order_id'];
        $application = VendorApplication::where('payment_id', $orderId)->first();

        if ($application) {
            $application->update([
                'payment_status' => 'success',
                'paid_at' => now(),
            ]);
        }
    }

    protected function handlePaymentFailed(array $payment): void
    {
        $orderId = $payment['order_id'];
        $application = VendorApplication::where('payment_id', $orderId)->first();

        if ($application) {
            $this->processFailedPayment($application, $payment['error_description'] ?? 'Unknown error');
        }
    }

    protected function handleRefundProcessed(array $refund): void
    {
        $payment = Payment::where('transaction_id', $refund['payment_id'])->first();

        if ($payment) {
            $payment->update([
                'status' => 'refunded',
                'refunded_at' => now(),
            ]);
        }
    }
}