@extends('layouts.app')
@section('title', 'Upgrade to ' . $plan->name)

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in" x-data="checkoutPage()">

    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('pricing') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors" style="border:1px solid rgba(255,255,255,0.08);">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Upgrade to <span class="text-gradient">{{ $plan->name }}</span></h1>
            <p class="text-sm text-gray-400">Choose your preferred payment method</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8 max-w-5xl">

        <!-- Left: Payment Form -->
        <div class="lg:col-span-2 space-y-5">

            <!-- Billing Cycle Toggle -->
            <div class="card p-5">
                <h2 class="text-sm font-bold text-white mb-4">Billing Cycle</h2>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="billing_cycle" value="monthly" x-model="billingCycle" class="sr-only">
                        <div class="p-4 rounded-xl text-center transition-all"
                             :class="billingCycle === 'monthly' ? 'border-amber-500/50 bg-amber-500/08' : 'border-white/8 hover:border-white/15'"
                             style="border:1px solid;">
                            <div class="text-xs text-gray-500 mb-1">Monthly</div>
                            <div class="text-xl font-black text-white">${{ number_format($plan->price_monthly, 2) }}</div>
                            <div class="text-xs text-gray-500">/month</div>
                        </div>
                    </label>
                    @if($plan->price_yearly > 0)
                    <label class="relative cursor-pointer">
                        <input type="radio" name="billing_cycle" value="yearly" x-model="billingCycle" class="sr-only">
                        <div class="p-4 rounded-xl text-center transition-all"
                             :class="billingCycle === 'yearly' ? 'border-amber-500/50 bg-amber-500/08' : 'border-white/8 hover:border-white/15'"
                             style="border:1px solid;">
                            <div class="text-xs text-gray-500 mb-1 flex items-center justify-center gap-1">
                                Yearly
                                <span class="text-emerald-400 font-bold text-xs px-1.5 py-0.5 rounded" style="background:rgba(16,185,129,0.1);">
                                    Save {{ round((1 - ($plan->price_yearly / ($plan->price_monthly * 12))) * 100) }}%
                                </span>
                            </div>
                            <div class="text-xl font-black text-white">${{ number_format($plan->price_yearly, 2) }}</div>
                            <div class="text-xs text-gray-500">/year</div>
                        </div>
                    </label>
                    @endif
                </div>
            </div>

            <!-- Payment Method -->
            <div class="card p-5">
                <h2 class="text-sm font-bold text-white mb-4">Payment Method</h2>
                <div class="grid grid-cols-2 gap-3 mb-6">
                    <label class="cursor-pointer">
                        <input type="radio" name="method" value="mpesa" x-model="method" class="sr-only">
                        <div class="p-4 rounded-xl text-center transition-all flex flex-col items-center gap-2"
                             :class="method === 'mpesa' ? 'border-amber-500/50 bg-amber-500/08' : 'border-white/8 hover:border-white/15'"
                             style="border:1px solid;">
                            <span class="text-3xl">📱</span>
                            <div class="text-sm font-bold text-white">M-Pesa</div>
                            <div class="text-xs text-gray-500">Kenya • KES</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="method" value="paypal" x-model="method" class="sr-only">
                        <div class="p-4 rounded-xl text-center transition-all flex flex-col items-center gap-2"
                             :class="method === 'paypal' ? 'border-amber-500/50 bg-amber-500/08' : 'border-white/8 hover:border-white/15'"
                             style="border:1px solid;">
                            <span class="text-3xl">🅿️</span>
                            <div class="text-sm font-bold text-white">PayPal</div>
                            <div class="text-xs text-gray-500">International • USD</div>
                        </div>
                    </label>
                </div>

                <!-- M-Pesa Form -->
                <div x-show="method === 'mpesa'" x-transition>
                    <div class="p-4 rounded-xl mb-4" style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.15);">
                        <div class="flex items-start gap-2 text-xs text-gray-300">
                            <span class="text-emerald-400 flex-shrink-0 mt-0.5">ℹ️</span>
                            You will receive an <strong class="text-white">STK Push</strong> on your phone. Enter your M-Pesa PIN to complete payment.
                            The amount in <strong class="text-white">KES</strong> will be:
                            <strong class="text-amber-400 ml-1">
                                KES <span x-text="billingCycle === 'yearly' ? {{ round($plan->price_yearly * 130) }} : {{ round($plan->price_monthly * 130) }}"></span>
                            </strong>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">M-Pesa Phone Number</label>
                        <div class="flex">
                            <div class="px-4 py-3 rounded-l-xl text-sm font-mono text-gray-400 flex-shrink-0" style="background:#070d1a;border:1px solid rgba(245,158,11,0.12);border-right:none;">
                                +254
                            </div>
                            <input type="tel" x-model="mpesaPhone"
                                   class="flex-1 px-4 py-3 rounded-r-xl text-sm font-mono"
                                   style="border-radius:0 12px 12px 0 !important;"
                                   placeholder="7XX XXX XXX" maxlength="10">
                        </div>
                        <p class="text-xs text-gray-600 mt-1">e.g. 0712345678 or 0112345678</p>
                    </div>

                    <!-- STK Status -->
                    <div x-show="stkSent" x-transition class="mt-4 p-4 rounded-xl" style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.2);">
                        <div class="flex items-center gap-3 mb-3">
                            <div x-show="paymentStatus === 'pending'" class="w-5 h-5 border-2 border-amber-400 border-t-transparent rounded-full animate-spin flex-shrink-0"></div>
                            <div x-show="paymentStatus === 'completed'" class="text-emerald-400 text-xl">✅</div>
                            <div x-show="paymentStatus === 'failed'" class="text-red-400 text-xl">❌</div>
                            <span class="text-sm font-semibold text-white" x-text="statusMessage"></span>
                        </div>
                        <p class="text-xs text-gray-400" x-show="paymentStatus === 'pending'">
                            Check your phone for the M-Pesa prompt. This page will update automatically.
                        </p>
                    </div>

                    <button type="button" x-show="!stkSent"
                            @click="initiateMpesa()"
                            :disabled="processing || !mpesaPhone"
                            class="w-full mt-4 py-4 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-all"
                            :class="(processing || !mpesaPhone) ? 'opacity-50 cursor-not-allowed bg-gray-700 text-gray-400' : 'btn-gold'">
                        <template x-if="!processing">
                            <span>📱 Send M-Pesa STK Push</span>
                        </template>
                        <template x-if="processing">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Sending STK Push...
                            </span>
                        </template>
                    </button>
                </div>

                <!-- PayPal Form -->
                <div x-show="method === 'paypal'" x-transition>
                    <div class="p-4 rounded-xl mb-4" style="background:rgba(59,130,246,0.06);border:1px solid rgba(59,130,246,0.15);">
                        <div class="text-xs text-gray-300 flex items-start gap-2">
                            <span class="flex-shrink-0 mt-0.5">🅿️</span>
                            You will be redirected to PayPal to complete your payment securely. No PayPal account needed — you can pay with your card too.
                        </div>
                    </div>

                    <div class="p-4 rounded-xl mb-4" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.06);">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-400">Plan</span>
                            <span class="text-white font-semibold">{{ $plan->name }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-400">Billing</span>
                            <span class="text-white font-semibold capitalize" x-text="billingCycle"></span>
                        </div>
                        <div class="flex justify-between text-sm border-t border-white/6 pt-2 mt-2">
                            <span class="text-gray-400">Total (USD)</span>
                            <span class="text-xl font-black text-amber-400">
                                $<span x-text="billingCycle === 'yearly' ? '{{ number_format($plan->price_yearly,2) }}' : '{{ number_format($plan->price_monthly,2) }}'"></span>
                            </span>
                        </div>
                    </div>

                    <button type="button"
                            @click="initiatePaypal()"
                            :disabled="processing"
                            class="w-full py-4 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-all"
                            :class="processing ? 'opacity-50 cursor-not-allowed bg-gray-700 text-gray-400' : 'btn-gold'">
                        <template x-if="!processing">
                            <span>🅿️ Pay with PayPal</span>
                        </template>
                        <template x-if="processing">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Redirecting to PayPal...
                            </span>
                        </template>
                    </button>
                </div>
            </div>
        </div>

        <!-- Right: Order Summary -->
        <div>
            <div class="card p-6 sticky top-24" style="{{ $plan->is_popular ? 'border-color:rgba(245,158,11,0.3);' : '' }}">
                <h3 class="text-sm font-bold text-white mb-5">Order Summary</h3>

                <div class="flex items-center gap-3 mb-5 pb-5 border-b border-white/6">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background:{{ $plan->badge_color }}18;border:1px solid {{ $plan->badge_color }}33;">
                        <span class="text-lg">⚡</span>
                    </div>
                    <div>
                        <div class="text-base font-black text-white">{{ $plan->name }} Plan</div>
                        <div class="text-xs text-gray-500">Smart Trader AI</div>
                    </div>
                </div>

                <div class="space-y-3 mb-5 pb-5 border-b border-white/6">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Analyses</span>
                        <span class="text-white font-semibold font-mono">{{ $plan->analyses_label }}</span>
                    </div>
                    @foreach([
                        ['SMC Analysis',       $plan->has_smc_analysis],
                        ['Trade Journal',       $plan->has_journal],
                        ['Multi-Timeframe',     $plan->has_multi_timeframe],
                        ['Pos. Calculator',     $plan->has_position_calculator],
                        ['Priority Processing', $plan->has_priority_analysis],
                    ] as [$feat, $has])
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">{{ $feat }}</span>
                        <span class="{{ $has ? 'text-emerald-400' : 'text-gray-700' }}">{{ $has ? '✓' : '✗' }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="flex justify-between items-end mb-6">
                    <span class="text-gray-400 text-sm">Total</span>
                    <div class="text-right">
                        <div class="text-3xl font-black text-gradient">
                            $<span x-text="billingCycle === 'yearly' ? '{{ number_format($plan->price_yearly,2) }}' : '{{ number_format($plan->price_monthly,2) }}'"></span>
                        </div>
                        <div class="text-xs text-gray-500 capitalize" x-text="'/ ' + billingCycle"></div>
                    </div>
                </div>

                <div class="space-y-2 text-xs text-gray-600">
                    <div class="flex items-center gap-1.5"><span class="text-emerald-400">🔒</span> Secure encrypted payment</div>
                    <div class="flex items-center gap-1.5"><span class="text-emerald-400">⚡</span> Instant plan activation</div>
                    <div class="flex items-center gap-1.5"><span class="text-emerald-400">↩️</span> Cancel anytime</div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function checkoutPage() {
    return {
        method:        'mpesa',
        billingCycle:  'monthly',
        mpesaPhone:    '',
        processing:    false,
        stkSent:       false,
        paymentId:     null,
        paymentStatus: 'pending',
        statusMessage: 'Waiting for payment...',
        pollInterval:  null,

        planId: {{ $plan->id }},

        async initiateMpesa() {
            this.processing = true;
            try {
                const res = await fetch('{{ route("payment.mpesa.initiate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        plan_id:       this.planId,
                        billing_cycle: this.billingCycle,
                        phone:         this.mpesaPhone,
                    }),
                });

                const data = await res.json();

                if (data.success) {
                    this.paymentId     = data.payment_id;
                    this.stkSent       = true;
                    this.statusMessage = data.message;
                    this.startPolling();
                } else {
                    alert('❌ ' + data.message);
                }
            } catch (e) {
                alert('Something went wrong. Please try again.');
            } finally {
                this.processing = false;
            }
        },

        startPolling() {
            this.pollInterval = setInterval(async () => {
                try {
                    const res  = await fetch(`{{ route("payment.mpesa.status") }}?payment_id=${this.paymentId}`);
                    const data = await res.json();
                    this.paymentStatus = data.status;
                    this.statusMessage = data.message;

                    if (data.status === 'completed') {
                        clearInterval(this.pollInterval);
                        setTimeout(() => window.location.href = '{{ route("dashboard") }}', 1500);
                    }
                    if (data.status === 'failed') {
                        clearInterval(this.pollInterval);
                    }
                } catch (e) {}
            }, 3000);
        },

        async initiatePaypal() {
            this.processing = true;
            try {
                const res = await fetch('{{ route("payment.paypal.initiate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        plan_id:       this.planId,
                        billing_cycle: this.billingCycle,
                    }),
                });

                const data = await res.json();

                if (data.success && data.approve_url) {
                    window.location.href = data.approve_url;
                } else {
                    alert('❌ ' + data.message);
                    this.processing = false;
                }
            } catch (e) {
                alert('Something went wrong. Please try again.');
                this.processing = false;
            }
        },
    }
}
</script>
@endpush
@endsection
