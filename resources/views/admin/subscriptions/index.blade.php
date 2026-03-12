@extends('admin.layouts.app')
@section('title', 'Subscriptions')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-black text-white">Subscriptions</h1>
        <p class="text-gray-500 text-sm mt-0.5">Manage all user subscription records</p>
    </div>
    <a href="{{ route('admin.subscriptions.create') }}" class="btn-gold px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Subscription
    </a>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['Total',   $stats['total'],                                        '#F59E0B'],
        ['Active',  $stats['active'],                                       '#10B981'],
        ['Expired', $stats['expired'],                                      '#EF4444'],
        ['Revenue', '$'.number_format($stats['revenue'],2),                 '#8B5CF6'],
    ] as [$label,$val,$color])
    <div class="card p-4">
        <div class="text-2xl font-black font-mono mb-1" style="color:{{ $color }}">{{ $val }}</div>
        <div class="text-xs text-gray-500">{{ $label }}</div>
    </div>
    @endforeach
</div>

<!-- Filters -->
<form method="GET" class="card p-4 mb-6 flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Search user name or email..."
           class="px-3 py-2 rounded-lg text-sm flex-1 min-w-48">
    <select name="status" class="px-3 py-2 rounded-lg text-sm">
        <option value="">All Status</option>
        @foreach(['active','expired','cancelled','pending'] as $s)
            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <select name="plan" class="px-3 py-2 rounded-lg text-sm">
        <option value="">All Plans</option>
        @foreach($plans as $p)
            <option value="{{ $p->slug }}" {{ request('plan') == $p->slug ? 'selected' : '' }}>{{ $p->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-gold px-4 py-2 rounded-lg text-sm font-bold">Filter</button>
    @if(request()->hasAny(['search','status','plan']))
        <a href="{{ route('admin.subscriptions.index') }}" class="px-4 py-2 rounded-lg text-sm text-gray-400 hover:text-white border border-white/10">Clear</a>
    @endif
</form>

<!-- Table -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-gray-600 uppercase tracking-widest border-b border-white/4">
                    <th class="text-left px-5 py-4">User</th>
                    <th class="text-left px-4 py-4">Plan</th>
                    <th class="text-left px-4 py-4">Billing</th>
                    <th class="text-left px-4 py-4">Amount</th>
                    <th class="text-left px-4 py-4">Status</th>
                    <th class="text-left px-4 py-4">Expires</th>
                    <th class="text-left px-4 py-4">Method</th>
                    <th class="px-4 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/4">
                @forelse($subscriptions as $sub)
                <tr class="hover:bg-white/2 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-2">
                            <img src="{{ $sub->user?->avatar_url }}" class="w-7 h-7 rounded-lg flex-shrink-0" alt="">
                            <div>
                                <div class="text-sm font-semibold text-white leading-tight">{{ Str::limit($sub->user?->name, 20) }}</div>
                                <div class="text-xs text-gray-500 truncate max-w-32">{{ $sub->user?->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5">
                        @if($sub->plan)
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full capitalize"
                                  style="background:{{ $sub->plan->badge_color }}18;color:{{ $sub->plan->badge_color }};">
                                {{ $sub->plan->name }}
                            </span>
                        @else
                            <span class="text-gray-600 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-xs font-mono capitalize text-gray-400">{{ $sub->billing_cycle }}</td>
                    <td class="px-4 py-3.5 font-mono text-sm font-bold text-emerald-400">
                        ${{ number_format($sub->amount_paid, 2) }}
                    </td>
                    <td class="px-4 py-3.5">
                        @php
                        $statusColors = ['active'=>'badge-active','expired'=>'badge-inactive','cancelled'=>'badge-inactive','pending'=>'badge-ranging'];
                        @endphp
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $statusColors[$sub->status] ?? '' }}">
                            {{ ucfirst($sub->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-400 whitespace-nowrap">
                        {{ $sub->expires_at ? $sub->expires_at->format('M d, Y') : '—' }}
                        @if($sub->expires_at && $sub->expires_at->isPast() && $sub->status === 'active')
                            <span class="text-red-400 ml-1">(Expired)</span>
                        @elseif($sub->expires_at && $sub->expires_at->isFuture())
                            <div class="text-xs text-gray-600">{{ $sub->expires_at->diffForHumans() }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-400 capitalize">
                        {{ $sub->payment_method ?? '—' }}
                    </td>
                    <td class="px-4 py-3.5">
                        <a href="{{ route('admin.subscriptions.edit', $sub->id) }}"
                           class="text-xs text-amber-400 hover:text-amber-300 font-semibold">Edit →</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-5 py-16 text-center text-gray-600">
                        <div class="text-4xl mb-3">💳</div>
                        No subscriptions found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $subscriptions->links() }}</div>
@endsection
