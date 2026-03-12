@extends('layouts.app')
@section('title','Pricing')
@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-black text-white mb-3">Choose Your Plan</h1>
        <p class="text-gray-400">Upgrade anytime. Cancel anytime. Instant activation.</p>
    </div>

    @if(session('success'))
        <div class="max-w-lg mx-auto mb-6 p-4 rounded-xl text-sm text-emerald-400 flex items-center gap-2" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="grid md:grid-cols-3 gap-6 max-w-5xl mx-auto">
        @foreach($plans as $plan)
        <div class="card p-7 relative transition-all duration-300 hover:-translate-y-1"
             style="{{ $plan->is_popular ? 'border-color:rgba(245,158,11,0.4);background:linear-gradient(135deg,#0d1426,#111827);' : '' }}">
            @if($plan->is_popular)
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full text-xs font-bold btn-gold whitespace-nowrap">MOST POPULAR</div>
            @endif

            <div class="text-xs font-bold uppercase tracking-widest mb-2" style="color:{{ $plan->badge_color }}">{{ $plan->name }}</div>
            <div class="flex items-end gap-1 mb-1">
                <span class="text-4xl font-black text-white">{{ $plan->display_price }}</span>
                @if($plan->price_monthly > 0)<span class="text-gray-500 text-sm mb-1">/month</span>@endif
            </div>
            @if($plan->price_yearly > 0)
                <div class="text-xs text-emerald-400 mb-1">or ${{ number_format($plan->price_yearly,2) }}/year (save {{ round((1-($plan->price_yearly/($plan->price_monthly*12)))*100) }}%)</div>
            @endif
            <div class="text-xs font-mono mb-5" style="color:{{ $plan->badge_color }}">{{ $plan->analyses_label }}</div>

            <div class="space-y-2.5 mb-8">
                @foreach($plan->features ?? [] as $f)
                    <div class="flex items-start gap-2 text-sm text-gray-300">
                        <span class="text-emerald-400 flex-shrink-0 mt-0.5">✓</span> {{ $f }}
                    </div>
                @endforeach
            </div>

            @if(auth()->user()->subscription_plan === $plan->slug)
                <div class="w-full py-3 rounded-xl text-sm font-bold text-center text-amber-400 border border-amber-500/30 cursor-default">
                    ✓ Current Plan
                </div>
            @elseif($plan->price_monthly == 0)
                <div class="w-full py-3 rounded-xl text-sm font-bold text-center text-gray-500 border border-white/10 cursor-default">
                    Free Plan
                </div>
            @else
                <a href="{{ route('payment.checkout', $plan->slug) }}"
                   class="block w-full py-3 rounded-xl text-sm font-bold text-center transition-all {{ $plan->is_popular ? 'btn-gold' : 'btn-outline-gold' }}">
                    Upgrade to {{ $plan->name }} →
                </a>
            @endif
        </div>
        @endforeach
    </div>

    <!-- Payment methods notice -->
    <div class="text-center mt-10 flex items-center justify-center gap-6 text-xs text-gray-600">
        <span class="flex items-center gap-1.5">📱 M-Pesa STK Push</span>
        <span class="flex items-center gap-1.5">🅿️ PayPal</span>
        <span class="flex items-center gap-1.5">💳 Card via PayPal</span>
        <span class="flex items-center gap-1.5">🔒 Secured & encrypted</span>
    </div>
</div>
@endsection
