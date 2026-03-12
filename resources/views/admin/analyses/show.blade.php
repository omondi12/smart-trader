@extends('admin.layouts.app')
@section('title','Analysis Detail')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.analyses.index') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors" style="border:1px solid rgba(255,255,255,0.08);">
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <div>
        <h1 class="text-xl font-black text-white font-mono">{{ $analysis->instrument }} • {{ $analysis->timeframe }}</h1>
        <p class="text-xs text-gray-500">By {{ $analysis->user?->name }} — {{ $analysis->created_at->format('M d, Y H:i') }}</p>
    </div>
    @if($analysis->market_bias)
        <span class="text-sm font-bold px-3 py-1 rounded-full badge-{{ $analysis->market_bias }}">
            {{ $analysis->bias_icon }} {{ strtoupper($analysis->market_bias) }}
        </span>
    @endif
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="space-y-5">
        <div class="card p-4">
            <img src="{{ $analysis->chart_image_url }}" class="w-full rounded-lg object-contain" style="max-height:350px;background:#070d1a;" alt="">
        </div>
        @if($analysis->trend_analysis)
        <div class="card p-5">
            <h3 class="text-sm font-bold text-amber-400 mb-3">Trend Analysis</h3>
            <p class="text-sm text-gray-300 leading-relaxed">{{ $analysis->trend_analysis }}</p>
        </div>
        @endif
        @if($smc && is_array($smc))
        <div class="card p-5">
            <h3 class="text-sm font-bold text-amber-400 mb-4">SMC Analysis</h3>
            <div class="space-y-3">
                @foreach($smc as $k => $v)
                    @if($v)
                    <div>
                        <div class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-1">{{ str_replace('_',' ', $k) }}</div>
                        <p class="text-xs text-gray-300">{{ is_array($v) ? json_encode($v) : $v }}</p>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="space-y-5">
        <div class="card p-5">
            <h3 class="text-sm font-bold text-white mb-4">Trade Plan</h3>
            <div class="grid grid-cols-2 gap-3">
                @foreach([
                    ['Entry', $analysis->entry_price, '#F59E0B'],
                    ['Stop Loss', $analysis->stop_loss, '#EF4444'],
                    ['TP1', $analysis->take_profit_1, '#10B981'],
                    ['R:R', $analysis->risk_reward_ratio ? '1:'.number_format((float)$analysis->risk_reward_ratio,2) : null, '#8B5CF6'],
                ] as [$l,$v,$c])
                <div class="rounded-xl p-3 text-center" style="background:{{ $c }}08;border:1px solid {{ $c }}18;">
                    <div class="text-xs text-gray-500 mb-1">{{ $l }}</div>
                    <div class="text-sm font-mono font-bold" style="color:{{ $c }}">{{ $v ? number_format((float)$v,2) : '—' }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="card p-5">
            <h3 class="text-sm font-bold text-white mb-3">Meta</h3>
            <div class="space-y-2 text-xs">
                @foreach([
                    ['User', $analysis->user?->name],
                    ['Email', $analysis->user?->email],
                    ['Confidence', $analysis->bias_confidence ? number_format($analysis->bias_confidence,0).'%' : '—'],
                    ['Tokens Used', number_format($analysis->ai_tokens_used)],
                    ['Status', ucfirst($analysis->status)],
                    ['HTF Bias', $analysis->htf_bias ?? '—'],
                ] as [$l,$v])
                <div class="flex justify-between border-b border-white/4 pb-2">
                    <span class="text-gray-500">{{ $l }}</span>
                    <span class="text-gray-300 font-mono">{{ $v }}</span>
                </div>
                @endforeach
            </div>
        </div>

        @if(!empty($full['summary']))
        <div class="card p-5" style="background:linear-gradient(135deg,rgba(245,158,11,0.05),rgba(245,158,11,0.02));">
            <h3 class="text-sm font-bold text-amber-400 mb-2">Summary</h3>
            <p class="text-sm text-gray-300 leading-relaxed">{{ $full['summary'] }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
