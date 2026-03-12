@extends('admin.layouts.app')
@section('title','Admin Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-black text-white">Admin Dashboard</h1>
    <p class="text-gray-500 text-sm mt-0.5">Platform overview & real-time stats</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
    $cards = [
        ['Total Users',     $stats['total_users'],    '+'.$stats['new_today'].' today',        '#F59E0B'],
        ['Active Users',    $stats['active_users'],   'Currently active accounts',              '#10B981'],
        ['Total Analyses',  $stats['total_analyses'], $stats['analyses_today'].' today',        '#3B82F6'],
        ['Paid Subscribers',$stats['paid_users'],     $stats['total_subs'].' active subs',      '#8B5CF6'],
    ];
    @endphp
    @foreach($cards as [$label,$val,$sub,$color])
    <div class="card p-5">
        <div class="text-2xl font-black mb-1" style="color:{{ $color }}">{{ $val }}</div>
        <div class="text-sm font-semibold text-white mb-0.5">{{ $label }}</div>
        <div class="text-xs text-gray-600">{{ $sub }}</div>
    </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-6">

    <!-- Recent Users -->
    <div class="lg:col-span-2 card p-5">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-sm font-bold text-white">Recent Users</h2>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-amber-400 hover:text-amber-300">View all →</a>
        </div>
        <div class="space-y-3">
            @foreach($recentUsers as $u)
            <div class="flex items-center gap-3">
                <img src="{{ $u->avatar_url }}" class="w-8 h-8 rounded-lg flex-shrink-0" alt="">
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-white truncate">{{ $u->name }}</div>
                    <div class="text-xs text-gray-500 truncate">{{ $u->email }}</div>
                </div>
                <div class="text-right flex-shrink-0">
                    <span class="text-xs font-bold capitalize px-2 py-0.5 rounded-full"
                          style="background:{{ $u->plan_badge_color }}18;color:{{ $u->plan_badge_color }};">
                        {{ $u->subscription_plan }}
                    </span>
                    <div class="text-xs text-gray-600 mt-0.5">{{ $u->created_at->diffForHumans() }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Plan Breakdown -->
    <div class="space-y-5">
        <div class="card p-5">
            <h3 class="text-sm font-bold text-white mb-4">Plan Breakdown</h3>
            @foreach([['free','#6B7280'],['trader','#3B82F6'],['pro','#F59E0B']] as [$plan,$color])
                @php $count = $planBreakdown[$plan] ?? 0; $total = array_sum($planBreakdown) ?: 1; @endphp
                <div class="mb-3">
                    <div class="flex justify-between text-xs mb-1">
                        <span class="capitalize font-semibold" style="color:{{ $color }}">{{ $plan }}</span>
                        <span class="text-gray-400 font-mono">{{ $count }}</span>
                    </div>
                    <div class="w-full bg-gray-800 rounded-full h-1.5">
                        <div class="h-1.5 rounded-full" style="width:{{ round(($count/$total)*100) }}%;background:{{ $color }};"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card p-5">
            <h3 class="text-sm font-bold text-white mb-4">Bias Distribution</h3>
            @foreach([['bullish','#10B981'],['bearish','#EF4444'],['ranging','#F59E0B']] as [$bias,$color])
                @php $count = $biasBreakdown[$bias] ?? 0; $total = array_sum($biasBreakdown) ?: 1; @endphp
                <div class="mb-3">
                    <div class="flex justify-between text-xs mb-1">
                        <span class="capitalize font-semibold" style="color:{{ $color }}">{{ $bias }}</span>
                        <span class="text-gray-400 font-mono">{{ $count }}</span>
                    </div>
                    <div class="w-full bg-gray-800 rounded-full h-1.5">
                        <div class="h-1.5 rounded-full" style="width:{{ round(($count/$total)*100) }}%;background:{{ $color }};"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Recent Analyses -->
<div class="card p-5">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-sm font-bold text-white">Recent Analyses</h2>
        <a href="{{ route('admin.analyses.index') }}" class="text-xs text-amber-400">View all →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-gray-600 uppercase tracking-widest border-b border-white/4">
                    <th class="text-left pb-3 pr-4">User</th>
                    <th class="text-left pb-3 pr-4">Instrument</th>
                    <th class="text-left pb-3 pr-4">TF</th>
                    <th class="text-left pb-3 pr-4">Bias</th>
                    <th class="text-left pb-3 pr-4">Confidence</th>
                    <th class="text-left pb-3">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/4">
                @foreach($recentAnalyses as $a)
                <tr class="hover:bg-white/2 transition-colors">
                    <td class="py-3 pr-4 text-xs text-gray-300">{{ Str::limit($a->user?->name, 20) }}</td>
                    <td class="py-3 pr-4 font-mono font-bold text-white text-xs">{{ $a->instrument }}</td>
                    <td class="py-3 pr-4 text-xs font-mono text-amber-400">{{ $a->timeframe }}</td>
                    <td class="py-3 pr-4">
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full badge-{{ $a->market_bias ?? 'ranging' }}">
                            {{ strtoupper($a->market_bias ?? '—') }}
                        </span>
                    </td>
                    <td class="py-3 pr-4 font-mono text-xs {{ ($a->bias_confidence ?? 0) >= 70 ? 'text-emerald-400' : 'text-amber-400' }}">
                        {{ $a->bias_confidence ? number_format($a->bias_confidence,0).'%' : '—' }}
                    </td>
                    <td class="py-3 text-xs text-gray-500">{{ $a->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
