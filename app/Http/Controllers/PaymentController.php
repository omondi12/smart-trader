<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Services\MpesaService;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    // ─── Show upgrade/checkout page ──────────────────────
    public function checkout(Request $request, $planSlug)
    {
        $plan = SubscriptionPlan::where('slug', $planSlug)
            ->where('is_active', true)
            ->firstOrFail();

        if (auth()->user()->subscription_plan === $planSlug) {
            return redirect()->route('pricing')
                ->with('info', 'You are already on this plan.');
        }

        return view('app.payments.checkout', compact('plan'));
    }

    // ─── Initiate M-Pesa STK Push ────────────────────────
    public function mpesaInitiate(Request $request)
    {
        $request->validate([
            'plan_id'       => 'required|exists:subscription_plans,id',
            'billing_cycle' => 'required|in:monthly,yearly',
            'phone'         => 'required|string|min:9|max:15',
        ]);

        $plan   = SubscriptionPlan::findOrFail($request->plan_id);
        $user   = auth()->user();
        $amount = $request->billing_cycle === 'yearly'
            ? $plan->price_yearly
            : $plan->price_monthly;

        // Convert USD to KES (approximate — use live rate in production)
        $amountKes = $amount * 130;

        // Create pending payment record
        $payment = Payment::create([
            'user_id'        => $user->id,
            'plan_id'        => $plan->id,
            'payment_method' => 'mpesa',
            'billing_cycle'  => $request->billing_cycle,
            'amount'         => $amountKes,
            'currency'       => 'KES',
            'status'         => 'pending',
            'mpesa_phone'    => $request->phone,
        ]);

        $mpesa  = new MpesaService();
        $result = $mpesa->stkPush(
            $request->phone,
            $amountKes,
            'SmartTrader-' . $payment->id,
            "Smart Trader {$plan->name} Plan"
        );

        if ($result['success']) {
            $payment->update([
                'mpesa_checkout_request_id' => $result['checkout_request_id'],
                'mpesa_merchant_request_id' => $result['merchant_request_id'],
            ]);

            return response()->json([
                'success'             => true,
                'message'             => $result['message'],
                'payment_id'          => $payment->id,
                'checkout_request_id' => $result['checkout_request_id'],
            ]);
        }

        $payment->update(['status' => 'failed', 'failure_reason' => $result['message']]);

        return response()->json(['success' => false, 'message' => $result['message']], 422);
    }

    // ─── M-Pesa Callback (Daraja posts here) ─────────────
    public function mpesaCallback(Request $request)
    {
        Log::info('M-Pesa Callback received', $request->all());

        $body     = $request->input('Body.stkCallback');
        $resultCode = $body['ResultCode'] ?? 99;
        $checkoutId = $body['CheckoutRequestID'] ?? null;

        if (!$checkoutId) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $payment = Payment::where('mpesa_checkout_request_id', $checkoutId)->first();

        if (!$payment) {
            Log::warning('M-Pesa callback: payment not found', ['checkout_id' => $checkoutId]);
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        if ($resultCode == 0) {
            // Success — extract metadata
            $items = collect($body['CallbackMetadata']['Item'] ?? []);
            $receiptNumber   = $items->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;
            $transactionDate = $items->firstWhere('Name', 'TransactionDate')['Value'] ?? null;
            $phone           = $items->firstWhere('Name', 'PhoneNumber')['Value'] ?? null;

            $payment->update([
                'status'                  => 'completed',
                'mpesa_receipt_number'    => $receiptNumber,
                'mpesa_transaction_date'  => $transactionDate,
                'transaction_id'          => $receiptNumber,
                'gateway_response'        => json_encode($body),
                'paid_at'                 => now(),
            ]);

            $this->activateSubscription($payment);

            Log::info('M-Pesa payment completed', ['receipt' => $receiptNumber, 'user_id' => $payment->user_id]);

        } else {
            $payment->update([
                'status'           => 'failed',
                'failure_reason'   => $body['ResultDesc'] ?? 'Payment failed',
                'gateway_response' => json_encode($body),
            ]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    // ─── Poll M-Pesa payment status (AJAX) ───────────────
    public function mpesaStatus(Request $request)
    {
        $payment = Payment::where('user_id', auth()->id())
            ->findOrFail($request->payment_id);

        return response()->json([
            'status'  => $payment->status,
            'receipt' => $payment->mpesa_receipt_number,
            'message' => match($payment->status) {
                'completed' => 'Payment successful! Activating your plan...',
                'failed'    => 'Payment failed: ' . $payment->failure_reason,
                default     => 'Waiting for M-Pesa confirmation...',
            },
        ]);
    }

    // ─── Initiate PayPal ──────────────────────────────────
    public function paypalInitiate(Request $request)
    {
        $request->validate([
            'plan_id'       => 'required|exists:subscription_plans,id',
            'billing_cycle' => 'required|in:monthly,yearly',
        ]);

        $plan   = SubscriptionPlan::findOrFail($request->plan_id);
        $user   = auth()->user();
        $amount = $request->billing_cycle === 'yearly'
            ? $plan->price_yearly
            : $plan->price_monthly;

        $payment = Payment::create([
            'user_id'        => $user->id,
            'plan_id'        => $plan->id,
            'payment_method' => 'paypal',
            'billing_cycle'  => $request->billing_cycle,
            'amount'         => $amount,
            'currency'       => 'USD',
            'status'         => 'pending',
        ]);

        $paypal = new PayPalService();
        $result = $paypal->createOrder(
            $amount,
            'USD',
            "Smart Trader {$plan->name} Plan",
            $payment->id
        );

        if ($result['success']) {
            $payment->update(['paypal_order_id' => $result['order_id']]);

            return response()->json([
                'success'     => true,
                'approve_url' => $result['approve_url'],
                'payment_id'  => $payment->id,
            ]);
        }

        $payment->update(['status' => 'failed', 'failure_reason' => $result['message']]);
        return response()->json(['success' => false, 'message' => $result['message']], 422);
    }

    // ─── PayPal Success Redirect ──────────────────────────
    public function paypalSuccess(Request $request)
    {
        $orderId = $request->token;
        $payment = Payment::where('paypal_order_id', $orderId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $paypal = new PayPalService();
        $result = $paypal->captureOrder($orderId);

        if ($result['success']) {
            $payment->update([
                'status'          => 'completed',
                'paypal_payer_id' => $result['payer_id'],
                'paypal_capture_id'=> $result['capture_id'],
                'transaction_id'  => $result['capture_id'],
                'gateway_response'=> json_encode($result),
                'paid_at'         => now(),
            ]);

            $this->activateSubscription($payment);

            return redirect()->route('dashboard')
                ->with('success', "🎉 Payment successful! Your {$payment->plan->name} plan is now active.");
        }

        $payment->update(['status' => 'failed', 'failure_reason' => $result['message'] ?? 'Capture failed']);

        return redirect()->route('pricing')
            ->with('error', 'PayPal payment could not be completed. Please try again.');
    }

    // ─── PayPal Cancel Redirect ───────────────────────────
    public function paypalCancel(Request $request)
    {
        $orderId = $request->token;
        Payment::where('paypal_order_id', $orderId)
            ->where('user_id', auth()->id())
            ->update(['status' => 'cancelled']);

        return redirect()->route('pricing')
            ->with('info', 'PayPal payment was cancelled.');
    }

    // ─── Shared: Activate subscription after payment ──────
    private function activateSubscription(Payment $payment): void
    {
        $plan     = $payment->plan;
        $user     = $payment->user;
        $now      = now();
        $expiresAt = $payment->billing_cycle === 'yearly'
            ? $now->copy()->addYear()
            : $now->copy()->addMonth();

        // Create subscription record
        Subscription::create([
            'user_id'           => $user->id,
            'plan_id'           => $plan->id,
            'status'            => 'active',
            'billing_cycle'     => $payment->billing_cycle,
            'amount_paid'       => $payment->amount,
            'payment_method'    => $payment->payment_method,
            'payment_reference' => $payment->transaction_id ?? $payment->mpesa_receipt_number,
            'starts_at'         => $now,
            'expires_at'        => $expiresAt,
        ]);

        // Upgrade user plan
        $user->update([
            'subscription_plan'          => $plan->slug,
            'subscription_expires_at'    => $expiresAt,
            'analyses_used_this_month'   => 0,
            'analyses_reset_at'          => $now,
        ]);

        // Cancel any old active subscriptions
        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('plan_id', '!=', $plan->id)
            ->update(['status' => 'expired']);
    }
}
