@extends('admin.layouts.app')
@section('title','All Analyses')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-black text-white">All Analyses</h1>
    <span class="text-sm text-gray-500 font-mono">{{ $analyses->total() }} total</span>
</div>

<form method="GET" class="card p-4 mb-6 flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search instrument..."
           class="px-3 py-2 rounded-lg text-sm flex-1 min-w-40">
    <select name="bias" class="px-3 py-2 rounded-lg text-sm">
        <option value="">All Bias</option>
        @foreach(['bullish','bearish','ranging','neutral'] as $b)
            <option value="{{ $b }}" {{ request('bias') == $b ? 'selected' : '' }}>{{ ucfirst($b) }}</option>
        @endforeach
    </select>
    <select name="status" class="px-3 py-2 rounded-lg text-sm">
        <option value="">All Status</option>
        @foreach(['completed','processing','failed','pending'] as $s)
            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-gold px-4 py-2 rounded-lg text-sm font-bold">Filter</button>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-gray-600 uppercase tracking-widest border-b border-white/4">
                    <th class="text-left px-5 py-4">User</th>
                    <th class="text-left px-4 py-4">Instrument</th>
                    <th class="text-left px-4 py-4">TF</th>
                    <th class="text-left px-4 py-4">Bias</th>
                    <th class="text-left px-4 py-4">Confidence</th>
                    <th class="text-left px-4 py-4">R:R</th>
                    <th class="text-left px-4 py-4">Status</th>
                    <th class="text-left px-4 py-4">Date</th>
                    <th class="px-4 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/4">
                @foreach($analyses as $a)
                <tr class="hover:bg-white/2 transition-colors">
                    <td class="px-5 py-3.5 text-xs text-gray-300">{{ Str::limit($a->user?->name, 18) }}</td>
                    <td class="px-4 py-3.5 font-mono font-bold text-white text-xs">{{ $a->instrument }}</td>
                    <td class="px-4 py-3.5 font-mono text-amber-400 text-xs">{{ $a->timeframe }}</td>
                    <td class="px-4 py-3.5">
                        @if($a->market_bias)
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full badge-{{ $a->market_bias }}">{{ strtoupper($a->market_bias) }}</span>
                        @else
                            <span class="text-gray-600">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 font-mono text-xs {{ ($a->bias_confidence ?? 0) >= 70 ? 'text-emerald-400' : 'text-amber-400' }}">
                        {{ $a->bias_confidence ? number_format($a->bias_confidence,0).'%' : '—' }}
                    </td>
                    <td class="px-4 py-3.5 font-mono text-purple-400 text-xs">
                        {{ $a->risk_reward_ratio ? '1:'.number_format((float)$a->risk_reward_ratio,1) : '—' }}
                    </td>
                    <td class="px-4 py-3.5">
                        <span class="text-xs px-2 py-0.5 rounded-full font-bold
                            {{ $a->status === 'completed' ? 'badge-active' : ($a->status === 'failed' ? 'badge-inactive' : 'badge-ranging') }}">
                            {{ ucfirst($a->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-500 whitespace-nowrap">{{ $a->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3.5">
                        <a href="{{ route('admin.analyses.show', $a->id) }}" class="text-xs text-amber-400 hover:text-amber-300">View →</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $analyses->links() }}</div>
@endsection
