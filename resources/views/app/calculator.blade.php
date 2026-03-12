@extends('layouts.app')
@section('title', 'Position Size Calculator')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-8 animate-fade-in" x-data="calculator()">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white flex items-center gap-2">
            <span>🧮</span> Position Size Calculator
        </h1>
        <p class="text-sm text-gray-400 mt-0.5">Calculate exact lot size based on your risk parameters</p>
    </div>

    <div class="grid lg:grid-cols-5 gap-6">

        <!-- Input Panel -->
        <div class="lg:col-span-2 space-y-5">

            <!-- Account Settings -->
            <div class="card p-5">
                <h2 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-amber-400">💼</span> Account Settings
                </h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Balance</label>
                            <input type="number" x-model="form.account_balance" step="any" min="1"
                                   class="w-full px-3 py-2.5 rounded-xl text-sm font-mono" placeholder="10000">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Currency</label>
                            <select x-model="form.account_currency" class="w-full px-3 py-2.5 rounded-xl text-sm">
                                <option value="USD">USD $</option>
                                <option value="EUR">EUR €</option>
                                <option value="GBP">GBP £</option>
                                <option value="KES">KES</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">
                            Risk % <span class="text-amber-400 font-mono" x-text="form.risk_percent + '%'"></span>
                        </label>
                        <input type="range" x-model="form.risk_percent" min="0.1" max="10" step="0.1"
                               class="w-full accent-amber-500 cursor-pointer">
                        <div class="flex justify-between text-xs text-gray-600 mt-1">
                            <span>0.1%</span>
                            <span class="text-amber-400 font-mono font-bold" x-text="'$' + riskAmount()"></span>
                            <span>10%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instrument -->
            <div class="card p-5">
                <h2 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-amber-400">📊</span> Instrument
                </h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Type</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach([['forex','Forex 💱'],['gold','Gold 🥇'],['synthetic','Synthetic 🤖'],['crypto','Crypto ₿']] as [$val,$label])
                            <label class="cursor-pointer">
                                <input type="radio" x-model="form.instrument_type" value="{{ $val }}" class="sr-only">
                                <div class="p-2.5 rounded-xl text-center text-xs font-semibold transition-all"
                                     :class="form.instrument_type === '{{ $val }}' ? 'bg-amber-500/15 border-amber-500/50 text-amber-400' : 'border-white/8 text-gray-500 hover:border-white/15 hover:text-gray-300'"
                                     style="border:1px solid;">
                                    {{ $label }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Instrument</label>
                        <div x-show="form.instrument_type === 'forex'">
                            <select x-model="form.instrument" class="w-full px-3 py-2.5 rounded-xl text-sm font-mono">
                                @foreach(['GBPJPY','EURUSD','USDJPY','AUDJPY','GBPUSD','EURJPY','USDCHF','AUDUSD','NZDUSD','CADJPY','USDCAD'] as $p)
                                    <option>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div x-show="form.instrument_type === 'gold'">
                            <input type="text" value="XAUUSD" readonly class="w-full px-3 py-2.5 rounded-xl text-sm font-mono text-amber-400">
                        </div>
                        <div x-show="form.instrument_type === 'synthetic'">
                            <select x-model="form.instrument" class="w-full px-3 py-2.5 rounded-xl text-sm font-mono">
                                @foreach(['Crash 300','Crash 500','Crash 600','Crash 900','Crash 1000','Boom 300','Boom 500','Boom 600','Boom 900','Boom 1000','Volatility 10','Volatility 25','Volatility 50','Volatility 75','Volatility 100','Step Index'] as $s)
                                    <option>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div x-show="form.instrument_type === 'crypto'">
                            <select x-model="form.instrument" class="w-full px-3 py-2.5 rounded-xl text-sm font-mono">
                                @foreach(['BTCUSD','ETHUSD','SOLUSD','BNBUSD','XRPUSD'] as $c)
                                    <option>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trade Parameters -->
            <div class="card p-5">
                <h2 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-amber-400">🎯</span> Trade Parameters
                </h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Entry Price</label>
                        <input type="number" x-model="form.entry_price" step="any"
                               class="w-full px-3 py-2.5 rounded-xl text-sm font-mono" placeholder="0.00000">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5 text-red-400">Stop Loss</label>
                        <input type="number" x-model="form.stop_loss" step="any"
                               class="w-full px-3 py-2.5 rounded-xl text-sm font-mono" placeholder="0.00000"
                               style="border-color:rgba(239,68,68,0.2) !important;">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5 text-emerald-400">Take Profit <span class="text-gray-600 normal-case">(optional)</span></label>
                        <input type="number" x-model="form.take_profit" step="any"
                               class="w-full px-3 py-2.5 rounded-xl text-sm font-mono" placeholder="0.00000"
                               style="border-color:rgba(16,185,129,0.2) !important;">
                    </div>
                </div>
            </div>

            <button @click="calculate()"
                    :disabled="calculating || !canCalculate()"
                    class="w-full py-4 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-all"
                    :class="(calculating || !canCalculate()) ? 'opacity-50 cursor-not-allowed bg-gray-800 text-gray-500' : 'btn-gold'">
                <template x-if="!calculating">
                    <span>🧮 Calculate Position Size</span>
                </template>
                <template x-if="calculating">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Calculating...
                    </span>
                </template>
            </button>
        </div>

        <!-- Results Panel -->
        <div class="lg:col-span-3 space-y-5">

            <!-- Empty State -->
            <div x-show="!result && !error" class="card p-16 text-center">
                <div class="text-6xl mb-4">🧮</div>
                <h3 class="text-xl font-bold text-white mb-2">Enter your trade parameters</h3>
                <p class="text-gray-500 text-sm">Fill in the form on the left and click Calculate to see your position size and risk metrics.</p>
            </div>

            <!-- Error -->
            <div x-show="error" class="card p-5" style="border-color:rgba(239,68,68,0.3);">
                <div class="flex items-center gap-3 text-red-400">
                    <span class="text-2xl">❌</span>
                    <span class="font-semibold" x-text="error"></span>
                </div>
            </div>

            <!-- Results -->
            <template x-if="result">
                <div class="space-y-5" x-transition>

                    <!-- Main Lot Size Card -->
                    <div class="card p-6 text-center" style="background:linear-gradient(135deg,rgba(245,158,11,0.08),rgba(245,158,11,0.02));border-color:rgba(245,158,11,0.3);">
                        <div class="text-xs font-bold uppercase tracking-widest text-amber-400 mb-2">Recommended Lot Size</div>
                        <div class="text-7xl font-black text-white mb-2" x-text="result.lot_size"></div>
                        <div class="text-sm text-gray-400 mb-4">Standard Lots</div>
                        <div class="grid grid-cols-2 gap-3 max-w-xs mx-auto">
                            <div class="p-3 rounded-xl" style="background:rgba(255,255,255,0.03);">
                                <div class="text-xs text-gray-500 mb-1">Mini Lots (0.1)</div>
                                <div class="text-lg font-bold font-mono text-blue-400" x-text="result.mini_lot"></div>
                            </div>
                            <div class="p-3 rounded-xl" style="background:rgba(255,255,255,0.03);">
                                <div class="text-xs text-gray-500 mb-1">Micro Lots (0.01)</div>
                                <div class="text-lg font-bold font-mono text-purple-400" x-text="result.micro_lot"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Risk / Direction -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="card p-5 text-center">
                            <div class="text-xs text-gray-500 uppercase tracking-widest mb-2">Risk Amount</div>
                            <div class="text-3xl font-black text-red-400 font-mono" x-text="'$' + result.risk_amount"></div>
                            <div class="text-xs text-gray-600 mt-1" x-text="result.risk_percent + '% of balance'"></div>
                        </div>
                        <div class="card p-5 text-center">
                            <div class="text-xs text-gray-500 uppercase tracking-widest mb-2">Direction</div>
                            <div class="text-3xl font-black font-mono"
                                 :class="result.direction === 'BUY' ? 'text-emerald-400' : 'text-red-400'"
                                 x-text="result.direction === 'BUY' ? '📈 BUY' : '📉 SELL'"></div>
                        </div>
                    </div>

                    <!-- SL / TP Stats -->
                    <div class="card p-5">
                        <h3 class="text-sm font-bold text-white mb-4">Trade Statistics</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div class="text-center p-3 rounded-xl" style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.1);">
                                <div class="text-xs text-red-400 mb-1">SL Pips</div>
                                <div class="text-xl font-black text-red-400 font-mono" x-text="result.sl_pips"></div>
                            </div>
                            <div class="text-center p-3 rounded-xl" style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.1);">
                                <div class="text-xs text-red-400 mb-1">SL Distance</div>
                                <div class="text-xl font-black text-red-400 font-mono" x-text="result.sl_distance"></div>
                            </div>
                            <template x-if="result.tp_pips">
                                <div class="text-center p-3 rounded-xl" style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.1);">
                                    <div class="text-xs text-emerald-400 mb-1">TP Pips</div>
                                    <div class="text-xl font-black text-emerald-400 font-mono" x-text="result.tp_pips"></div>
                                </div>
                            </template>
                            <template x-if="result.risk_reward">
                                <div class="text-center p-3 rounded-xl" style="background:rgba(139,92,246,0.06);border:1px solid rgba(139,92,246,0.1);">
                                    <div class="text-xs text-purple-400 mb-1">Risk : Reward</div>
                                    <div class="text-xl font-black text-purple-400 font-mono" x-text="'1 : ' + result.risk_reward"></div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Potential Profit -->
                    <template x-if="result.potential_profit">
                        <div class="card p-5" style="background:linear-gradient(135deg,rgba(16,185,129,0.06),rgba(16,185,129,0.02));border-color:rgba(16,185,129,0.2);">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-xs text-gray-500 uppercase tracking-widest mb-1">Potential Profit (at TP)</div>
                                    <div class="text-4xl font-black text-emerald-400 font-mono" x-text="'+$' + result.potential_profit"></div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-gray-500 mb-1">Return on Risk</div>
                                    <div class="text-2xl font-black text-emerald-400" x-text="result.risk_reward + 'R'"></div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Risk Visualiser -->
                    <div class="card p-5">
                        <h3 class="text-sm font-bold text-white mb-4">Risk Visual</h3>
                        <div class="space-y-3">
                            <div>
                                <div class="flex justify-between text-xs text-gray-500 mb-1">
                                    <span>Risk</span>
                                    <span class="text-red-400 font-mono" x-text="'$' + result.risk_amount"></span>
                                </div>
                                <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                    <div class="h-3 rounded-full transition-all duration-700"
                                         style="background:linear-gradient(90deg,#EF4444,#DC2626);"
                                         :style="'width:' + Math.min(100, result.risk_percent * 10) + '%'">
                                    </div>
                                </div>
                            </div>
                            <template x-if="result.potential_profit">
                                <div>
                                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                                        <span>Reward</span>
                                        <span class="text-emerald-400 font-mono" x-text="'+$' + result.potential_profit"></span>
                                    </div>
                                    <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                        <div class="h-3 rounded-full transition-all duration-700"
                                             style="background:linear-gradient(90deg,#10B981,#059669);"
                                             :style="'width:' + Math.min(100, result.risk_reward * 10) + '%'">
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Risk warning -->
                        <template x-if="result.risk_percent > 2">
                            <div class="mt-4 p-3 rounded-xl flex items-start gap-2 text-xs" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
                                <span class="flex-shrink-0">⚠️</span>
                                <span class="text-red-400">Risking more than 2% per trade is considered high risk. Professional traders typically risk 0.5%–1% per trade.</span>
                            </div>
                        </template>
                    </div>

                    <!-- Log to Journal -->
                    <a :href="journalUrl()"
                       class="block w-full py-3.5 rounded-xl font-bold text-sm text-center btn-outline-gold">
                        📓 Log This Trade to Journal →
                    </a>
                </div>
            </template>
        </div>
    </div>

    <!-- Reference Card -->
    <div class="mt-8 grid sm:grid-cols-3 gap-4">
        @foreach([
            ['🥇 Gold (XAUUSD)', 'Pip = $0.01 | 1 lot = 100 oz | Volatile swings, manage size carefully'],
            ['💱 Forex Major Pairs', 'Pip = 0.0001 | JPY pairs pip = 0.01 | Standard lot = 100,000 units'],
            ['🤖 Synthetic Indices', 'Always open — no market hours | Higher volatility on Crash/Boom indices'],
        ] as [$title, $desc])
        <div class="card p-4">
            <div class="text-sm font-bold text-white mb-1">{{ $title }}</div>
            <div class="text-xs text-gray-500 leading-relaxed">{{ $desc }}</div>
        </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
function calculator() {
    return {
        form: {
            account_balance:  10000,
            risk_percent:     1,
            entry_price:      '',
            stop_loss:        '',
            take_profit:      '',
            instrument_type:  'forex',
            instrument:       'GBPJPY',
            account_currency: 'USD',
        },
        result:     null,
        error:      null,
        calculating: false,

        riskAmount() {
            return ((this.form.account_balance * this.form.risk_percent) / 100).toFixed(2);
        },

        canCalculate() {
            return this.form.account_balance &&
                   this.form.entry_price &&
                   this.form.stop_loss &&
                   this.form.entry_price !== this.form.stop_loss;
        },

        async calculate() {
            this.calculating = true;
            this.result = null;
            this.error  = null;

            // Auto-set instrument for gold
            if (this.form.instrument_type === 'gold') {
                this.form.instrument = 'XAUUSD';
            }

            try {
                const res = await fetch('{{ route("calculator.calculate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(this.form),
                });

                const data = await res.json();

                if (data.success) {
                    this.result = data;
                } else {
                    this.error = data.error || 'Calculation failed.';
                }
            } catch (e) {
                this.error = 'Something went wrong. Please try again.';
            } finally {
                this.calculating = false;
            }
        },

        journalUrl() {
            if (!this.result) return '{{ route("journal.create") }}';
            const params = new URLSearchParams({
                instrument: this.form.instrument,
                entry_price: this.form.entry_price,
                stop_loss: this.form.stop_loss,
                take_profit: this.form.take_profit || '',
                lot_size: this.result.lot_size,
                risk_amount: this.result.risk_amount,
                risk_percent: this.result.risk_percent,
                direction: this.result.direction,
            });
            return '{{ route("journal.create") }}?' + params.toString();
        },
    }
}
</script>
@endpush
@endsection
