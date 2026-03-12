@extends('layouts.app')
@section('title', 'Trade Detail')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('journal.index') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors" style="border:1px solid rgba(255,255,255,0.08);">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white font-mono">{{ $entry->instrument }}</h1>
            <p class="text-sm text-gray-400">{{ $entry->created_at->format('M d, Y H:i') }}</p>
        </div>
        <span class="px-3 py-1 rounded-full text-sm font-bold {{ $entry->direction === 'buy' ? 'badge-bullish' : 'badge-bearish' }}">
            {{ strtoupper($entry->direction) }}
        </span>
        <span class="px-3 py-1 rounded-full text-sm font-bold ml-auto"
              style="background:{{ $entry->outcome_color }}15;color:{{ $entry->outcome_color }};border:1px solid {{ $entry->outcome_color }}33;">
            {{ ucfirst($entry->outcome) }}
        </span>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">

            <!-- Trade Plan -->
            <div class="card p-5">
                <h2 class="text-sm font-bold text-white mb-4">Trade Plan</h2>
                <div class="grid grid-cols-3 gap-3">
                    <div class="p-3 rounded-xl text-center" style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.15);">
                        <div class="text-xs text-gray-500 mb-1">Entry</div>
                        <div class="text-lg font-black font-mono text-amber-400">{{ number_format((float)$entry->entry_price,2) }}</div>
                    </div>
                    <div class="p-3 rounded-xl text-center" style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.15);">
                        <div class="text-xs text-gray-500 mb-1">Stop Loss</div>
                        <div class="text-lg font-black font-mono text-red-400">{{ number_format((float)$entry->stop_loss,2) }}</div>
                    </div>
                    <div class="p-3 rounded-xl text-center" style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.15);">
                        <div class="text-xs text-gray-500 mb-1">Take Profit</div>
                        <div class="text-lg font-black font-mono text-emerald-400">{{ number_format((float)$entry->take_profit,2) }}</div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($entry->pre_trade_notes)
            <div class="card p-5">
                <h3 class="text-sm font-bold text-amber-400 mb-2">Pre-Trade Reasoning</h3>
                <p class="text-sm text-gray-300 leading-relaxed">{{ $entry->pre_trade_notes }}</p>
            </div>
            @endif

            @if($entry->post_trade_notes)
            <div class="card p-5">
                <h3 class="text-sm font-bold text-blue-400 mb-2">Post-Trade Review</h3>
                <p class="text-sm text-gray-300 leading-relaxed">{{ $entry->post_trade_notes }}</p>
            </div>
            @endif

            @if($entry->screenshot_path)
            <div class="card p-4">
                <h3 class="text-sm font-bold text-white mb-3">Screenshot</h3>
                <img src="{{ asset('storage/'.$entry->screenshot_path) }}" class="w-full rounded-xl" alt="">
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-4">
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-3">Outcome</h3>
                <div class="space-y-2 text-xs">
                    @foreach([
                        ['P&L',       $entry->pnl !== null ? (($entry->pnl >= 0 ? '+' : '').'$'.number_format(abs($entry->pnl),2)) : '—'],
                        ['Pips',      $entry->pips_label],
                        ['Exit Price',$entry->exit_price ? number_format((float)$entry->exit_price,2) : '—'],
                        ['Lot Size',  $entry->lot_size ?? '—'],
                        ['Risk %',    $entry->risk_percent ? $entry->risk_percent.'%' : '—'],
                        ['Opened',    $entry->opened_at?->format('M d H:i') ?? '—'],
                        ['Closed',    $entry->closed_at?->format('M d H:i') ?? '—'],
                    ] as [$l,$v])
                    <div class="flex justify-between border-b border-white/4 pb-2">
                        <span class="text-gray-500">{{ $l }}</span>
                        <span class="text-gray-300 font-mono">{{ $v }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="{{ route('journal.destroy', $entry->id) }}" onsubmit="return confirm('Delete this trade?')">
                @csrf @method('DELETE')
                <button type="submit" class="w-full py-2.5 rounded-xl text-sm font-bold text-red-400 hover:bg-red-500/10 transition-colors border border-red-500/20">
                    Delete Entry
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
