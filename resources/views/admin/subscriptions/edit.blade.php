@extends('admin.layouts.app')
@section('title', 'Edit Subscription')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.subscriptions.index') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors" style="border:1px solid rgba(255,255,255,0.08);">
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <div>
        <h1 class="text-xl font-black text-white">Edit Subscription</h1>
        <p class="text-xs text-gray-500">{{ $subscription->user?->name }} — {{ $subscription->plan?->name }}</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.subscriptions.update', $subscription->id) }}">
            @csrf @method('PUT')

            <div class="card p-6 space-y-5">
                <!-- User info (read-only) -->
                <div class="flex items-center gap-3 p-4 rounded-xl" style="background:rgba(245,158,11,0.04);border:1px solid rgba(245,158,11,0.1);">
                    <img src="{{ $subscription->user?->avatar_url }}" class="w-10 h-10 rounded-lg" alt="">
                    <div>
                        <div class="text-sm font-bold text-white">{{ $subscription->user?->name }}</div>
                        <div class="text-xs text-gray-500">{{ $subscription->user?->email }}</div>
                    </div>
                    <div class="ml-auto text-right">
                        <div class="text-xs text-gray-500">Current Plan</div>
                        <div class="text-sm font-bold text-amber-400">{{ $subscription->plan?->name }}</div>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Status</label>
                        <select name="status" class="w-full px-4 py-3 rounded-xl text-sm" required>
                            @foreach(['active','expired','cancelled','pending'] as $s)
                                <option value="{{ $s }}" {{ $subscription->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Billing Cycle</label>
                        <select name="billing_cycle" class="w-full px-4 py-3 rounded-xl text-sm">
                            <option value="monthly" {{ $subscription->billing_cycle == 'monthly' ? 'selected' : '' }}>Monthly</option>
                            <option value="yearly"  {{ $subscription->billing_cycle == 'yearly'  ? 'selected' : '' }}>Yearly</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Amount Paid ($)</label>
                        <input type="number" name="amount_paid" step="0.01" min="0"
                               value="{{ old('amount_paid', $subscription->amount_paid) }}"
                               class="w-full px-4 py-3 rounded-xl text-sm font-mono" required>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Payment Method</label>
                        <select name="payment_method" class="w-full px-4 py-3 rounded-xl text-sm">
                            <option value="">— Select —</option>
                            @foreach(['mpesa','card','bank_transfer','manual','paypal','crypto'] as $m)
                                <option value="{{ $m }}" {{ $subscription->payment_method == $m ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$m)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Payment Reference</label>
                    <input type="text" name="payment_reference"
                           value="{{ old('payment_reference', $subscription->payment_reference) }}"
                           class="w-full px-4 py-3 rounded-xl text-sm font-mono"
                           placeholder="e.g. MPesa code, transaction ID...">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Starts At</label>
                        <input type="datetime-local" name="starts_at"
                               value="{{ old('starts_at', $subscription->starts_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full px-4 py-3 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Expires At</label>
                        <input type="datetime-local" name="expires_at"
                               value="{{ old('expires_at', $subscription->expires_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full px-4 py-3 rounded-xl text-sm">
                    </div>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="submit" class="btn-gold flex-1 py-3.5 rounded-xl font-bold text-sm">
                        💾 Update Subscription
                    </button>
                    <a href="{{ route('admin.subscriptions.index') }}"
                       class="px-6 py-3.5 rounded-xl text-sm text-gray-400 hover:text-white border border-white/10 transition-colors">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Info Sidebar -->
    <div class="space-y-4">
        <div class="card p-5">
            <h3 class="text-sm font-bold text-white mb-3">Subscription Info</h3>
            <div class="space-y-2 text-xs">
                @foreach([
                    ['ID', '#'.$subscription->id],
                    ['Created', $subscription->created_at->format('M d, Y H:i')],
                    ['Updated', $subscription->updated_at->diffForHumans()],
                    ['Plan', $subscription->plan?->name ?? '—'],
                    ['Price', '$'.number_format($subscription->plan?->price_monthly ?? 0, 2).'/mo'],
                ] as [$l,$v])
                <div class="flex justify-between border-b border-white/4 pb-2">
                    <span class="text-gray-500">{{ $l }}</span>
                    <span class="text-gray-300 font-mono">{{ $v }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="p-4 rounded-xl text-xs text-amber-400 leading-relaxed" style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.15);">
            <strong>⚠️ Note:</strong> Setting status to <strong>active</strong> will automatically update the user's subscription plan in their account.
        </div>
    </div>
</div>
@endsection
