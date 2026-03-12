@extends('layouts.app')
@section('title','Trade Journal')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                <span class="text-blue-400">📓</span> Trade Journal
            </h1>
            <p class="text-sm text-gray-400 mt-0.5">Track, review and improve your trading</p>
        </div>
        <a href="{{ route('journal.create') }}" class="btn-gold px-5 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2 self-start">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Log Trade
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        @php
        $statCards = [
            ['Win Rate',     $stats['win_rate'].'%',   $stats['wins'].' wins',       '#10B981'],
            ['Total Trades', $stats['total'],           $stats['open'].' still open', '#3B82F6'],
            ['Total P&L',    ($stats['total_pnl'] >= 0 ? '+' : '').'$'.number_format(abs($stats['total_pnl']),2), 'All closed trades', $stats['total_pnl'] >= 0 ? '#10B981' : '#EF4444'],
            ['Best Trade',   $stats['best_trade'] ? '+$'.number_format($stats['best_trade'],2) : '—', $stats['worst_trade'] ? 'Worst: -$'.number_format(abs($stats['worst_trade']),2) : '—', '#F59E0B'],
        ];
        @endphp
        @foreach($statCards as [$label,$val,$sub,$color])
        <div class="card p-5">
            <div class="text-xs text-gray-500 uppercase tracking-widest mb-2">{{ $label }}</div>
            <div class="text-2xl font-black font-mono mb-1" style="color:{{ $color }}">{{ $val }}</div>
            <div class="text-xs text-gray-600">{{ $sub }}</div>
        </div>
        @endforeach
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl text-sm text-emerald-400 flex items-center gap-2" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($entries->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-center card p-10">
            <div class="text-5xl mb-4">📒</div>
            <h3 class="text-xl font-bold text-white mb-2">No trades logged yet</h3>
            <p class="text-gray-500 text-sm mb-6">Start tracking your trades to measure performance</p>
            <a href="{{ route('journal.create') }}" class="btn-gold px-6 py-3 rounded-xl font-bold">Log First Trade →</a>
        </div>
    @else
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs text-gray-600 uppercase tracking-widest border-b border-white/4">
                            <th class="text-left px-5 py-4">Instrument</th>
                            <th class="text-left px-4 py-4">TF</th>
                            <th class="text-left px-4 py-4">Dir.</th>
                            <th class="text-left px-4 py-4">Entry</th>
                            <th class="text-left px-4 py-4">SL</th>
                            <th class="text-left px-4 py-4">TP</th>
                            <th class="text-left px-4 py-4">P&L</th>
                            <th class="text-left px-4 py-4">Pips</th>
                            <th class="text-left px-4 py-4">Outcome</th>
                            <th class="text-left px-4 py-4">Date</th>
                            <th class="px-4 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/4">
                        @foreach($entries as $e)
                        <tr class="hover:bg-white/2 transition-colors">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('journal.show', $e->id) }}" class="font-mono font-bold text-white hover:text-amber-400 transition-colors">{{ $e->instrument }}</a>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-mono text-gray-400">{{ $e->timeframe }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded text-xs font-bold {{ $e->direction === 'buy' ? 'badge-bullish' : 'badge-bearish' }}">
                                    {{ strtoupper($e->direction) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-gray-300">{{ number_format((float)$e->entry_price,2) }}</td>
                            <td class="px-4 py-3.5 font-mono text-red-400">{{ number_format((float)$e->stop_loss,2) }}</td>
                            <td class="px-4 py-3.5 font-mono text-emerald-400">{{ number_format((float)$e->take_profit,2) }}</td>
                            <td class="px-4 py-3.5 font-mono font-bold {{ ($e->pnl ?? 0) >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $e->pnl !== null ? (($e->pnl >= 0 ? '+' : '').'$'.number_format(abs($e->pnl),2)) : '—' }}
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs {{ ($e->pips ?? 0) >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $e->pips_label }}
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                                      style="background:{{ $e->outcome_color }}15;color:{{ $e->outcome_color }};border:1px solid {{ $e->outcome_color }}33;">
                                    {{ ucfirst($e->outcome) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-gray-500 whitespace-nowrap">{{ $e->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3.5">
                                <form method="POST" action="{{ route('journal.destroy', $e->id) }}" onsubmit="return confirm('Delete this trade?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-gray-600 hover:text-red-400 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">{{ $entries->links() }}</div>
    @endif
</div>
@endsection
