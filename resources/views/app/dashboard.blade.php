@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">

    <!-- Welcome Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">
                Welcome back, <span class="text-gradient">{{ Str::words(auth()->user()->name, 1, '') }}</span> 👋
            </h1>
            <p class="text-gray-400 text-sm mt-1">{{ now()->format('l, F j Y') }} — {{ now()->setTimezone('Africa/Nairobi')->format('H:i') }} EAT</p>
        </div>
        <a href="{{ route('analysis.create') }}"
           class="btn-gold px-6 py-3 rounded-xl text-sm font-bold flex items-center gap-2 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            New AI Analysis
        </a>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @php
        $stats = [
            [
                'label' => 'Total Analyses',
                'value' => $totalAnalyses,
                'sub'   => $thisMonth . ' this month',
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
                'color' => '#F59E0B',
                'bg'    => 'rgba(245,158,11,0.1)',
            ],
            [
                'label' => 'Analyses Left',
                'value' => auth()->user()->remainingAnalyses() >= 9999 ? '∞' : auth()->user()->remainingAnalyses(),
                'sub'   => ucfirst(auth()->user()->subscription_plan) . ' plan',
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                'color' => '#10B981',
                'bg'    => 'rgba(16,185,129,0.1)',
            ],
            [
                'label' => 'Journal Trades',
                'value' => $totalTrades,
                'sub'   => $winRate . '% win rate',
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
                'color' => '#3B82F6',
                'bg'    => 'rgba(59,130,246,0.1)',
            ],
            [
                'label' => 'Total P&L',
                'value' => ($totalPnl >= 0 ? '+' : '') . '$' . number_format(abs($totalPnl), 2),
                'sub'   => $wins . ' wins / ' . $losses . ' losses',
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                'color' => $totalPnl >= 0 ? '#10B981' : '#EF4444',
                'bg'    => $totalPnl >= 0 ? 'rgba(16,185,129,0.1)' : 'rgba(239,68,68,0.1)',
            ],
        ];
        @endphp

        @foreach($stats as $s)
        <div class="card p-5 card-hover">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:{{ $s['bg'] }};border:1px solid {{ $s['color'] }}22;">
                    <svg class="w-5 h-5" fill="none" stroke="{{ $s['color'] }}" viewBox="0 0 24 24">{!! $s['icon'] !!}</svg>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black mb-0.5" style="color:{{ $s['color'] }}">
                {{ $s['value'] }}
            </div>
            <div class="text-sm font-semibold text-white mb-0.5">{{ $s['label'] }}</div>
            <div class="text-xs text-gray-500">{{ $s['sub'] }}</div>
        </div>
        @endforeach
    </div>

    <!-- Main Content Grid -->
    <div class="grid lg:grid-cols-3 gap-6 mb-6">

        <!-- Recent Analyses -->
        <div class="lg:col-span-2 card p-5">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <span class="text-amber-400">📊</span> Recent Analyses
                </h2>
                <a href="{{ route('analysis.index') }}" class="text-xs text-amber-400 hover:text-amber-300 font-semibold">View all →</a>
            </div>

            @if($recentAnalyses->isEmpty())
                <div class="text-center py-10">
                    <div class="text-4xl mb-3">📈</div>
                    <p class="text-gray-500 text-sm mb-4">No analyses yet</p>
                    <a href="{{ route('analysis.create') }}" class="btn-gold px-4 py-2 rounded-lg text-sm font-bold">Start Analyzing</a>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($recentAnalyses as $a)
                    <a href="{{ route('analysis.show', $a->id) }}"
                       class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/3 transition-colors group">

                        {{-- Chart Thumbnail --}}
                        <div class="w-16 h-12 rounded-lg overflow-hidden flex-shrink-0"
                             style="background:#0a0f1e;border:1px solid rgba(255,255,255,0.07);">
                            @if($a->chart_image_path)
                                <img src="{{ asset('storage/' . $a->chart_image_path) }}"
                                     alt="{{ $a->instrument }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                     loading="lazy"
                                     onerror="this.style.display='none';this.parentElement.innerHTML='<div style=\'width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;\'>📊</div>'">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xl">📊</div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-0.5 flex-wrap">
                                <span class="text-sm font-bold text-white font-mono">{{ $a->instrument }}</span>
                                <span class="text-xs font-mono px-1.5 py-0.5 rounded"
                                      style="background:rgba(245,158,11,0.08);color:#F59E0B;">
                                    {{ $a->timeframe_htf ?? $a->timeframe }}
                                </span>
                                @if($a->market_bias)
                                    <span class="text-xs font-bold px-2 py-0.5 rounded-full"
                                          style="background:{{ $a->bias_color }}18;color:{{ $a->bias_color }};">
                                        {{ strtoupper($a->market_bias) }}
                                    </span>
                                @endif
                                @if($a->best_action)
                                    @php $ac = match($a->best_action) { 'BUY' => '#10B981', 'SELL' => '#EF4444', default => '#F59E0B' }; @endphp
                                    <span class="text-xs font-black px-2 py-0.5 rounded-full"
                                          style="background:{{ $ac }}18;color:{{ $ac }};border:1px solid {{ $ac }}25;">
                                        {{ $a->best_action }}
                                    </span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-500">{{ $a->created_at->diffForHumans() }}</div>
                        </div>

                        {{-- R:R --}}
                        <div class="text-right flex-shrink-0">
                            @if($a->risk_reward_ratio)
                                <div class="text-sm font-bold font-mono text-purple-400">
                                    1:{{ number_format((float)$a->risk_reward_ratio, 1) }}
                                </div>
                                <div class="text-xs text-gray-600">R:R</div>
                            @endif
                        </div>

                        <svg class="w-4 h-4 text-gray-600 group-hover:text-amber-400 transition-colors flex-shrink-0"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="space-y-5">

            <!-- Bias Breakdown -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-amber-400">🧭</span> Bias Breakdown
                </h3>
                @if(empty($biasStats))
                    <p class="text-gray-600 text-xs text-center py-4">No data yet</p>
                @else
                    <div class="space-y-3">
                        @foreach([['bullish','#10B981'],['bearish','#EF4444'],['ranging','#F59E0B'],['neutral','#6B7280']] as [$bias,$color])
                            @if(isset($biasStats[$bias]))
                                @php $pct = $completed > 0 ? round(($biasStats[$bias] / $completed) * 100) : 0; @endphp
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="capitalize font-semibold" style="color:{{ $color }}">{{ $bias }}</span>
                                        <span class="text-gray-400 font-mono">{{ $biasStats[$bias] }} ({{ $pct }}%)</span>
                                    </div>
                                    <div class="w-full bg-gray-800 rounded-full h-1.5">
                                        <div class="h-1.5 rounded-full" style="width:{{ $pct }}%;background:{{ $color }};"></div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Top Instruments -->
            @if($instrumentStats->isNotEmpty())
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-amber-400">📌</span> Top Instruments
                </h3>
                <div class="space-y-2.5">
                    @foreach($instrumentStats as $inst)
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-mono font-semibold text-gray-300">{{ $inst->instrument }}</span>
                        <div class="flex items-center gap-2">
                            <div class="w-16 bg-gray-800 rounded-full h-1.5">
                                <div class="h-1.5 rounded-full"
                                     style="width:{{ min(100, ($inst->total / max($instrumentStats->pluck('total')->max(), 1)) * 100) }}%;background:linear-gradient(90deg,#F59E0B,#D97706);"></div>
                            </div>
                            <span class="text-xs text-gray-500 font-mono w-4 text-right">{{ $inst->total }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-4">Quick Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('analysis.create') }}"
                       class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/4 transition-colors group">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background:rgba(245,158,11,0.1);">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span class="text-sm text-gray-300 group-hover:text-white">Analyze a Chart</span>
                        <svg class="w-3.5 h-3.5 text-gray-600 group-hover:text-amber-400 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('journal.index') }}"
                       class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/4 transition-colors group">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background:rgba(59,130,246,0.1);">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <span class="text-sm text-gray-300 group-hover:text-white">Trade Journal</span>
                        <svg class="w-3.5 h-3.5 text-gray-600 group-hover:text-amber-400 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('pricing') }}"
                       class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/4 transition-colors group">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background:rgba(168,85,247,0.1);">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        </div>
                        <span class="text-sm text-gray-300 group-hover:text-white">Upgrade Plan</span>
                        <svg class="w-3.5 h-3.5 text-gray-600 group-hover:text-amber-400 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Journal -->
    @if($recentJournal->isNotEmpty())
    <div class="card p-5">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-base font-bold text-white flex items-center gap-2">
                <span class="text-blue-400">📓</span> Recent Journal Entries
            </h2>
            <a href="{{ route('journal.index') }}" class="text-xs text-amber-400 hover:text-amber-300 font-semibold">View all →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-gray-600 uppercase tracking-widest border-b border-white/4">
                        <th class="text-left pb-3 pr-4">Instrument</th>
                        <th class="text-left pb-3 pr-4">Direction</th>
                        <th class="text-left pb-3 pr-4">Entry</th>
                        <th class="text-left pb-3 pr-4">P&L</th>
                        <th class="text-left pb-3 pr-4">Outcome</th>
                        <th class="text-left pb-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/4">
                    @foreach($recentJournal as $j)
                    <tr class="hover:bg-white/2 transition-colors">
                        <td class="py-3 pr-4 font-mono font-bold text-white">{{ $j->instrument }}</td>
                        <td class="py-3 pr-4">
                            <span class="px-2 py-0.5 rounded text-xs font-bold"
                                  style="background:{{ $j->direction === 'buy' ? 'rgba(16,185,129,0.12)' : 'rgba(239,68,68,0.12)' }};
                                         color:{{ $j->direction === 'buy' ? '#10B981' : '#EF4444' }};">
                                {{ strtoupper($j->direction) }}
                            </span>
                        </td>
                        <td class="py-3 pr-4 font-mono text-gray-300">{{ number_format((float)$j->entry_price, 2) }}</td>
                        <td class="py-3 pr-4 font-mono font-bold {{ ($j->pnl ?? 0) >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                            {{ $j->pnl !== null ? (($j->pnl >= 0 ? '+' : '') . '$' . number_format(abs($j->pnl), 2)) : '—' }}
                        </td>
                        <td class="py-3 pr-4">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold"
                                  style="background:{{ $j->outcome_color }}18;color:{{ $j->outcome_color }};border:1px solid {{ $j->outcome_color }}33;">
                                {{ ucfirst($j->outcome) }}
                            </span>
                        </td>
                        <td class="py-3 text-xs text-gray-500">{{ $j->created_at->format('M d') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection
