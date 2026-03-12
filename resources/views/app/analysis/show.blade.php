@extends('layouts.app')
@section('title', 'Analysis — ' . $analysis->instrument)

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('analysis.index') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors" style="border:1px solid rgba(255,255,255,0.08);">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-2xl font-black text-white font-mono">{{ $analysis->instrument }}</h1>
                    <span class="text-sm font-mono px-2 py-0.5 rounded" style="background:rgba(245,158,11,0.1);color:#F59E0B;border:1px solid rgba(245,158,11,0.2);">{{ $analysis->timeframe }}</span>
                    @if($analysis->market_bias)
                        <span class="text-sm font-bold px-3 py-0.5 rounded-full badge-{{ $analysis->market_bias }}">
                            {{ $analysis->bias_icon }} {{ strtoupper($analysis->market_bias) }}
                        </span>
                    @endif
                </div>
                <p class="text-sm text-gray-500 mt-0.5">{{ $analysis->created_at->format('M d, Y — H:i') }} EAT</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('analysis.create') }}" class="btn-gold px-4 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Analysis
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl text-sm text-emerald-400 flex items-center gap-2" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Analysis complete! Here are your AI-powered insights.
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">

        <!-- LEFT: Chart + Trade Plan -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Chart Image -->
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-white">Analyzed Chart</h2>
                    <a href="{{ $analysis->chart_image_url }}" target="_blank" class="text-xs text-amber-400 hover:text-amber-300 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Full size
                    </a>
                </div>
                <img src="{{ $analysis->chart_image_url }}" alt="Analyzed chart" class="w-full rounded-xl object-contain" style="max-height:400px;background:#070d1a;">
            </div>

            <!-- Trade Plan Card -->
            @if($analysis->entry_price || $analysis->stop_loss)
            <div class="card p-6" style="border-color:rgba(245,158,11,0.15);">
                <h2 class="text-base font-bold text-white mb-5 flex items-center gap-2">
                    <span class="text-amber-400">🎯</span> AI Trade Plan
                    @if($full['trade_plan']['direction'] ?? null)
                        <span class="ml-2 text-xs font-mono px-2.5 py-1 rounded-full font-bold uppercase
                            {{ ($full['trade_plan']['direction'] ?? '') === 'buy' ? 'badge-bullish' : (($full['trade_plan']['direction'] ?? '') === 'sell' ? 'badge-bearish' : 'badge-ranging') }}">
                            {{ $full['trade_plan']['direction'] ?? 'WAIT' }}
                        </span>
                    @endif
                </h2>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                    <!-- Entry -->
                    <div class="rounded-xl p-4 text-center" style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.12);">
                        <div class="text-xs text-gray-500 mb-1.5 uppercase tracking-wide">Entry</div>
                        <div class="text-lg font-black font-mono text-amber-400">
                            {{ $analysis->entry_price ? number_format((float)$analysis->entry_price, 2) : '—' }}
                        </div>
                        @if($full['trade_plan']['entry_type'] ?? null)
                            <div class="text-xs text-gray-600 mt-1 capitalize">{{ str_replace('_',' ',$full['trade_plan']['entry_type']) }}</div>
                        @endif
                    </div>

                    <!-- Stop Loss -->
                    <div class="rounded-xl p-4 text-center" style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.12);">
                        <div class="text-xs text-gray-500 mb-1.5 uppercase tracking-wide">Stop Loss</div>
                        <div class="text-lg font-black font-mono text-red-400">
                            {{ $analysis->stop_loss ? number_format((float)$analysis->stop_loss, 2) : '—' }}
                        </div>
                    </div>

                    <!-- TP1 -->
                    <div class="rounded-xl p-4 text-center" style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.12);">
                        <div class="text-xs text-gray-500 mb-1.5 uppercase tracking-wide">TP1</div>
                        <div class="text-lg font-black font-mono text-emerald-400">
                            {{ $analysis->take_profit_1 ? number_format((float)$analysis->take_profit_1, 2) : '—' }}
                        </div>
                    </div>

                    <!-- R:R -->
                    <div class="rounded-xl p-4 text-center" style="background:rgba(168,85,247,0.06);border:1px solid rgba(168,85,247,0.12);">
                        <div class="text-xs text-gray-500 mb-1.5 uppercase tracking-wide">Risk:Reward</div>
                        <div class="text-lg font-black font-mono text-purple-400">
                            {{ $analysis->risk_reward_ratio ? '1:' . number_format((float)$analysis->risk_reward_ratio, 2) : '—' }}
                        </div>
                    </div>
                </div>

                <!-- TP2 & TP3 -->
                @if($analysis->take_profit_2 || $analysis->take_profit_3)
                <div class="grid grid-cols-2 gap-3 mb-5">
                    @if($analysis->take_profit_2)
                    <div class="rounded-xl p-3 flex items-center justify-between" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.08);">
                        <span class="text-xs text-gray-500">TP2</span>
                        <span class="text-sm font-mono font-bold text-emerald-400">{{ number_format((float)$analysis->take_profit_2, 2) }}</span>
                    </div>
                    @endif
                    @if($analysis->take_profit_3)
                    <div class="rounded-xl p-3 flex items-center justify-between" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.08);">
                        <span class="text-xs text-gray-500">TP3</span>
                        <span class="text-sm font-mono font-bold text-emerald-400">{{ number_format((float)$analysis->take_profit_3, 2) }}</span>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Entry Reasoning -->
                @if($analysis->entry_reasoning)
                <div class="p-4 rounded-xl text-sm text-gray-300 leading-relaxed" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Entry Reasoning</div>
                    {{ $analysis->entry_reasoning }}
                </div>
                @endif
            </div>
            @endif

            <!-- Trend Analysis -->
            @if($analysis->trend_analysis)
            <div class="card p-6">
                <h2 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-amber-400">📊</span> Trend Analysis
                </h2>
                <p class="text-gray-300 text-sm leading-relaxed whitespace-pre-line">{{ $analysis->trend_analysis }}</p>
            </div>
            @endif

            <!-- SMC Analysis -->
            @if($smc && is_array($smc))
            <div class="card p-6">
                <h2 class="text-base font-bold text-white mb-5 flex items-center gap-2">
                    <span class="text-amber-400">🏗️</span> Smart Money Concepts (SMC)
                </h2>
                <div class="space-y-4">
                    @php
                    $smcItems = [
                        ['market_structure', 'Market Structure', '🔄', '#3B82F6'],
                        ['order_blocks',     'Order Blocks',     '📦', '#F59E0B'],
                        ['fair_value_gaps',  'Fair Value Gaps',  '〰️', '#8B5CF6'],
                        ['liquidity_zones',  'Liquidity Zones',  '💧', '#06B6D4'],
                        ['premium_discount', 'Premium / Discount', '⚖️', '#10B981'],
                        ['inducement',       'Inducement',       '🎭', '#F97316'],
                    ];
                    @endphp
                    @foreach($smcItems as [$key, $label, $icon, $color])
                        @if(!empty($smc[$key]))
                        <div class="p-4 rounded-xl" style="background:rgba(255,255,255,0.02);border-left:3px solid {{ $color }}22;border-top:1px solid rgba(255,255,255,0.04);">
                            <div class="flex items-center gap-2 mb-2">
                                <span>{{ $icon }}</span>
                                <span class="text-xs font-bold uppercase tracking-wide" style="color:{{ $color }}">{{ $label }}</span>
                            </div>
                            <p class="text-gray-300 text-sm leading-relaxed">{{ $smc[$key] }}</p>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        <!-- RIGHT Sidebar -->
        <div class="space-y-5">

            <!-- Confidence Meter -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-4">AI Confidence</h3>
                @php $conf = (float)($analysis->bias_confidence ?? 0); @endphp
                <div class="flex items-center justify-between mb-2">
                    <span class="text-4xl font-black font-mono"
                          style="color:{{ $conf >= 70 ? '#10B981' : ($conf >= 50 ? '#F59E0B' : '#EF4444') }}">
                        {{ number_format($conf, 0) }}%
                    </span>
                    <span class="text-sm font-semibold {{ $conf >= 70 ? 'text-emerald-400' : ($conf >= 50 ? 'text-amber-400' : 'text-red-400') }}">
                        {{ $conf >= 70 ? 'High' : ($conf >= 50 ? 'Medium' : 'Low') }}
                    </span>
                </div>
                <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                    <div class="h-3 rounded-full transition-all duration-1000"
                         style="width:{{ $conf }}%;background:{{ $conf >= 70 ? 'linear-gradient(90deg,#10B981,#34D399)' : ($conf >= 50 ? 'linear-gradient(90deg,#F59E0B,#FBBF24)' : 'linear-gradient(90deg,#EF4444,#F87171)') }};"></div>
                </div>
                <p class="text-xs text-gray-600 mt-2">Based on pattern clarity and setup quality</p>
            </div>

            <!-- Key Levels -->
            @if($analysis->key_levels)
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                    <span class="text-amber-400">📍</span> Key Levels
                </h3>
                <p class="text-sm text-gray-300 leading-relaxed">{{ $analysis->key_levels }}</p>
            </div>
            @endif

            <!-- Patterns -->
            @if($analysis->pattern_detected)
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                    <span class="text-amber-400">🔍</span> Patterns Detected
                </h3>
                <p class="text-sm text-gray-300 leading-relaxed">{{ $analysis->pattern_detected }}</p>
            </div>
            @endif

            <!-- Risk Warning -->
            @if(!empty($full['risk_warning']))
            <div class="p-4 rounded-xl" style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.15);">
                <div class="flex items-start gap-2">
                    <span class="text-red-400 text-lg flex-shrink-0">⚠️</span>
                    <div>
                        <div class="text-xs font-bold text-red-400 uppercase tracking-wide mb-1">Risk Warning</div>
                        <p class="text-xs text-gray-400 leading-relaxed">{{ $full['risk_warning'] }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Summary -->
            @if(!empty($full['summary']))
            <div class="card p-5" style="background:linear-gradient(135deg,rgba(245,158,11,0.05),rgba(245,158,11,0.02));">
                <h3 class="text-sm font-bold text-amber-400 mb-3">📋 Executive Summary</h3>
                <p class="text-sm text-gray-300 leading-relaxed">{{ $full['summary'] }}</p>
            </div>
            @endif

            <!-- Meta -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-3">Analysis Details</h3>
                <div class="space-y-2 text-xs">
                    @foreach([
                        ['Instrument', $analysis->instrument],
                        ['Type', ucfirst($analysis->instrument_type)],
                        ['Timeframe', $analysis->timeframe],
                        ['HTF Bias', $analysis->htf_bias ?? '—'],
                        ['AI Tokens', number_format($analysis->ai_tokens_used)],
                        ['Analyzed', $analysis->created_at->diffForHumans()],
                    ] as [$label, $val])
                    <div class="flex justify-between items-center py-1.5 border-b border-white/4">
                        <span class="text-gray-500">{{ $label }}</span>
                        <span class="text-gray-300 font-semibold font-mono">{{ $val }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Disclaimer -->
            <p class="text-xs text-gray-700 text-center leading-relaxed px-2">
                AI analysis is for educational purposes only. Always apply your own risk management. Past performance does not guarantee future results.
            </p>
        </div>
    </div>
</div>
@endsection
