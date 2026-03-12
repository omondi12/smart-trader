@extends('layouts.app')
@section('title', 'Profile')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Profile Settings</h1>
        <p class="text-sm text-gray-400 mt-0.5">Manage your account details and security</p>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl text-sm text-emerald-400 flex items-center gap-2" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">

        <!-- Left Sidebar -->
        <div class="space-y-5">

            <!-- Avatar Card -->
            <div class="card p-6 text-center">
                <div class="relative inline-block mb-4">
                    <img src="{{ auth()->user()->avatar_url }}" id="avatar-preview"
                         class="w-24 h-24 rounded-2xl object-cover mx-auto" alt="">
                    <label for="avatar-input"
                           class="absolute -bottom-2 -right-2 w-8 h-8 rounded-lg flex items-center justify-center cursor-pointer btn-gold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </label>
                </div>
                <div class="text-base font-bold text-white">{{ auth()->user()->name }}</div>
                <div class="text-xs text-gray-500 mb-3">{{ auth()->user()->email }}</div>
                <span class="text-xs font-bold capitalize px-3 py-1 rounded-full"
                      style="background:{{ auth()->user()->plan_badge_color }}18;color:{{ auth()->user()->plan_badge_color }};">
                    {{ auth()->user()->subscription_plan }} plan
                </span>

                <!-- Avatar upload form (hidden, auto-submits) -->
                <form id="avatar-form" method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="hidden">
                    @csrf
                    <input type="file" id="avatar-input" name="avatar" accept="image/*">
                </form>
            </div>

            <!-- Subscription Status -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-4">Subscription</h3>
                @if($activeSub)
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between border-b border-white/4 pb-2">
                            <span class="text-gray-500">Plan</span>
                            <span class="font-bold" style="color:{{ auth()->user()->plan_badge_color }}">{{ $activeSub->plan?->name }}</span>
                        </div>
                        <div class="flex justify-between border-b border-white/4 pb-2">
                            <span class="text-gray-500">Status</span>
                            <span class="text-emerald-400 font-bold">Active ✓</span>
                        </div>
                        <div class="flex justify-between border-b border-white/4 pb-2">
                            <span class="text-gray-500">Expires</span>
                            <span class="text-gray-300">{{ $activeSub->expires_at?->format('M d, Y') ?? 'Never' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Billing</span>
                            <span class="text-gray-300 capitalize">{{ $activeSub->billing_cycle }}</span>
                        </div>
                    </div>
                    <a href="{{ route('pricing') }}" class="block text-center text-xs text-amber-400 hover:text-amber-300 mt-4">
                        Upgrade Plan →
                    </a>
                @else
                    <p class="text-xs text-gray-500 mb-3">You are on the Free plan.</p>
                    <a href="{{ route('pricing') }}" class="btn-gold block w-full py-2.5 rounded-lg text-xs font-bold text-center">
                        Upgrade Now →
                    </a>
                @endif
            </div>

            <!-- Usage Stats -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-4">This Month</h3>
                @php
                    $used = auth()->user()->analyses_used_this_month;
                    $plan = \App\Models\SubscriptionPlan::where('slug', auth()->user()->subscription_plan)->first();
                    $limit = $plan?->analyses_per_month ?? 5;
                    $pct = $limit >= 999 ? 5 : min(100, round(($used / $limit) * 100));
                @endphp
                <div class="flex justify-between text-xs text-gray-500 mb-1.5">
                    <span>Analyses Used</span>
                    <span class="font-mono text-white">{{ $used }} / {{ $limit >= 999 ? '∞' : $limit }}</span>
                </div>
                <div class="w-full bg-gray-800 rounded-full h-2 mb-3">
                    <div class="h-2 rounded-full transition-all"
                         style="width:{{ $pct }}%;background:{{ $pct >= 80 ? '#EF4444' : '#F59E0B' }};"></div>
                </div>
                <div class="text-xs text-gray-600">Resets {{ now()->endOfMonth()->diffForHumans() }}</div>
            </div>
        </div>

        <!-- Right: Forms -->
        <div class="lg:col-span-2 space-y-5">

            <!-- Personal Info -->
            <div class="card p-6">
                <h2 class="text-base font-bold text-white mb-5 flex items-center gap-2">
                    <span class="text-amber-400">👤</span> Personal Information
                </h2>
                <form method="POST" action="{{ route('profile.info') }}">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                                   class="w-full px-4 py-3 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" readonly
                                   class="w-full px-4 py-3 rounded-xl text-sm opacity-50 cursor-not-allowed">
                            <p class="text-xs text-gray-600 mt-1">Email cannot be changed</p>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm" placeholder="+254 712 345 678">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Country</label>
                            <select name="country" class="w-full px-4 py-3 rounded-xl text-sm">
                                <option value="">— Select Country —</option>
                                @foreach(['Kenya','Uganda','Tanzania','Nigeria','Ghana','South Africa','Ethiopia','Rwanda','Zambia','Zimbabwe','United States','United Kingdom','Canada','Australia','Germany','France','Other'] as $c)
                                    <option value="{{ $c }}" {{ auth()->user()->country === $c ? 'selected' : '' }}>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @error('name')<p class="text-red-400 text-xs mb-3">{{ $message }}</p>@enderror
                    <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl text-sm font-bold">
                        Save Changes
                    </button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="card p-6">
                <h2 class="text-base font-bold text-white mb-5 flex items-center gap-2">
                    <span class="text-amber-400">🔒</span> Change Password
                </h2>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    <div class="space-y-4 mb-5">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Current Password</label>
                            <input type="password" name="current_password" required
                                   class="w-full px-4 py-3 rounded-xl text-sm">
                            @error('current_password')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">New Password</label>
                                <input type="password" name="password" required
                                       class="w-full px-4 py-3 rounded-xl text-sm">
                            </div>
                            <div>
                                <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Confirm Password</label>
                                <input type="password" name="password_confirmation" required
                                       class="w-full px-4 py-3 rounded-xl text-sm">
                            </div>
                        </div>
                    </div>
                    @error('password')<p class="text-red-400 text-xs mb-3">{{ $message }}</p>@enderror
                    <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl text-sm font-bold">
                        Update Password
                    </button>
                </form>
            </div>

            <!-- Payment History -->
            @if($recentPayments->isNotEmpty())
            <div class="card p-6">
                <h2 class="text-base font-bold text-white mb-5 flex items-center gap-2">
                    <span class="text-amber-400">💳</span> Payment History
                </h2>
                <div class="space-y-3">
                    @foreach($recentPayments as $p)
                    <div class="flex items-center justify-between p-3 rounded-xl" style="background:rgba(255,255,255,0.02);">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">{{ $p->method_icon }}</span>
                            <div>
                                <div class="text-sm font-semibold text-white">{{ $p->plan?->name }} Plan</div>
                                <div class="text-xs text-gray-500">
                                    {{ ucfirst($p->payment_method) }}
                                    @if($p->mpesa_receipt_number) • {{ $p->mpesa_receipt_number }} @endif
                                    @if($p->paypal_capture_id) • {{ Str::limit($p->paypal_capture_id, 12) }} @endif
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-bold font-mono text-white">
                                {{ $p->currency }} {{ number_format($p->amount, 2) }}
                            </div>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full"
                                  style="background:{{ $p->status_color }}15;color:{{ $p->status_color }};">
                                {{ ucfirst($p->status) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Danger Zone -->
            <div class="card p-6" style="border-color:rgba(239,68,68,0.15);">
                <h2 class="text-base font-bold text-red-400 mb-3 flex items-center gap-2">
                    ⚠️ Danger Zone
                </h2>
                <p class="text-sm text-gray-500 mb-4">Once you delete your account, all your data including analyses and journal entries will be permanently removed.</p>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-red-400 hover:bg-red-500/10 transition-colors border border-red-500/20">
                        Sign Out of All Devices
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Avatar preview + auto-submit
    document.getElementById('avatar-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            document.getElementById('avatar-preview').src = ev.target.result;
        };
        reader.readAsDataURL(file);
        document.getElementById('avatar-form').submit();
    });
</script>
@endpush
@endsection
