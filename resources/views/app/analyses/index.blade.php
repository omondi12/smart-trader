@extends('layouts.app')
@section('title', 'My Analyses')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">My Analyses</h1>
            <p class="text-sm text-gray-400 mt-0.5">Your AI-generated chart analysis history</p>
        </div>
        <a href="{{ route('analysis.create') }}" class="btn-gold px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2 self-start">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Analysis
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl text-sm text-emerald-400 flex items-center gap-2" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if($analyses->isEmpty())
        <div class="card p-16 text-center">
            <div class="text-6xl mb-4">📊</div>
            <h3 class="text-xl font-bold text-white mb-2">No analyses yet</h3>
            <p class="text-gray-500 text-sm mb-6">Upload your first chart and let AI do the heavy lifting</p>
            <a href="{{ route('analysis.create') }}" class="btn-gold px-8 py-3 rounded-xl font-bold inline-block">
                Start First Analysis →
            </a>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($analyses as $a)
            <a href="{{ route('analysis.show', $a->id) }}"
               class="card p-5 hover:-translate-y-1 transition-all duration-200 group block">

                <!-- Chart Thumbnail -->
                <div class="w-full h-36 rounded-xl overflow-hidden mb-4 relative"
                     style="background:#070c18;">
                    @if($a->chart_url)
                        <img src="{{ $a->chart_url }}" class="w-full h-full object-cover" alt="">
                    @else
                        <div class="flex items-center justify-center h-full text-gray-700 text-4xl">📊</div>
                    @endif

                    <!-- Status badge -->
                    <div class="absolute top-2 right-2">
                        @if($a->status === 'completed')
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold badge-active">✓ Done</span>
                        @elseif($a->status === 'processing')
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold badge-ranging">⏳ Processing</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold badge-inactive">✗ Failed</span>
                        @endif
                    </div>

                    <!-- Grade badge -->
                    @if($a->ai_trade_grade)
                    <div class="absolute top-2 left-2">
                        <span class="px-2 py-0.5 rounded-full text-xs font-black"
                              style="background:{{ $a->grade_color }}22;color:{{ $a->grade_color }};border:1px solid {{ $a->grade_color }}44;">
                            {{ $a->ai_trade_grade }}
                        </span>
                    </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="flex items-start justify-between gap-2 mb-2">
                    <span class="text-base font-black font-mono text-white group-hover:text-amber-400 transition-colors">
                        {{ $a->instrument }}
                    </span>
                    <span class="text-xs font-mono text-gray-500 flex-shrink-0">{{ $a->timeframe_htf ?? $a->timeframe }}</span>
                </div>

                <!-- Bias + Confidence -->
                <div class="flex items-center gap-2 mb-3">
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold capitalize"
                          style="background:{{ $a->bias_color }}18;color:{{ $a->bias_color }};border:1px solid {{ $a->bias_color }}33;">
                        {{ $a->market_bias ?? 'pending' }}
                    </span>
                    @if($a->ai_confidence_score)
                        <span class="text-xs text-gray-500 font-mono">{{ $a->ai_confidence_score }}% confidence</span>
                    @endif
                    @if($a->chart_image_mtf)
                        <span class="text-xs text-blue-400 ml-auto">3TF</span>
                    @elseif($a->chart_image_mtf === null && $a->chart_image_path)
                        <span class="text-xs text-gray-600 ml-auto">1TF</span>
                    @endif
                </div>

                <!-- Trade levels preview -->
                @if($a->entry_price)
                <div class="grid grid-cols-3 gap-1.5 mb-3">
                    <div class="text-center p-1.5 rounded-lg" style="background:rgba(245,158,11,0.06);">
                        <div class="text-xs text-gray-600">Entry</div>
                        <div class="text-xs font-mono font-bold text-amber-400">{{ $a->entry_price }}</div>
                    </div>
                    <div class="text-center p-1.5 rounded-lg" style="background:rgba(239,68,68,0.06);">
                        <div class="text-xs text-gray-600">SL</div>
                        <div class="text-xs font-mono font-bold text-red-400">{{ $a->stop_loss }}</div>
                    </div>
                    <div class="text-center p-1.5 rounded-lg" style="background:rgba(16,185,129,0.06);">
                        <div class="text-xs text-gray-600">TP1</div>
                        <div class="text-xs font-mono font-bold text-emerald-400">{{ $a->take_profit_1 }}</div>
                    </div>
                </div>
                @endif

                <!-- R:R + Date -->
                <div class="flex items-center justify-between text-xs text-gray-600 pt-3 border-t border-white/4">
                    <span>
                        @if($a->risk_reward_ratio)
                            <span class="text-purple-400 font-mono font-bold">1:{{ $a->risk_reward_ratio }}</span>
                            <span class="ml-1">R:R</span>
                        @else
                            <span>—</span>
                        @endif
                    </span>
                    <span>{{ $a->created_at->diffForHumans() }}</span>
                </div>
            </a>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">{{ $analyses->links() }}</div>
    @endif
</div>
@endsection
