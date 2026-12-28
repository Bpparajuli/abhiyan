<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Finance\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;

class PaymentCallbackController extends Controller
{
    public function __construct(protected PaymentService $paymentService)
    {
    }

    public function handle(Request $request, string $gateway)
    {
        $driver = $this->paymentService->gateway($gateway);
        $payload = $request->all();

        if ($gateway === 'stripe') {
            $payload['_signature'] = $request->header('Stripe-Signature', '');
            $payload['_raw_body'] = $request->getContent();
        }

        if ($gateway === 'esewa' && !empty($payload['data'])) {
            $decoded = json_decode(base64_decode((string) $payload['data'], true) ?: '', true);
            if (is_array($decoded)) {
                $payload = array_merge($payload, $decoded);
            }
        }

        $result = $driver->verify($payload);
        $paymentNumber = $payload['transaction_uuid']
            ?? $payload['purchase_order_id']
            ?? ($payload['data']['object']['metadata']['payment_number'] ?? null)
            ?? $payload['payment_number']
            ?? null;

        if (!$paymentNumber) {
            return response()->json(['error' => 'Missing payment reference'], 400);
        }

        $payment = Payment::where('payment_number', $paymentNumber)->firstOrFail();

        if ($result['verified']) {
            $this->paymentService->completePayment($payment, $result['reference'], $result['raw']);

            if ($request->expectsJson() || $gateway === 'stripe') {
                return response()->json(['success' => true, 'payment_number' => $payment->payment_number]);
            }

            return redirect()->route('booking.status')
                ->with('success', "Payment {$payment->payment_number} verified and recorded.");
        }

        $payment->update([
            'status' => $payment->status === 'completed' ? 'completed' : 'failed',
            'payload' => $result['raw'],
        ]);

        if ($request->expectsJson() || $gateway === 'stripe') {
            return response()->json(['success' => false, 'message' => 'Payment verification failed'], 422);
        }

        return redirect()->route('booking.status')
            ->with('error', 'Payment verification failed. Please contact support if funds were deducted.');
    }
}
