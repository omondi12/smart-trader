@extends('admin.layouts.app')
@section('title', 'Subscription Plans')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-black text-white">Subscription Plans</h1>
        <p class="text-gray-500 text-sm mt-0.5">Manage pricing tiers and feature access</p>
    </div>
    <a href="{{ route('admin.plans.create') }}" class="btn-gold px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Plan
    </a>
</div>

<div class="grid md:grid-cols-3 gap-5 mb-8">
    @foreach($plans as $plan)
    <div class="card p-6 relative" style="{{ $plan->is_popular ? 'border-color:rgba(245,158,11,0.35);' : '' }}">
        @if($plan->is_popular)
            <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-1 rounded-full text-xs font-bold btn-gold whitespace-nowrap">
                ★ MOST POPULAR
            </div>
        @endif

        <!-- Header -->
        <div class="flex items-start justify-between mb-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-3 h-3 rounded-full" style="background:{{ $plan->badge_color }};"></div>
                    <span class="text-base font-black text-white">{{ $plan->name }}</span>
                </div>
                <span class="text-xs font-mono text-gray-500">{{ $plan->slug }}</span>
            </div>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $plan->is_active ? 'badge-active' : 'badge-inactive' }}">
                {{ $plan->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <!-- Pricing -->
        <div class="flex items-end gap-1 mb-1">
            <span class="text-3xl font-black" style="color:{{ $plan->badge_color }}">
                {{ $plan->price_monthly == 0 ? 'Free' : '$'.number_format($plan->price_monthly, 2) }}
            </span>
            @if($plan->price_monthly > 0)
                <span class="text-gray-500 text-sm mb-1">/mo</span>
            @endif
        </div>
        @if($plan->price_yearly > 0)
            <div class="text-xs text-gray-500 mb-4">${{ number_format($plan->price_yearly, 2) }}/yr</div>
        @else
            <div class="mb-4"></div>
        @endif

        <!-- Analyses -->
        <div class="flex items-center justify-between p-2.5 rounded-lg mb-4" style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.1);">
            <span class="text-xs text-gray-400">Analyses / month</span>
            <span class="text-sm font-mono font-bold text-amber-400">
                {{ $plan->analyses_per_month >= 999 ? '∞ Unlimited' : $plan->analyses_per_month }}
            </span>
        </div>

        <!-- Feature Toggles -->
        <div class="space-y-2 mb-5">
            @php
            $toggles = [
                ['has_smc_analysis',        'SMC Analysis'],
                ['has_journal',             'Trade Journal'],
                ['has_multi_timeframe',     'Multi-Timeframe'],
                ['has_position_calculator', 'Position Calculator'],
                ['has_priority_analysis',   'Priority Processing'],
            ];
            @endphp
            @foreach($toggles as [$field, $label])
            <div class="flex items-center justify-between text-xs">
                <span class="text-gray-500">{{ $label }}</span>
                @if($plan->$field)
                    <span class="text-emerald-400 font-bold">✓</span>
                @else
                    <span class="text-gray-700">✗</span>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Features list -->
        @if($plan->features)
        <div class="mb-5 space-y-1.5">
            @foreach($plan->features as $f)
                <div class="text-xs text-gray-400 flex items-start gap-1.5">
                    <span class="text-emerald-400 flex-shrink-0 mt-0.5">•</span>{{ $f }}
                </div>
            @endforeach
        </div>
        @endif

        <!-- Subscriber count -->
        <div class="flex items-center justify-between text-xs text-gray-600 pt-3 border-t border-white/4 mb-4">
            <span>Subscribers</span>
            <span class="font-mono font-bold text-gray-400">
                {{ \App\Models\User::where('subscription_plan', $plan->slug)->count() }} users
            </span>
        </div>

        <!-- Actions -->
        <div class="flex gap-2">
            <a href="{{ route('admin.plans.edit', $plan) }}"
               class="flex-1 py-2 rounded-lg text-xs font-bold text-center btn-gold">
                Edit Plan
            </a>
            @if(!in_array($plan->slug, ['free','trader','pro']))
            <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}"
                  onsubmit="return confirm('Delete this plan?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-3 py-2 rounded-lg text-xs text-red-400 hover:bg-red-500/10 transition-colors border border-red-500/20">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </form>
            @endif
        </div>
    </div>
    @endforeach

    <!-- Add Plan Card -->
    <a href="{{ route('admin.plans.create') }}"
       class="border-2 border-dashed rounded-xl flex flex-col items-center justify-center py-16 text-center hover:border-amber-500/40 transition-colors group"
       style="border-color:rgba(245,158,11,0.15);">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform"
             style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.2);">
            <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        </div>
        <span class="text-sm font-semibold text-gray-500 group-hover:text-amber-400 transition-colors">Add New Plan</span>
    </a>
</div>
@endsection
