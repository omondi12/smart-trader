@extends('layouts.app')
@section('title', 'New AI Analysis')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in" x-data="analysisForm()" x-init="init()">

    <div class="flex items-center gap-4 mb-8">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 btn-gold">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">New AI Chart Analysis</h1>
            <p class="text-sm text-gray-400">Upload up to 3 timeframe charts for full SMC confluence</p>
        </div>
    </div>

    <!-- Session indicator -->
    <div id="session-banner"
         class="mb-5 hidden items-center gap-3 px-4 py-2.5 rounded-xl w-fit text-xs"
         style="background:rgba(59,130,246,0.08);border:1px solid rgba(59,130,246,0.2);">
        <span class="text-blue-400 font-bold">🕐 Session Detected</span>
        <span class="text-gray-400" id="session-display"></span>
        <span class="text-gray-600">•</span>
        <span class="text-gray-500" id="tz-display"></span>
        <span class="text-gray-600">•</span>
        <span class="text-gray-500" id="time-display"></span>
    </div>

    @if(session('error'))
        <div class="mb-5 p-4 rounded-xl text-sm text-red-400 flex items-start gap-2"
             style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
            <span>❌</span><span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl text-sm text-red-400"
             style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
            <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('analysis.store') }}" enctype="multipart/form-data" id="analysis-form">
        @csrf

        {{-- NOTE: These are plain inputs, set by JS directly (not Alpine binding) --}}
        <input type="hidden" name="instrument"      id="field-instrument"      value="GBPJPY">
        <input type="hidden" name="instrument_type" id="field-instrument-type" value="forex">
        <input type="hidden" name="user_timezone"   id="field-timezone"        value="UTC">

        <div class="grid lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                <!-- Section 01 -->
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-5 flex items-center gap-2">
                        <span class="text-amber-400">01</span> Instrument & Context
                    </h2>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-2">Instrument Type</label>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                            @foreach([
                                ['forex',     '💱', 'Forex'],
                                ['gold',      '🥇', 'Gold'],
                                ['synthetic', '🤖', 'Synthetic'],
                                ['crypto',    '₿',  'Crypto'],
                                ['stocks',    '📈', 'Stocks'],
                            ] as [$val, $icon, $label])
                            <label class="cursor-pointer">
                                <input type="radio" name="_itype_display" value="{{ $val }}"
                                       x-model="instrumentType"
                                       @change="setDefaultInstrument()"
                                       class="sr-only"
                                       {{ $val === 'forex' ? 'checked' : '' }}>
                                <div class="p-3 rounded-xl text-center transition-all"
                                     :class="instrumentType === '{{ $val }}'
                                        ? 'border-amber-500/50 text-amber-400'
                                        : 'border-white/6 text-gray-500 hover:border-white/15 hover:text-gray-300'"
                                     style="border:1px solid;">
                                    <div class="text-xl mb-1">{{ $icon }}</div>
                                    <div class="text-xs font-semibold">{{ $label }}</div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-2">Instrument / Symbol</label>

                            <div x-show="instrumentType === 'forex'">
                                <select @change="syncInstrument($event.target.value)"
                                        class="w-full px-4 py-3 rounded-xl text-sm font-mono">
                                    @foreach(['GBPJPY','EURUSD','USDJPY','AUDJPY','GBPUSD','USDCAD','EURJPY','NZDUSD','GBPAUD','EURGBP','AUDNZD','CADJPY','CHFJPY','GBPCAD','EURCAD'] as $p)
                                        <option>{{ $p }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div x-show="instrumentType === 'gold'">
                                <select @change="syncInstrument($event.target.value)"
                                        class="w-full px-4 py-3 rounded-xl text-sm font-mono">
                                    <option value="XAUUSD">XAUUSD — Gold/USD</option>
                                    <option value="XAGUSD">XAGUSD — Silver/USD</option>
                                    <option value="XAUEUR">XAUEUR — Gold/EUR</option>
                                </select>
                            </div>
                            <div x-show="instrumentType === 'synthetic'">
                                <select @change="syncInstrument($event.target.value)"
                                        class="w-full px-4 py-3 rounded-xl text-sm font-mono">
                                    <optgroup label="Crash Indices">
                                        @foreach(['Crash 300','Crash 500','Crash 600','Crash 900','Crash 1000'] as $s)
                                            <option>{{ $s }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Boom Indices">
                                        @foreach(['Boom 300','Boom 500','Boom 600','Boom 900','Boom 1000'] as $s)
                                            <option>{{ $s }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Volatility Indices">
                                        @foreach(['Volatility 10','Volatility 25','Volatility 50','Volatility 75','Volatility 100','Volatility 10 (1s)','Volatility 25 (1s)','Volatility 50 (1s)','Volatility 75 (1s)','Volatility 100 (1s)'] as $s)
                                            <option>{{ $s }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Other">
                                        @foreach(['Step Index','Range Break 100','Range Break 200','Jump 10','Jump 25','Jump 50','Jump 75','Jump 100'] as $s)
                                            <option>{{ $s }}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                            <div x-show="instrumentType === 'crypto'">
                                <select @change="syncInstrument($event.target.value)"
                                        class="w-full px-4 py-3 rounded-xl text-sm font-mono">
                                    @foreach(['BTCUSD','ETHUSD','SOLUSD','BNBUSD','XRPUSD','ADAUSD','DOTUSD','AVAXUSD','LINKUSD','MATICUSD'] as $c)
                                        <option>{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div x-show="instrumentType === 'stocks'">
                                <select @change="syncInstrument($event.target.value)"
                                        class="w-full px-4 py-3 rounded-xl text-sm font-mono">
                                    <optgroup label="US Indices">
                                        @foreach(['US500','US100','US30','GER40','UK100','JPN225'] as $i)
                                            <option>{{ $i }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Tech Stocks">
                                        @foreach(['AAPL','TSLA','MSFT','GOOGL','AMZN','NVDA','META'] as $i)
                                            <option>{{ $i }}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-2">Additional Notes</label>
                            <textarea name="additional_notes" rows="3"
                                      class="w-full px-4 py-3 rounded-xl text-sm resize-none"
                                      placeholder="e.g. NY session, swept BSL, FOMC today...">{{ old('additional_notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 02: Uploads -->
                <div class="card p-5">
                    <h2 class="text-sm font-bold text-white mb-2 flex items-center gap-2">
                        <span class="text-amber-400">02</span> Chart Screenshots
                    </h2>
                    <p class="text-xs text-gray-500 mb-5">HTF required. MTF and LTF optional but strongly recommended.</p>

                    <div class="space-y-4">
                        @foreach([
                            ['htf','Higher Timeframe (HTF)','chart_htf','timeframe_htf',true, ['D1','W1','H4','H1','M30'],'H4', '#EF4444','Sets overall bias'],
                            ['mtf','Mid Timeframe (MTF)',   'chart_mtf','timeframe_mtf',false,['H4','H1','M30','M15'],   'H1', '#F59E0B','Confirms direction'],
                            ['ltf','Lower Timeframe (LTF)', 'chart_ltf','timeframe_ltf',false,['H1','M30','M15','M5','M1'],'M15','#10B981','Entry precision'],
                        ] as [$key,$label,$inputName,$tfName,$required,$tfOptions,$defaultTf,$color,$hint])

                        <div class="rounded-xl overflow-hidden" style="border:1px solid rgba(255,255,255,0.06);">
                            <div class="flex items-center justify-between px-4 py-3" style="background:rgba(255,255,255,0.03);">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full" style="background:{{ $color }};"></div>
                                    <span class="text-sm font-bold text-white">{{ $label }}</span>
                                    @if($required)
                                        <span class="text-xs px-2 py-0.5 rounded-full font-bold"
                                              style="background:rgba(245,158,11,0.15);color:#F59E0B;">Required</span>
                                    @else
                                        <span class="text-xs text-gray-600">Optional</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-gray-500">TF:</span>
                                    <select name="{{ $tfName }}"
                                            class="px-3 py-1.5 rounded-lg text-xs font-mono"
                                            style="background:#0d1426;border:1px solid rgba(245,158,11,0.15);">
                                        @foreach($tfOptions as $tf)
                                            <option value="{{ $tf }}" {{ $tf===$defaultTf ? 'selected':'' }}>{{ $tf }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="border-2 border-dashed rounded-xl transition-all cursor-pointer"
                                     id="zone-{{ $key }}"
                                     style="border-color:{{ $color }}22;"
                                     @dragover.prevent="$el.style.borderColor='{{ $color }}88'"
                                     @dragleave.prevent="$el.style.borderColor='{{ $color }}22'"
                                     @drop.prevent="handleDrop($event,'{{ $key }}')"
                                     @click="document.getElementById('input-{{ $key }}').click()">

                                    <input type="file" id="input-{{ $key }}"
                                           name="{{ $inputName }}"
                                           accept="image/*"
                                           {{ $required ? 'required' : '' }}
                                           class="hidden"
                                           @change="handleFile($event,'{{ $key }}')">

                                    <div x-show="previews['{{ $key }}']" class="p-3">
                                        <img :src="previews['{{ $key }}']"
                                             class="w-full max-h-52 object-contain rounded-lg" alt="">
                                        <div class="flex items-center justify-between mt-2">
                                            <p class="text-xs font-semibold" style="color:{{ $color }}">✓ Chart loaded</p>
                                            <button type="button" @click.stop="clearFile('{{ $key }}')"
                                                    class="text-xs text-gray-600 hover:text-red-400">Remove</button>
                                        </div>
                                    </div>
                                    <div x-show="!previews['{{ $key }}']" class="py-10 px-6 text-center">
                                        <div class="text-3xl mb-2">📊</div>
                                        <p class="text-sm text-gray-400 font-medium">Drop chart or click to upload</p>
                                        <p class="text-xs mt-1" style="color:{{ $color }}88">{{ $hint }}</p>
                                        <p class="text-xs text-gray-700 mt-1">PNG • JPG • WEBP • Max 10MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-5">
                <div class="card p-5">
                    <h3 class="text-sm font-bold text-white mb-3">Your Usage</h3>
                    @php
                        $remaining = auth()->user()->remainingAnalyses();
                        $plan  = auth()->user()->getPlan();
                        $limit = $plan->analyses_per_month;
                        $used  = auth()->user()->analyses_used_this_month;
                        $pct   = $limit >= 999 ? 5 : ($limit > 0 ? min(100, round(($used/$limit)*100)) : 0);
                    @endphp
                    <div class="text-4xl font-black font-mono mb-1" style="color:#F59E0B;">
                        {{ $remaining >= 9999 ? '∞' : $remaining }}
                    </div>
                    <div class="text-xs text-gray-500 mb-3">analyses remaining</div>
                    @if($limit < 999)
                    <div class="w-full bg-gray-800 rounded-full h-2 mb-1.5">
                        <div class="h-2 rounded-full"
                             style="width:{{ $pct }}%;background:{{ $pct >= 80 ? '#EF4444' : '#F59E0B' }};"></div>
                    </div>
                    <div class="text-xs text-gray-600">{{ $used }} of {{ $limit }} used</div>
                    @endif
                </div>

                <!-- Live Session Card -->
                <div class="card p-5">
                    <h3 class="text-sm font-bold text-white mb-3">🕐 Your Session</h3>
                    <div id="session-card-session" class="text-base font-bold text-blue-400 mb-1">Detecting...</div>
                    <div id="session-card-time"    class="text-xs text-gray-500 mb-1"></div>
                    <div id="session-card-tz"      class="text-xs text-gray-600"></div>
                </div>

                <div class="card p-5">
                    <h3 class="text-sm font-bold text-white mb-4">⚡ What AI Analyzes</h3>
                    <div class="space-y-3">
                        @foreach([
                            ['🏗️','Market Structure','BOS, CHoCH per timeframe'],
                            ['📦','Order Blocks','Bullish & bearish OBs'],
                            ['〰️','Fair Value Gaps','Filled & unfilled FVGs'],
                            ['💧','Liquidity','SSL, BSL, EQH, EQL'],
                            ['🕐','Session Context','Detects your trading session'],
                            ['🎯','Best Setup','BUY/SELL/WAIT + confidence'],
                            ['📏','Pip Targets','Per-instrument pip guide'],
                            ['🧠','AI Reasoning','Full explanation (Pro)'],
                            ['🏆','Trade Grade','A+ to D quality rating'],
                        ] as [$icon,$title,$desc])
                        <div class="flex items-start gap-2.5">
                            <span class="flex-shrink-0">{{ $icon }}</span>
                            <div>
                                <div class="text-xs font-semibold text-white">{{ $title }}</div>
                                <div class="text-xs text-gray-600">{{ $desc }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <button type="button"
                        :disabled="submitting"
                        :class="submitting ? 'opacity-70 cursor-not-allowed btn-gold' : 'btn-gold'"
                        class="w-full py-4 rounded-xl font-bold text-sm flex items-center justify-center gap-2"
                        @click="startSubmit()">
                    <template x-if="!submitting">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Run AI Analysis
                        </span>
                    </template>
                    <template x-if="submitting">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Analyzing... (~30-60s)
                        </span>
                    </template>
                </button>
                <p class="text-xs text-center text-gray-600">Uses 1 analysis credit</p>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
// ── Timezone & Session — runs immediately, NO Alpine dependency ──────────────
(function() {
    var tz, session, localTime, utcH;

    // Get timezone
    try {
        tz = Intl.DateTimeFormat().resolvedOptions().timeZone || 'Africa/Nairobi';
    } catch(e) {
        tz = 'Africa/Nairobi';
    }

    // Set hidden field RIGHT NOW (plain JS, no Alpine)
    var tzField = document.getElementById('field-timezone');
    if (tzField) tzField.value = tz;

    // Get local time string
    try {
        localTime = new Date().toLocaleTimeString('en-GB', {
            timeZone: tz, hour: '2-digit', minute: '2-digit', hour12: false
        });
        var abbr = new Date().toLocaleTimeString('en', {
            timeZoneName: 'short', timeZone: tz
        }).split(' ').pop();
        localTime += ' ' + abbr;
    } catch(e) {
        localTime = new Date().toTimeString().slice(0,5);
    }

    // Detect session from UTC hour
    utcH = new Date().getUTCHours() + new Date().getUTCMinutes() / 60;
    if      (utcH >= 12 && utcH < 16) session = 'London / NY Overlap 🔥';
    else if (utcH >= 7  && utcH < 9)  session = 'Tokyo / London Overlap';
    else if (utcH >= 8  && utcH < 17) session = 'London Session';
    else if (utcH >= 13 && utcH < 22) session = 'New York Session';
    else if (utcH >= 0  && utcH < 9)  session = 'Tokyo Session';
    else if (utcH >= 22 || utcH < 7)  session = 'Sydney Session';
    else                               session = 'Off-Peak';

    // Update session banner
    var banner = document.getElementById('session-banner');
    if (banner) {
        banner.classList.remove('hidden');
        banner.classList.add('flex');
        document.getElementById('session-display').textContent = session;
        document.getElementById('tz-display').textContent      = tz;
        document.getElementById('time-display').textContent    = localTime;
    }

    // Update session sidebar card
    var el1 = document.getElementById('session-card-session');
    var el2 = document.getElementById('session-card-time');
    var el3 = document.getElementById('session-card-tz');
    if (el1) el1.textContent = session;
    if (el2) el2.textContent = localTime;
    if (el3) el3.textContent = tz;

    console.log('[SmartTrader] Timezone:', tz, '| Session:', session, '| Field value:', tzField ? tzField.value : 'NOT FOUND');
})();

// ── Alpine Component ─────────────────────────────────────────────────────────
function analysisForm() {
    return {
        instrumentType: 'forex',
        instrument:     'GBPJPY',
        previews:       { htf: null, mtf: null, ltf: null },
        submitting:     false,

        instruments: {
            forex: 'GBPJPY', gold: 'XAUUSD',
            synthetic: 'Crash 300', crypto: 'BTCUSD', stocks: 'US500',
        },

        init() {
            // Sync instrument hidden field on load
            this.syncInstrument(this.instrument);
        },

        syncInstrument(val) {
            this.instrument = val;
            var f = document.getElementById('field-instrument');
            if (f) f.value = val;
        },

        setDefaultInstrument() {
            var def = this.instruments[this.instrumentType] || 'GBPJPY';
            this.syncInstrument(def);
            // Update instrument_type hidden field
            var ft = document.getElementById('field-instrument-type');
            if (ft) ft.value = this.instrumentType;
        },

        handleFile(event, key) {
            const file = event.target.files[0];
            if (file) this.setPreview(key, file);
        },

        handleDrop(event, key) {
            const file = event.dataTransfer.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const input = document.getElementById('input-' + key);
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            this.setPreview(key, file);
        },

        setPreview(key, file) {
            const reader = new FileReader();
            reader.onload = (e) => this.previews[key] = e.target.result;
            reader.readAsDataURL(file);
        },

        clearFile(key) {
            this.previews[key] = null;
            const input = document.getElementById('input-' + key);
            if (input) input.value = '';
        },

        startSubmit() {
            const htf = document.getElementById('input-htf');
            if (!htf || !htf.files.length) {
                alert('Please upload the Higher Timeframe (HTF) chart first.');
                return;
            }
            // Final sync before submit
            var tzField = document.getElementById('field-timezone');
            if (tzField && (!tzField.value || tzField.value === 'UTC')) {
                try {
                    tzField.value = Intl.DateTimeFormat().resolvedOptions().timeZone;
                } catch(e) {}
            }
            console.log('[SmartTrader] Submitting — timezone:', document.getElementById('field-timezone').value);
            this.submitting = true;
            this.$nextTick(() => document.getElementById('analysis-form').submit());
        },
    }
}
</script>
@endpush
@endsection
