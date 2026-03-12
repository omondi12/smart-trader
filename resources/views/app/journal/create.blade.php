@extends('layouts.app')
@section('title','Log Trade')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('journal.index') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors" style="border:1px solid rgba(255,255,255,0.08);">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">Log a Trade</h1>
            <p class="text-sm text-gray-400">Record your trade details and outcome</p>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl text-sm text-red-400" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
            <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('journal.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">

                <!-- Link to Analysis -->
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="text-amber-400">🔗</span> Link to AI Analysis
                        <span class="text-gray-600 font-normal text-xs">(optional)</span>
                    </h2>
                    <select name="analysis_id" class="w-full px-4 py-3 rounded-xl text-sm">
                        <option value="">— Not linked to an analysis —</option>
                        @foreach($analyses as $a)
                            <option value="{{ $a->id }}" {{ (old('analysis_id') == $a->id || ($analysis && $analysis->id == $a->id)) ? 'selected' : '' }}>
                                {{ $a->instrument }} • {{ $a->timeframe }} • {{ $a->created_at->format('M d Y') }} • {{ strtoupper($a->market_bias ?? '—') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Trade Details -->
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-5 flex items-center gap-2">
                        <span class="text-amber-400">📋</span> Trade Details
                    </h2>
                    <div class="grid sm:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Instrument</label>
                            <input type="text" name="instrument" value="{{ old('instrument', $analysis?->instrument) }}" required
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="XAUUSD">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Timeframe</label>
                            <select name="timeframe" class="w-full px-4 py-3 rounded-xl text-sm">
                                @foreach(['M1','M5','M15','M30','H1','H4','D1','W1'] as $tf)
                                    <option {{ old('timeframe', $analysis?->timeframe) == $tf ? 'selected' : '' }}>{{ $tf }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Direction</label>
                            <select name="direction" class="w-full px-4 py-3 rounded-xl text-sm">
                                <option value="buy">BUY (Long)</option>
                                <option value="sell">SELL (Short)</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Entry Price</label>
                            <input type="number" name="entry_price" step="any" required
                                   value="{{ old('entry_price', $analysis?->entry_price) }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="0.00000">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Stop Loss</label>
                            <input type="number" name="stop_loss" step="any" required
                                   value="{{ old('stop_loss', $analysis?->stop_loss) }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="0.00000">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Take Profit</label>
                            <input type="number" name="take_profit" step="any" required
                                   value="{{ old('take_profit', $analysis?->take_profit_1) }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="0.00000">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Lot Size</label>
                            <input type="number" name="lot_size" step="any" value="{{ old('lot_size', request('lot_size')) }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="0.01">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Risk Amount ($)</label>
                            <input type="number" name="risk_amount" step="any" value="{{ old('risk_amount', request('risk_amount')) }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="50.00">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Risk %</label>
                            <input type="number" name="risk_percent" step="any" value="{{ old('risk_percent', request('risk_percent')) }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="1.0">
                        </div>
                    </div>
                </div>

                <!-- Outcome -->
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-5 flex items-center gap-2">
                        <span class="text-amber-400">📊</span> Trade Outcome
                    </h2>
                    <div class="grid sm:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Outcome</label>
                            <select name="outcome" class="w-full px-4 py-3 rounded-xl text-sm">
                                <option value="open">Still Open</option>
                                <option value="win">Win ✅</option>
                                <option value="loss">Loss ❌</option>
                                <option value="breakeven">Breakeven ↔</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Exit Price</label>
                            <input type="number" name="exit_price" step="any" value="{{ old('exit_price') }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="0.00000">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">P&L ($)</label>
                            <input type="number" name="pnl" step="any" value="{{ old('pnl') }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="+125.00">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Pips</label>
                            <input type="number" name="pips" step="any" value="{{ old('pips') }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="+32.5">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Opened At</label>
                            <input type="datetime-local" name="opened_at" value="{{ old('opened_at') }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Closed At</label>
                            <input type="datetime-local" name="closed_at" value="{{ old('closed_at') }}"
                                   class="w-full px-4 py-3 rounded-xl text-sm">
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="text-amber-400">📝</span> Trade Notes
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Pre-Trade Reasoning</label>
                            <textarea name="pre_trade_notes" rows="3" class="w-full px-4 py-3 rounded-xl text-sm resize-none"
                                      placeholder="Why did you take this trade? What setup did you see?">{{ old('pre_trade_notes') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Post-Trade Review</label>
                            <textarea name="post_trade_notes" rows="3" class="w-full px-4 py-3 rounded-xl text-sm resize-none"
                                      placeholder="What happened? What did you learn?">{{ old('post_trade_notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <div class="card p-5 sticky top-24">
                    <h3 class="text-sm font-bold text-white mb-4">Screenshot</h3>
                    <div class="border-2 border-dashed rounded-xl p-6 text-center mb-5 cursor-pointer hover:border-amber-500/40 transition-colors"
                         style="border-color:rgba(245,158,11,0.15);"
                         onclick="document.getElementById('screenshot').click()">
                        <div class="text-2xl mb-2">📸</div>
                        <p class="text-xs text-gray-400">Click to upload trade screenshot</p>
                        <input type="file" id="screenshot" name="screenshot" accept="image/*" class="hidden">
                    </div>
                    <button type="submit" class="btn-gold w-full py-3.5 rounded-xl font-bold text-sm">
                        💾 Save Trade to Journal
                    </button>
                    <a href="{{ route('journal.index') }}" class="block text-center text-sm text-gray-500 hover:text-gray-300 mt-3">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
