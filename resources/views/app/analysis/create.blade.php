@extends('layouts.app')
@section('title', 'New AI Analysis')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in">

    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,rgba(245,158,11,0.2),rgba(245,158,11,0.05));border:1px solid rgba(245,158,11,0.3);">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-2"/></svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">New AI Chart Analysis</h1>
                <p class="text-sm text-gray-400">Upload your chart and get a full SMC analysis in seconds</p>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl text-sm text-red-400" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">

        <!-- Main Form -->
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('analysis.store') }}" enctype="multipart/form-data"
                  x-data="analysisForm()" @submit="submitting = true">
                @csrf

                <!-- Chart Upload Zone -->
                <div class="card p-6 mb-6">
                    <h2 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                        <span class="text-amber-400">01</span> Upload Chart Screenshot
                    </h2>

                    <div
                        class="relative border-2 border-dashed rounded-2xl transition-all duration-300 cursor-pointer overflow-hidden"
                        :class="isDragging ? 'border-amber-400 bg-amber-400/5' : 'border-amber-500/20 hover:border-amber-500/40'"
                        style="min-height:240px;"
                        @dragover.prevent="isDragging = true"
                        @dragleave="isDragging = false"
                        @drop.prevent="handleDrop($event)"
                        @click="$refs.fileInput.click()"
                    >
                        <!-- Preview -->
                        <template x-if="previewUrl">
                            <div class="relative w-full h-full">
                                <img :src="previewUrl" class="w-full object-contain rounded-xl" style="max-height:400px;">
                                <button type="button" @click.stop="clearImage()"
                                        class="absolute top-3 right-3 w-8 h-8 rounded-full flex items-center justify-center text-white text-lg font-bold"
                                        style="background:rgba(239,68,68,0.8);">✕</button>
                                <div class="absolute bottom-3 left-3 px-3 py-1 rounded-full text-xs font-semibold text-white"
                                     style="background:rgba(16,185,129,0.8);">
                                    ✓ Chart loaded
                                </div>
                            </div>
                        </template>

                        <!-- Placeholder -->
                        <template x-if="!previewUrl">
                            <div class="flex flex-col items-center justify-center py-16 px-6 text-center" style="min-height:240px;">
                                <div class="w-16 h-16 rounded-2xl mb-4 flex items-center justify-center" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.15);">
                                    <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                </div>
                                <p class="text-white font-semibold mb-1">Drop your chart here</p>
                                <p class="text-gray-500 text-sm mb-3">or click to browse files</p>
                                <div class="flex flex-wrap gap-2 justify-center">
                                    @foreach(['PNG','JPG','WEBP'] as $fmt)
                                        <span class="text-xs px-2 py-0.5 rounded font-mono" style="background:rgba(245,158,11,0.08);color:#F59E0B;border:1px solid rgba(245,158,11,0.15);">{{ $fmt }}</span>
                                    @endforeach
                                    <span class="text-xs px-2 py-0.5 rounded text-gray-500">Max 10MB</span>
                                </div>
                                <p class="text-xs text-gray-600 mt-3">Works with MT5, TradingView, cTrader or any platform screenshot</p>
                            </div>
                        </template>

                        <input type="file" name="chart_image" x-ref="fileInput" class="hidden"
                               accept="image/png,image/jpeg,image/webp"
                               @change="handleFileSelect($event)" required>
                    </div>

                    @error('chart_image')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Trade Details -->
                <div class="card p-6 mb-6">
                    <h2 class="text-base font-bold text-white mb-5 flex items-center gap-2">
                        <span class="text-amber-400">02</span> Chart Details
                    </h2>

                    <div class="grid sm:grid-cols-2 gap-4 mb-4">
                        <!-- Instrument Type -->
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Instrument Type</label>
                            <select name="instrument_type" x-model="instrumentType"
                                    class="w-full px-4 py-3 rounded-xl text-sm" required>
                                <option value="forex">💱 Forex Pair</option>
                                <option value="gold">🏅 Gold (XAUUSD)</option>
                                <option value="synthetic">📊 Synthetic Index</option>
                                <option value="crypto">₿ Cryptocurrency</option>
                                <option value="stocks">📈 Stocks / Indices</option>
                            </select>
                        </div>

                        <!-- Instrument -->
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Instrument / Symbol</label>
                            <div x-show="instrumentType === 'forex'" x-cloak>
                                <select name="instrument" x-show="instrumentType === 'forex'" class="w-full px-4 py-3 rounded-xl text-sm">
                                    @foreach(['GBPJPY','EURUSD','USDJPY','AUDJPY','GBPUSD','USDCAD','EURJPY','NZDUSD','GBPAUD','EURGBP'] as $pair)
                                        <option>{{ $pair }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div x-show="instrumentType === 'gold'" x-cloak>
                                <input type="text" name="instrument" value="XAUUSD" x-show="instrumentType === 'gold'" class="w-full px-4 py-3 rounded-xl text-sm" readonly>
                            </div>
                            <div x-show="instrumentType === 'synthetic'" x-cloak>
                                <select name="instrument" x-show="instrumentType === 'synthetic'" class="w-full px-4 py-3 rounded-xl text-sm">
                                    @foreach(['CRASH 300','CRASH 500','CRASH 600','CRASH 900','CRASH 1000','BOOM 300','BOOM 500','BOOM 600','BOOM 900','BOOM 1000','VOLATILITY 10','VOLATILITY 25','VOLATILITY 50','VOLATILITY 75','VOLATILITY 100','STEP INDEX','RANGE BREAK 100','RANGE BREAK 200'] as $idx)
                                        <option>{{ $idx }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div x-show="instrumentType === 'crypto'" x-cloak>
                                <select name="instrument" x-show="instrumentType === 'crypto'" class="w-full px-4 py-3 rounded-xl text-sm">
                                    @foreach(['BTCUSD','ETHUSD','SOLUSD','BNBUSD','XRPUSD'] as $c)
                                        <option>{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div x-show="instrumentType === 'stocks'" x-cloak>
                                <input type="text" name="instrument" placeholder="e.g. AAPL, SPX500" x-show="instrumentType === 'stocks'" class="w-full px-4 py-3 rounded-xl text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <!-- Timeframe -->
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Chart Timeframe</label>
                            <select name="timeframe" class="w-full px-4 py-3 rounded-xl text-sm" required>
                                @foreach(['M1'=>'M1 — 1 Minute','M5'=>'M5 — 5 Minutes','M15'=>'M15 — 15 Minutes','M30'=>'M30 — 30 Minutes','H1'=>'H1 — 1 Hour','H4'=>'H4 — 4 Hours','D1'=>'D1 — Daily','W1'=>'W1 — Weekly','MN'=>'MN — Monthly'] as $val => $label)
                                    <option value="{{ $val }}" {{ $val === 'H4' ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- HTF Bias -->
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">
                                HTF Bias
                                <span class="text-amber-500/60 normal-case font-normal ml-1">(optional)</span>
                            </label>
                            <select name="htf_bias" class="w-full px-4 py-3 rounded-xl text-sm">
                                <option value="">No HTF bias — let AI decide</option>
                                <option value="D1 Bullish">D1 Bullish</option>
                                <option value="D1 Bearish">D1 Bearish</option>
                                <option value="W1 Bullish">W1 Bullish</option>
                                <option value="W1 Bearish">W1 Bearish</option>
                                <option value="H4 Bullish">H4 Bullish</option>
                                <option value="H4 Bearish">H4 Bearish</option>
                                <option value="Ranging/Consolidating">Ranging / Consolidating</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="card p-6 mb-6">
                    <h2 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                        <span class="text-amber-400">03</span> Additional Context
                        <span class="text-gray-600 font-normal text-sm">(optional)</span>
                    </h2>
                    <textarea name="user_notes" rows="3"
                              class="w-full px-4 py-3 rounded-xl text-sm resize-none"
                              placeholder="e.g. Price just swept buy-side liquidity. Expecting a reversal from the 4H OB zone around 2338..."></textarea>
                    <p class="text-xs text-gray-600 mt-2">Give the AI extra context about what you're seeing to improve analysis accuracy.</p>
                </div>

                <!-- Submit -->
                <button type="submit"
                        :disabled="submitting || !previewUrl"
                        class="w-full py-4 rounded-xl font-bold text-base transition-all duration-300 flex items-center justify-center gap-3"
                        :class="(submitting || !previewUrl) ? 'opacity-50 cursor-not-allowed bg-gray-700 text-gray-400' : 'btn-gold'"
                >
                    <template x-if="!submitting">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Run AI Analysis
                        </span>
                    </template>
                    <template x-if="submitting">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Analyzing with Claude AI...
                        </span>
                    </template>
                </button>

            </form>
        </div>

        <!-- Right Sidebar — Info -->
        <div class="space-y-5">

            <!-- Usage Card -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-4">Your Usage This Month</h3>
                @php
                    $plan   = \App\Models\SubscriptionPlan::where('slug', auth()->user()->subscription_plan)->first();
                    $total  = $plan?->analyses_per_month ?? 5;
                    $used   = auth()->user()->analyses_used_this_month;
                    $remaining = auth()->user()->remainingAnalyses();
                    $pct    = $total > 0 && $total < 999 ? min(100, ($used/$total)*100) : 0;
                @endphp
                <div class="flex items-end justify-between mb-2">
                    <span class="text-3xl font-black text-gradient">{{ $remaining == 9999 ? '∞' : $remaining }}</span>
                    <span class="text-xs text-gray-500 font-mono mb-1">remaining</span>
                </div>
                @if($total < 999)
                    <div class="w-full bg-gray-800 rounded-full h-2 mb-2">
                        <div class="h-2 rounded-full transition-all" style="width:{{ $pct }}%;background:linear-gradient(90deg,#F59E0B,#D97706);"></div>
                    </div>
                    <div class="text-xs text-gray-500">{{ $used }} of {{ $total }} used this month</div>
                @else
                    <div class="text-xs text-amber-400 font-mono">Unlimited — Pro Plan</div>
                @endif
                @if(auth()->user()->subscription_plan === 'free')
                    <a href="{{ route('pricing') }}" class="mt-4 w-full py-2.5 rounded-lg text-sm font-bold text-center block btn-gold">
                        Upgrade for More →
                    </a>
                @endif
            </div>

            <!-- What AI Detects -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-amber-400">⚡</span> What AI Analyzes
                </h3>
                <div class="space-y-2.5">
                    @foreach([
                        ['🏗️','Market Structure','BOS, CHoCH identification'],
                        ['📦','Order Blocks','Bullish & bearish OBs'],
                        ['〰️','Fair Value Gaps','Filled & unfilled FVGs'],
                        ['💧','Liquidity','BSL & SSL zones'],
                        ['📐','Chart Patterns','15+ classical patterns'],
                        ['🕯️','Candlestick Patterns','Engulfing, pin bar, doji...'],
                        ['🎯','Trade Plan','Entry, SL, TP1/2/3, R:R'],
                    ] as $item)
                    <div class="flex items-start gap-2.5 text-xs">
                        <span>{{ $item[0] }}</span>
                        <div>
                            <span class="text-gray-300 font-semibold">{{ $item[1] }}</span>
                            <span class="text-gray-600 ml-1">— {{ $item[2] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Tips -->
            <div class="card p-5" style="background:linear-gradient(135deg,rgba(245,158,11,0.05),rgba(245,158,11,0.02));">
                <h3 class="text-sm font-bold text-amber-400 mb-3">💡 Better Results</h3>
                <ul class="space-y-2 text-xs text-gray-400">
                    <li>• Use clean charts — hide unnecessary indicators</li>
                    <li>• Full chart window screenshot works best</li>
                    <li>• Include enough candle history (50+ candles)</li>
                    <li>• Provide HTF bias for more precise entries</li>
                    <li>• Add notes about what you're observing</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function analysisForm() {
    return {
        isDragging:     false,
        previewUrl:     null,
        submitting:     false,
        instrumentType: 'forex',

        handleFileSelect(e) {
            const file = e.target.files[0];
            if (file) this.loadPreview(file);
        },
        handleDrop(e) {
            this.isDragging = false;
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                this.$refs.fileInput.files = e.dataTransfer.files;
                this.loadPreview(file);
            }
        },
        loadPreview(file) {
            const reader = new FileReader();
            reader.onload = (e) => { this.previewUrl = e.target.result; };
            reader.readAsDataURL(file);
        },
        clearImage() {
            this.previewUrl = null;
            this.$refs.fileInput.value = '';
        }
    }
}
</script>
@endpush
@endsection
