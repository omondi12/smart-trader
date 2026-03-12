@extends('layouts.app')
@section('title', 'My Analyses')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">My Analyses</h1>
            <p class="text-sm text-gray-400 mt-0.5">{{ $analyses->total() }} total analyses</p>
        </div>
        <a href="{{ route('analysis.create') }}" class="btn-gold px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Analysis
        </a>
    </div>

    @if($analyses->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div class="text-6xl mb-4">📊</div>
            <h3 class="text-xl font-bold text-white mb-2">No analyses yet</h3>
            <p class="text-gray-500 mb-6">Upload your first chart and let AI analyze it</p>
            <a href="{{ route('analysis.create') }}" class="btn-gold px-6 py-3 rounded-xl font-bold">Run First Analysis →</a>
        </div>
    @else
        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($analyses as $a)
            <a href="{{ route('analysis.show', $a->id) }}"
               class="card card-hover block p-5 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-black text-white font-mono">{{ $a->instrument }}</span>
                        <span class="text-xs px-2 py-0.5 rounded font-mono" style="background:rgba(245,158,11,0.1);color:#F59E0B;">{{ $a->timeframe }}</span>
                    </div>
                    @if($a->market_bias)
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full badge-{{ $a->market_bias }}">
                            {{ $a->bias_icon }} {{ strtoupper($a->market_bias) }}
                        </span>
                    @endif
                </div>

                <div class="aspect-video rounded-lg overflow-hidden mb-4" style="background:#070d1a;">
                    <img src="{{ $a->chart_image_url }}" alt="{{ $a->instrument }}" class="w-full h-full object-cover">
                </div>

                <div class="grid grid-cols-3 gap-2 mb-3">
                    <div class="text-center">
                        <div class="text-xs text-gray-500">Entry</div>
                        <div class="text-xs font-mono font-bold text-amber-400">{{ $a->entry_price ? number_format((float)$a->entry_price, 2) : '—' }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xs text-gray-500">SL</div>
                        <div class="text-xs font-mono font-bold text-red-400">{{ $a->stop_loss ? number_format((float)$a->stop_loss, 2) : '—' }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xs text-gray-500">R:R</div>
                        <div class="text-xs font-mono font-bold text-purple-400">{{ $a->risk_reward_ratio ? '1:' . number_format((float)$a->risk_reward_ratio, 1) : '—' }}</div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>{{ $a->created_at->diffForHumans() }}</span>
                    @if($a->bias_confidence)
                        <span class="font-mono">
                            <span class="{{ $a->bias_confidence >= 70 ? 'text-emerald-400' : ($a->bias_confidence >= 50 ? 'text-amber-400' : 'text-red-400') }}">
                                {{ number_format($a->bias_confidence, 0) }}%
                            </span> confidence
                        </span>
                    @endif
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-8">{{ $analyses->links() }}</div>
    @endif
</div>
@endsection
