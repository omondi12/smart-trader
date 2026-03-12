@extends('admin.layouts.app')
@section('title', 'Add Subscription')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.subscriptions.index') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors" style="border:1px solid rgba(255,255,255,0.08);">
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <div>
        <h1 class="text-xl font-black text-white">Add Subscription</h1>
        <p class="text-xs text-gray-500">Manually assign a plan to a user</p>
    </div>
</div>

<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.subscriptions.store') }}">
        @csrf
        <div class="card p-6 space-y-5">
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">User</label>
                    <select name="user_id" class="w-full px-4 py-3 rounded-xl text-sm" required>
                        <option value="">— Select user —</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Plan</label>
                    <select name="plan_id" class="w-full px-4 py-3 rounded-xl text-sm" required>
                        <option value="">— Select plan —</option>
                        @foreach($plans as $p)
                            <option value="{{ $p->id }}" {{ old('plan_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} — ${{ number_format($p->price_monthly,2) }}/mo
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Status</label>
                    <select name="status" class="w-full px-4 py-3 rounded-xl text-sm" required>
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="expired">Expired</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Billing Cycle</label>
                    <select name="billing_cycle" class="w-full px-4 py-3 rounded-xl text-sm">
                        <option value="monthly">Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Amount Paid ($)</label>
                    <input type="number" name="amount_paid" step="0.01" min="0" value="{{ old('amount_paid', 0) }}"
                           class="w-full px-4 py-3 rounded-xl text-sm font-mono" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Payment Method</label>
                    <select name="payment_method" class="w-full px-4 py-3 rounded-xl text-sm">
                        <option value="">— Select —</option>
                        @foreach(['mpesa','card','bank_transfer','manual','paypal','crypto'] as $m)
                            <option value="{{ $m }}">{{ ucfirst(str_replace('_',' ',$m)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Payment Reference</label>
                <input type="text" name="payment_reference" value="{{ old('payment_reference') }}"
                       class="w-full px-4 py-3 rounded-xl text-sm font-mono"
                       placeholder="e.g. QHJ4X2YP (M-Pesa code), TXN-ID...">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Starts At</label>
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at', now()->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-3 rounded-xl text-sm">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Expires At</label>
                    <input type="datetime-local" name="expires_at" value="{{ old('expires_at', now()->addMonth()->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-3 rounded-xl text-sm">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-gold w-full py-3.5 rounded-xl font-bold text-sm">
                    ✅ Create Subscription
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
