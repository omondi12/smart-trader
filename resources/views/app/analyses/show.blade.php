@extends('layouts.app')
@section('title', $analysis->instrument . ' Analysis')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in" x-data="{ tab: 'recommendation' }">

    <!-- Header -->
    <div class="flex flex-wrap items-center gap-3 mb-6">
        <a href="{{ route('analysis.index') }}"
           class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors"
           style="border:1px solid rgba(255,255,255,0.08);">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white font-mono">{{ $analysis->instrument }}</h1>
            <p class="text-xs text-gray-500">{{ $analysis->created_at->format('M d, Y H:i') }} EAT</p>
        </div>

        <!-- Bias -->
        <span class="px-3 py-1.5 rounded-full text-sm font-bold capitalize"
              style="background:{{ $analysis->bias_color }}18;color:{{ $analysis->bias_color }};border:1px solid {{ $analysis->bias_color }}33;">
            {{ $analysis->market_bias ?? '—' }}
        </span>

        <!-- Grade -->
        @if($analysis->ai_trade_grade)
        <span class="px-3 py-1.5 rounded-full text-sm font-black"
              style="background:{{ $analysis->grade_color }}18;color:{{ $analysis->grade_color }};border:1px solid {{ $analysis->grade_color }}33;">
            Grade: {{ $analysis->ai_trade_grade }}
        </span>
        @endif

        <!-- Session Badge -->
        @if($analysis->current_session)
        <span class="px-3 py-1.5 rounded-full text-xs font-bold"
              style="background:rgba(59,130,246,0.12);color:#60A5FA;border:1px solid rgba(59,130,246,0.25);">
            🕐 {{ $analysis->current_session }}
        </span>
        @endif

        @if($analysis->status === 'failed')
        <span class="px-3 py-1.5 rounded-full text-sm font-bold text-red-400"
              style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);">
            ❌ Failed
        </span>
        @endif
    </div>

    @if(session('error'))
    <div class="mb-5 p-4 rounded-xl text-sm text-red-400"
         style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
        ❌ {{ session('error') }}
        @if($analysis->raw_ai_response)
        <details class="mt-2">
            <summary class="cursor-pointer text-xs text-gray-500">View raw error</summary>
            <pre class="text-xs text-gray-600 mt-2 overflow-auto max-h-32">{{ $analysis->raw_ai_response }}</pre>
        </details>
        @endif
    </div>
    @endif

    @if($analysis->status === 'failed')
    <div class="card p-10 text-center">
        <div class="text-5xl mb-3">❌</div>
        <h3 class="text-lg font-bold text-white mb-2">Analysis Failed</h3>
        <p class="text-gray-400 text-sm mb-5">{{ $analysis->raw_ai_response }}</p>
        <a href="{{ route('analysis.create') }}" class="btn-gold px-6 py-2.5 rounded-xl font-bold text-sm">
            Try Again →
        </a>
    </div>
    @else

    <!-- Charts Row -->
    <div class="grid {{ $analysis->chart_image_mtf ? ($analysis->chart_image_ltf ? 'lg:grid-cols-3' : 'lg:grid-cols-2') : 'lg:grid-cols-1' }} gap-4 mb-6">
        @foreach([
            [$analysis->chart_url,     $analysis->timeframe_htf ?? $analysis->timeframe, 'HTF', '#EF4444'],
            [$analysis->chart_mtf_url, $analysis->timeframe_mtf,                         'MTF', '#F59E0B'],
            [$analysis->chart_ltf_url, $analysis->timeframe_ltf,                         'LTF', '#10B981'],
        ] as [$url, $tf, $label, $color])
        @if($url)
        <div class="card p-3">
            <div class="flex items-center justify-between mb-2 px-1">
                <span class="text-xs font-bold uppercase tracking-widest" style="color:{{ $color }}">{{ $label }}</span>
                <span class="text-xs font-mono text-gray-400">{{ $tf }}</span>
            </div>
            <img src="{{ $url }}" class="w-full rounded-lg object-contain max-h-64" alt="{{ $label }}">
        </div>
        @endif
        @endforeach
    </div>

    <!-- ── Tab Nav ──────────────────────────────────────────────────────────── -->
    <div class="flex gap-1 mb-6 p-1 rounded-xl w-fit" style="background:rgba(255,255,255,0.04);">
        @foreach([
            ['recommendation', '🎯', 'Best Setup'],
            ['structure',      '🏗️', 'Structure'],
            ['ai_advisor',     '🧠', 'AI Advisor'],
            ['levels',         '🔑', 'Levels'],
        ] as [$tabKey, $icon, $tabLabel])
        @php
            $locked = ($tabKey === 'ai_advisor' && $plan === 'free');
        @endphp
        <button @click="{{ $locked ? '' : "tab = '{$tabKey}'" }}"
                class="px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 relative"
                :class="tab === '{{ $tabKey }}'
                    ? 'text-amber-400 bg-amber-500/10'
                    : '{{ $locked ? 'text-gray-700 cursor-not-allowed' : 'text-gray-400 hover:text-gray-200' }}'">
            <span>{{ $icon }}</span>
            <span>{{ $tabLabel }}</span>
            @if($locked)
                <span class="ml-1 text-xs">🔒</span>
            @endif
        </button>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        <!-- ── MAIN CONTENT AREA ──────────────────────────────────────────── -->
        <div class="lg:col-span-2 space-y-5">

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB: RECOMMENDATION                                           -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            <div x-show="tab === 'recommendation'" x-transition>

                <!-- BIG ACTION CARD -->
                @php
                    $action    = $analysis->best_action ?? 'WAIT';
                    $actColor  = match($action) {
                        'BUY'  => '#10B981',
                        'SELL' => '#EF4444',
                        default => '#F59E0B',
                    };
                    $actBg = match($action) {
                        'BUY'  => 'rgba(16,185,129,0.08)',
                        'SELL' => 'rgba(239,68,68,0.08)',
                        default => 'rgba(245,158,11,0.08)',
                    };
                @endphp
                <div class="card p-6 text-center" style="border:2px solid {{ $actColor }}33;background:{{ $actBg }};">
                    <div class="text-xs font-bold uppercase tracking-widest mb-2" style="color:{{ $actColor }}">
                        AI Recommendation
                    </div>
                    <div class="text-6xl font-black mb-3" style="color:{{ $actColor }}">
                        @if($action === 'BUY') 📈 BUY
                        @elseif($action === 'SELL') 📉 SELL
                        @else ⏳ WAIT
                        @endif
                    </div>
                    @if($analysis->best_action_confidence)
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="w-48 bg-gray-800 rounded-full h-3 overflow-hidden">
                            <div class="h-3 rounded-full transition-all"
                                 style="width:{{ $analysis->best_action_confidence }}%;background:{{ $actColor }};"></div>
                        </div>
                        <span class="text-sm font-bold font-mono" style="color:{{ $actColor }}">
                            {{ $analysis->best_action_confidence }}% confidence
                        </span>
                    </div>
                    @endif
                    @if($analysis->best_setup_summary)
                    <p class="text-sm text-gray-300 leading-relaxed max-w-xl mx-auto">
                        {{ $analysis->best_setup_summary }}
                    </p>
                    @endif
                </div>

                <!-- Session Status -->
                @if($analysis->current_session || $analysis->session_advice)
                <div class="card p-5" style="border-left:3px solid #3B82F6;">
                    <h3 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                        🕐 Session Status
                        @if($analysis->current_session)
                        <span class="px-2 py-0.5 rounded text-xs font-bold"
                              style="background:rgba(59,130,246,0.12);color:#60A5FA;">
                            {{ $analysis->current_session }}
                        </span>
                        @endif
                    </h3>
                    @if($analysis->session_advice)
                    <p class="text-sm text-gray-300 leading-relaxed">{{ $analysis->session_advice }}</p>
                    @endif
                </div>
                @endif

                <!-- Entry Blueprint -->
                @if($analysis->best_entry || $analysis->best_sl || $analysis->best_tp)
                <div class="card p-5">
                    <h3 class="text-sm font-bold text-white mb-4">📐 Entry Blueprint</h3>
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <div class="p-4 rounded-xl text-center"
                             style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.2);">
                            <div class="text-xs text-gray-500 mb-1">Enter at</div>
                            <div class="text-xl font-black font-mono text-amber-400">
                                {{ $analysis->best_entry ?? '—' }}
                            </div>
                        </div>
                        <div class="p-4 rounded-xl text-center"
                             style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.2);">
                            <div class="text-xs text-gray-500 mb-1">Stop Loss</div>
                            <div class="text-xl font-black font-mono text-red-400">
                                {{ $analysis->best_sl ?? '—' }}
                            </div>
                        </div>
                        <div class="p-4 rounded-xl text-center"
                             style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.2);">
                            <div class="text-xs text-gray-500 mb-1">Take Profit</div>
                            <div class="text-xl font-black font-mono text-emerald-400">
                                {{ $analysis->best_tp ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <!-- Pip Target Range -->
                    @if($analysis->pip_target_min || $analysis->pip_target_max)
                    <div class="flex items-center justify-between p-3 rounded-xl"
                         style="background:rgba(139,92,246,0.06);border:1px solid rgba(139,92,246,0.15);">
                        <span class="text-xs text-gray-400">Pip Target Range</span>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-500">Min:</span>
                            <span class="font-mono font-bold text-purple-400">{{ $analysis->pip_target_min }}</span>
                            <span class="text-gray-600">→</span>
                            <span class="text-xs text-gray-500">Target:</span>
                            <span class="font-mono font-bold text-purple-400">{{ $analysis->pip_target_max }}</span>
                            <span class="text-xs text-gray-600">pips</span>
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Trade Plan -->
                @if($analysis->trade_plan)
                <div class="card p-5" style="border:1px solid rgba(16,185,129,0.15);">
                    <h3 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg flex items-center justify-center text-sm"
                              style="background:rgba(16,185,129,0.15);">📋</span>
                        Step-by-Step Trade Plan
                    </h3>
                    <p class="text-sm text-gray-300 leading-relaxed whitespace-pre-line">{{ $analysis->trade_plan }}</p>
                </div>
                @endif

                <!-- Log to Journal CTA -->
                <a href="{{ route('journal.create', ['analysis_id' => $analysis->id]) }}"
                   class="flex items-center justify-center gap-2 w-full py-3.5 rounded-xl font-bold text-sm btn-gold">
                    📓 Log This Trade to Journal →
                </a>
            </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB: STRUCTURE                                                -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            <div x-show="tab === 'structure'" x-transition class="space-y-5">

                <!-- Summary -->
                @if($analysis->summary)
                <div class="card p-5" style="border-left:3px solid #F59E0B;">
                    <h2 class="text-sm font-bold text-amber-400 mb-2">📋 Executive Summary</h2>
                    <p class="text-sm text-gray-300 leading-relaxed">{{ $analysis->summary }}</p>
                </div>
                @endif

                <!-- Market Structure -->
                @if($analysis->market_structure)
                @php $ms = $analysis->market_structure; @endphp
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-4">🏗️ Market Structure</h2>
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        @foreach([
                            ['HTF', $ms['htf_trend'] ?? null, '#EF4444'],
                            ['MTF', $ms['mtf_trend'] ?? null, '#F59E0B'],
                            ['LTF', $ms['ltf_trend'] ?? null, '#10B981'],
                        ] as [$tfLabel, $trend, $col])
                        @if($trend)
                        <div class="p-3 rounded-xl text-center" style="background:rgba(255,255,255,0.02);">
                            <div class="text-xs mb-1 font-bold" style="color:{{ $col }}">{{ $tfLabel }}</div>
                            <div class="text-sm font-bold capitalize"
                                 style="color:{{ $trend === 'bullish' ? '#10B981' : ($trend === 'bearish' ? '#EF4444' : '#F59E0B') }}">
                                {{ $trend }}
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    <div class="flex flex-wrap gap-2 mb-3">
                        @if($ms['bos_detected'] ?? false)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                                  style="background:rgba(59,130,246,0.15);color:#3B82F6;">BOS Detected</span>
                        @endif
                        @if($ms['choch_detected'] ?? false)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                                  style="background:rgba(139,92,246,0.15);color:#8B5CF6;">CHoCH Detected</span>
                        @endif
                        @if($ms['current_phase'] ?? null)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold capitalize"
                                  style="background:rgba(245,158,11,0.15);color:#F59E0B;">{{ $ms['current_phase'] }}</span>
                        @endif
                    </div>
                    @if($ms['notes'] ?? null)
                        <p class="text-xs text-gray-400 leading-relaxed">{{ $ms['notes'] }}</p>
                    @endif
                </div>
                @endif

                <!-- Order Blocks -->
                @if(!empty($analysis->order_blocks))
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-4">📦 Order Blocks</h2>
                    <div class="space-y-2">
                        @foreach($analysis->order_blocks as $ob)
                        <div class="flex items-start justify-between p-3 rounded-xl"
                             style="background:rgba(255,255,255,0.02);">
                            <div class="flex items-center gap-2 flex-1">
                                <span class="w-2 h-2 rounded-full flex-shrink-0 mt-1"
                                      style="background:{{ ($ob['type'] ?? '') === 'bullish' ? '#10B981' : '#EF4444' }};"></span>
                                <div>
                                    <span class="text-xs font-bold capitalize"
                                          style="color:{{ ($ob['type'] ?? '') === 'bullish' ? '#10B981' : '#EF4444' }}">
                                        {{ $ob['type'] ?? '' }}
                                    </span>
                                    <span class="text-xs text-gray-500 ml-2">{{ $ob['timeframe'] ?? '' }}</span>
                                    <span class="text-xs font-mono font-bold text-white ml-2">{{ $ob['price_zone'] ?? '' }}</span>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $ob['notes'] ?? '' }}</p>
                                </div>
                            </div>
                            <span class="text-xs px-2 py-0.5 rounded-full ml-2 flex-shrink-0"
                                  style="background:rgba(245,158,11,0.1);color:#F59E0B;">
                                {{ $ob['strength'] ?? '' }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- FVGs -->
                @if(!empty($analysis->fair_value_gaps))
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-4">〰️ Fair Value Gaps</h2>
                    <div class="space-y-2">
                        @foreach($analysis->fair_value_gaps as $fvg)
                        <div class="flex items-center gap-3 p-3 rounded-xl"
                             style="background:rgba(255,255,255,0.02);">
                            <span class="w-2 h-2 rounded-full flex-shrink-0"
                                  style="background:{{ ($fvg['type'] ?? '') === 'bullish' ? '#10B981' : '#EF4444' }};"></span>
                            <span class="text-xs font-bold capitalize"
                                  style="color:{{ ($fvg['type'] ?? '') === 'bullish' ? '#10B981' : '#EF4444' }}">
                                {{ $fvg['type'] ?? '' }}
                            </span>
                            <span class="text-xs font-mono text-white">{{ $fvg['range'] ?? '' }}</span>
                            <span class="text-xs text-gray-500">{{ $fvg['timeframe'] ?? '' }}</span>
                            <span class="text-xs ml-auto {{ ($fvg['filled'] ?? false) ? 'text-gray-600' : 'text-emerald-400' }}">
                                {{ ($fvg['filled'] ?? false) ? 'Filled' : 'Unfilled' }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Chart Patterns -->
                @if(!empty($analysis->chart_patterns))
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-4">📐 Chart Patterns</h2>
                    <div class="space-y-2">
                        @foreach($analysis->chart_patterns as $cp)
                        <div class="flex items-start gap-3 p-3 rounded-xl"
                             style="background:rgba(255,255,255,0.02);">
                            <span class="w-2 h-2 rounded-full flex-shrink-0 mt-1.5"
                                  style="background:{{ ($cp['direction'] ?? '') === 'bullish' ? '#10B981' : '#EF4444' }};"></span>
                            <div>
                                <span class="text-xs font-bold text-white">{{ $cp['pattern'] ?? '' }}</span>
                                <span class="text-xs ml-2 capitalize"
                                      style="color:{{ ($cp['direction'] ?? '') === 'bullish' ? '#10B981' : '#EF4444' }}">
                                    {{ $cp['direction'] ?? '' }}
                                </span>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $cp['description'] ?? '' }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB: AI ADVISOR (PAID ONLY)                                  -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            <div x-show="tab === 'ai_advisor'" x-transition class="space-y-5">

                @if($plan === 'free')
                <!-- Upgrade Gate -->
                <div class="card p-12 text-center">
                    <div class="text-5xl mb-4">🔒</div>
                    <h3 class="text-xl font-bold text-white mb-2">AI Advisor — Paid Feature</h3>
                    <p class="text-gray-400 text-sm mb-2">Full AI reasoning, trade advice, and mistake analysis</p>
                    <p class="text-gray-500 text-xs mb-6">Upgrade to Trader or Pro plan to unlock</p>
                    <a href="{{ route('pricing') }}" class="btn-gold px-8 py-3 rounded-xl font-bold inline-block">
                        Upgrade to Unlock →
                    </a>
                </div>
                @else

                <!-- AI Reasoning -->
                @if($analysis->ai_reasoning)
                <div class="card p-6"
                     style="border:1px solid rgba(139,92,246,0.2);background:linear-gradient(135deg,rgba(139,92,246,0.04),transparent);">
                    <h2 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center"
                              style="background:rgba(139,92,246,0.15);">🧠</span>
                        AI Reasoning
                        <span class="text-xs text-purple-400 font-normal">— Why this analysis</span>
                    </h2>
                    <p class="text-sm text-gray-300 leading-relaxed whitespace-pre-line">
                        {{ $analysis->ai_reasoning }}
                    </p>
                </div>
                @endif

                <!-- AI Advice -->
                @if($analysis->ai_advice)
                <div class="card p-6"
                     style="border:1px solid rgba(59,130,246,0.2);background:linear-gradient(135deg,rgba(59,130,246,0.04),transparent);">
                    <h2 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center"
                              style="background:rgba(59,130,246,0.15);">💡</span>
                        AI Trade Advice
                        <span class="text-xs text-blue-400 font-normal">— How to execute</span>
                    </h2>
                    <p class="text-sm text-gray-300 leading-relaxed whitespace-pre-line">
                        {{ $analysis->ai_advice }}
                    </p>
                </div>
                @endif

                <!-- Mistakes to Avoid -->
                @if($analysis->ai_mistakes_to_avoid)
                <div class="card p-6"
                     style="border:1px solid rgba(239,68,68,0.2);background:linear-gradient(135deg,rgba(239,68,68,0.04),transparent);">
                    <h2 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center"
                              style="background:rgba(239,68,68,0.15);">⚠️</span>
                        Mistakes to Avoid
                        <span class="text-xs text-red-400 font-normal">— Common pitfalls</span>
                    </h2>
                    <p class="text-sm text-gray-300 leading-relaxed whitespace-pre-line">
                        {{ $analysis->ai_mistakes_to_avoid }}
                    </p>
                </div>
                @endif

                @endif
            </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB: LEVELS                                                   -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            <div x-show="tab === 'levels'" x-transition class="space-y-5">

                @if($analysis->key_levels)
                @php $kl = $analysis->key_levels; @endphp
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-4">🔑 Key Levels</h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @if(!empty($kl['strong_resistance']))
                        <div>
                            <div class="text-xs font-bold text-red-400 uppercase tracking-widest mb-2">Resistance</div>
                            @foreach($kl['strong_resistance'] as $r)
                                <div class="font-mono text-red-400 px-3 py-2 rounded-lg mb-1.5 text-sm font-bold"
                                     style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.1);">
                                    {{ $r }}
                                </div>
                            @endforeach
                        </div>
                        @endif
                        @if(!empty($kl['strong_support']))
                        <div>
                            <div class="text-xs font-bold text-emerald-400 uppercase tracking-widest mb-2">Support</div>
                            @foreach($kl['strong_support'] as $s)
                                <div class="font-mono text-emerald-400 px-3 py-2 rounded-lg mb-1.5 text-sm font-bold"
                                     style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.1);">
                                    {{ $s }}
                                </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    <div class="grid grid-cols-2 gap-3 mt-4">
                        @if($kl['weekly_high'] ?? null)
                        <div class="p-3 rounded-xl text-center" style="background:rgba(239,68,68,0.04);border:1px solid rgba(239,68,68,0.1);">
                            <div class="text-xs text-gray-500 mb-1">Weekly High</div>
                            <div class="font-mono font-bold text-red-400">{{ $kl['weekly_high'] }}</div>
                        </div>
                        @endif
                        @if($kl['weekly_low'] ?? null)
                        <div class="p-3 rounded-xl text-center" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);">
                            <div class="text-xs text-gray-500 mb-1">Weekly Low</div>
                            <div class="font-mono font-bold text-emerald-400">{{ $kl['weekly_low'] }}</div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Liquidity -->
                @if(!empty($analysis->liquidity_levels))
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-4">💧 Liquidity Levels</h2>
                    <div class="space-y-2">
                        @foreach($analysis->liquidity_levels as $liq)
                        <div class="flex items-center justify-between p-3 rounded-xl"
                             style="background:rgba(255,255,255,0.02);">
                            <div>
                                <span class="text-sm font-bold text-blue-400">{{ $liq['type'] ?? '' }}</span>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $liq['description'] ?? '' }}</p>
                            </div>
                            <span class="font-mono font-bold text-white text-sm">{{ $liq['price'] ?? '' }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

        </div>

        <!-- ── RIGHT SIDEBAR ─────────────────────────────────────────────── -->
        <div class="space-y-4">

            <!-- Trade Levels -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-4">🎯 Trade Levels</h3>
                <div class="space-y-2">
                    @foreach([
                        ['Entry',     $analysis->entry_price,   '#F59E0B'],
                        ['Stop Loss', $analysis->stop_loss,     '#EF4444'],
                        ['TP1',       $analysis->take_profit_1, '#10B981'],
                        ['TP2',       $analysis->take_profit_2, '#059669'],
                    ] as [$lbl, $val, $col])
                    @if($val)
                    <div class="flex items-center justify-between p-2.5 rounded-lg"
                         style="background:{{ $col }}08;border:1px solid {{ $col }}20;">
                        <span class="text-xs text-gray-400">{{ $lbl }}</span>
                        <span class="text-sm font-bold font-mono" style="color:{{ $col }}">{{ $val }}</span>
                    </div>
                    @endif
                    @endforeach
                    @if($analysis->risk_reward_ratio)
                    <div class="flex items-center justify-between p-2.5 rounded-lg"
                         style="background:rgba(139,92,246,0.08);border:1px solid rgba(139,92,246,0.2);">
                        <span class="text-xs text-gray-400">R : R</span>
                        <span class="text-sm font-bold font-mono text-purple-400">
                            1 : {{ $analysis->risk_reward_ratio }}
                        </span>
                    </div>
                    @endif
                </div>
                <a href="{{ route('journal.create', ['analysis_id' => $analysis->id]) }}"
                   class="block w-full text-center py-2.5 rounded-xl text-xs font-bold btn-gold mt-4">
                    📓 Log to Journal →
                </a>
            </div>

            <!-- Confidence -->
            @if($analysis->ai_confidence_score)
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-3">AI Confidence</h3>
                <div class="text-4xl font-black font-mono mb-2"
                     style="color:{{ $analysis->ai_confidence_score >= 75 ? '#10B981' : ($analysis->ai_confidence_score >= 50 ? '#F59E0B' : '#EF4444') }}">
                    {{ $analysis->ai_confidence_score }}%
                </div>
                <div class="w-full bg-gray-800 rounded-full h-2 mb-2">
                    <div class="h-2 rounded-full"
                         style="width:{{ $analysis->ai_confidence_score }}%;background:{{ $analysis->ai_confidence_score >= 75 ? '#10B981' : ($analysis->ai_confidence_score >= 50 ? '#F59E0B' : '#EF4444') }};"></div>
                </div>
                <div class="text-xs text-gray-600">
                    {{ $analysis->ai_confidence_score >= 80
                        ? '🟢 High conviction — multiple confluences align'
                        : ($analysis->ai_confidence_score >= 65
                            ? '🟡 Moderate — wait for extra confirmation'
                            : '🔴 Low — consider skipping this trade') }}
                </div>
            </div>
            @endif

            <!-- Pip Guide -->
            @if($analysis->pip_target_min || $analysis->pip_target_max)
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-3">📏 Pip Target Guide</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between p-2 rounded-lg"
                         style="background:rgba(239,68,68,0.06);">
                        <span class="text-gray-500">Minimum</span>
                        <span class="font-mono font-bold text-red-400">{{ $analysis->pip_target_min }} pips</span>
                    </div>
                    <div class="flex justify-between p-2 rounded-lg"
                         style="background:rgba(245,158,11,0.06);">
                        <span class="text-gray-500">Target</span>
                        <span class="font-mono font-bold text-amber-400">{{ $analysis->pip_target_max }} pips</span>
                    </div>
                </div>
                <p class="text-xs text-gray-600 mt-2">
                    Don't close early — let price reach the target before taking profit.
                </p>
            </div>
            @endif

            <!-- Plan Upsell for Free users -->
            @if($plan === 'free')
            <div class="card p-5" style="border:1px solid rgba(245,158,11,0.2);background:rgba(245,158,11,0.03);">
                <div class="text-center">
                    <div class="text-2xl mb-2">⚡</div>
                    <h3 class="text-sm font-bold text-amber-400 mb-1">Unlock AI Advisor</h3>
                    <p class="text-xs text-gray-500 mb-3">
                        Full reasoning, trade advice, mistakes to avoid, and priority analysis.
                    </p>
                    <a href="{{ route('pricing') }}"
                       class="block btn-gold py-2 rounded-lg text-xs font-bold text-center">
                        Upgrade Plan →
                    </a>
                </div>
            </div>
            @endif

        </div>
    </div>
    @endif
</div>
@endsection
