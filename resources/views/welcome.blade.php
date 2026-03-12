<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Trader — AI Chart Analysis Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: { 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' },
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * { scroll-behavior: smooth; }
        body { background-color: #0a0f1e; color: #e2e8f0; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0d1426; }
        ::-webkit-scrollbar-thumb { background: #F59E0B44; border-radius: 3px; }

        .text-gradient { background: linear-gradient(135deg, #F59E0B, #FBBF24, #F59E0B); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-size: 200% auto; animation: shimmer 3s linear infinite; }
        @keyframes shimmer { 0% { background-position: 0% center; } 100% { background-position: 200% center; } }

        .btn-gold { background: linear-gradient(135deg, #F59E0B, #D97706); color: #0a0f1e; font-weight: 700; transition: all 0.25s ease; }
        .btn-gold:hover { box-shadow: 0 0 30px rgba(245,158,11,0.5); transform: translateY(-2px); }
        .btn-outline { border: 1px solid rgba(245,158,11,0.4); color: #F59E0B; transition: all 0.25s ease; }
        .btn-outline:hover { background: rgba(245,158,11,0.08); border-color: #F59E0B; box-shadow: 0 0 20px rgba(245,158,11,0.2); }

        .card { background: #0d1426; border: 1px solid rgba(245,158,11,0.08); border-radius: 16px; }
        .card-glow:hover { border-color: rgba(245,158,11,0.25); box-shadow: 0 0 40px rgba(245,158,11,0.06); transform: translateY(-4px); transition: all 0.3s ease; }

        .grid-bg { background-image: linear-gradient(rgba(245,158,11,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(245,158,11,0.03) 1px, transparent 1px); background-size: 60px 60px; }

        .glow-orb { position: absolute; border-radius: 50%; filter: blur(80px); pointer-events: none; }

        @keyframes float { 0%,100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-16px) rotate(1deg); } }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideRight { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes pulse-ring { 0% { box-shadow: 0 0 0 0 rgba(245,158,11,0.3); } 70% { box-shadow: 0 0 0 12px rgba(245,158,11,0); } 100% { box-shadow: 0 0 0 0 rgba(245,158,11,0); } }

        .float { animation: float 6s ease-in-out infinite; }
        .fade-up { animation: fadeUp 0.7s ease-out forwards; }
        .fade-up-delay-1 { animation: fadeUp 0.7s 0.15s ease-out both; }
        .fade-up-delay-2 { animation: fadeUp 0.7s 0.3s ease-out both; }
        .fade-up-delay-3 { animation: fadeUp 0.7s 0.45s ease-out both; }
        .pulse-ring { animation: pulse-ring 2.5s ease-out infinite; }

        .ticker-item { display: inline-flex; align-items: center; gap: 8px; padding: 0 24px; white-space: nowrap; }
        @keyframes ticker { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .ticker-track { display: flex; animation: ticker 30s linear infinite; width: max-content; }
        .ticker-track:hover { animation-play-state: paused; }

        .nav-glass { background: rgba(10,15,30,0.9); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(245,158,11,0.08); }
        .feature-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.05)); border: 1px solid rgba(245,158,11,0.2); }

        .plan-card { background: #0d1426; border: 1px solid rgba(245,158,11,0.1); border-radius: 20px; transition: all 0.3s ease; }
        .plan-card:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(245,158,11,0.08); }
        .plan-card.popular { border-color: rgba(245,158,11,0.4); background: linear-gradient(135deg, #0d1426, #111827); }

        .step-line::after { content: ''; position: absolute; top: 24px; left: calc(50% + 24px); right: calc(-50% + 24px); height: 1px; background: linear-gradient(90deg, rgba(245,158,11,0.3), rgba(245,158,11,0.05)); }
    </style>
</head>
<body class="font-sans antialiased overflow-x-hidden">

<!-- ─── NAVBAR ─────────────────────────────────────── -->
<nav class="nav-glass fixed top-0 left-0 right-0 z-50" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
    <img src="{{ asset('images/logo.png') }}"
         alt="SmartTrader"
         class="h-9 w-auto object-contain"
         onerror="this.style.display='none';">
    <div>
        <span class="text-white font-bold text-lg">Smart<span class="text-gradient">Trader</span></span>
        <div class="text-xs text-gray-600 font-mono -mt-0.5 hidden sm:block">AI Chart Analysis</div>
    </div>
</a>                                                                                                                
            <!-- Desktop links -->
            <div class="hidden md:flex items-center gap-8">
                <a href="#features" class="text-sm text-gray-400 hover:text-white transition-colors">Features</a>
                <a href="#how-it-works" class="text-sm text-gray-400 hover:text-white transition-colors">How it works</a>
                <a href="#pricing" class="text-sm text-gray-400 hover:text-white transition-colors">Pricing</a>
            </div>

            <!-- Auth buttons -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-gold text-sm px-5 py-2 rounded-lg">Go to Dashboard →</a>
                @else
                    <a href="{{ route('login') }}" class="btn-outline text-sm px-5 py-2 rounded-lg">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-gold text-sm px-5 py-2 rounded-lg">Start Free →</a>
                @endauth
            </div>

            <!-- Mobile -->
            <button @click="open = !open" class="md:hidden p-2 rounded-lg hover:bg-white/5 text-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        <!-- Mobile menu -->
        <div x-show="open" x-transition class="md:hidden pb-4 space-y-2">
            <a href="#features" class="block px-3 py-2 text-sm text-gray-300 hover:text-white rounded-lg hover:bg-white/5">Features</a>
            <a href="#how-it-works" class="block px-3 py-2 text-sm text-gray-300 hover:text-white rounded-lg hover:bg-white/5">How it works</a>
            <a href="#pricing" class="block px-3 py-2 text-sm text-gray-300 hover:text-white rounded-lg hover:bg-white/5">Pricing</a>
            <div class="flex gap-2 pt-2">
                <a href="{{ route('login') }}" class="flex-1 text-center btn-outline text-sm px-4 py-2.5 rounded-lg">Sign In</a>
                <a href="{{ route('register') }}" class="flex-1 text-center btn-gold text-sm px-4 py-2.5 rounded-lg">Start Free</a>
            </div>
        </div>
    </div>
</nav>

<!-- ─── TICKER BAR ─────────────────────────────────── -->
<div class="fixed top-16 left-0 right-0 z-40 overflow-hidden py-2 border-b" style="background:rgba(10,15,30,0.95);border-color:rgba(245,158,11,0.06);">
    <div class="ticker-track font-mono text-xs">
        @php
        $tickers = [
            ['XAUUSD','2341.50','+0.42%',true],
            ['GBPJPY','198.32','-0.18%',false],
            ['USDJPY','151.24','+0.11%',true],
            ['EURUSD','1.0821','-0.09%',false],
            ['CRASH 300','8241.2','+1.2%',true],
            ['BOOM 500','12431.0','-0.7%',false],
            ['VOL 75','3241.5','+0.3%',true],
            ['BTCUSD','68420','+2.1%',true],
            ['AUDJPY','99.41','-0.22%',false],
            ['CRASH 1000','4821.1','+0.9%',true],
        ];
        @endphp
        @foreach(array_merge($tickers, $tickers) as $t)
        <div class="ticker-item">
            <span class="text-gray-400">{{ $t[0] }}</span>
            <span class="text-white font-semibold">{{ $t[1] }}</span>
            <span class="{{ $t[3] ? 'text-emerald-400' : 'text-red-400' }}">{{ $t[2] }}</span>
            <span class="text-gray-700 mx-2">•</span>
        </div>
        @endforeach
    </div>
</div>

<!-- ─── HERO ───────────────────────────────────────── -->
<section class="relative min-h-screen flex items-center justify-center pt-32 pb-20 overflow-hidden grid-bg">

    <!-- Glows -->
    <div class="glow-orb w-96 h-96 top-20 left-1/4 opacity-20" style="background:radial-gradient(circle,#F59E0B,transparent);"></div>
    <div class="glow-orb w-64 h-64 bottom-20 right-1/4 opacity-10" style="background:radial-gradient(circle,#3B82F6,transparent);"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- Left — Copy -->
            <div class="text-center lg:text-left">
                <div class="fade-up inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold mb-6" style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.2);color:#F59E0B;">
                    <div class="w-1.5 h-1.5 rounded-full bg-amber-400 pulse-ring"></div>
                    Powered by Claude AI Vision
                </div>

                <h1 class="fade-up-delay-1 text-5xl sm:text-6xl xl:text-7xl font-black text-white leading-none mb-6">
                    Analyze Charts<br>
                    <span class="text-gradient">Like a Pro</span><br>
                    <span class="text-4xl sm:text-5xl xl:text-6xl font-bold text-gray-300">in Seconds</span>
                </h1>

                <p class="fade-up-delay-2 text-lg text-gray-400 max-w-xl mx-auto lg:mx-0 mb-8 leading-relaxed">
                    Upload any chart screenshot. Our AI reads Smart Money Concepts, detects patterns, identifies key levels, and delivers a complete trade plan instantly.
                </p>

                <div class="fade-up-delay-3 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('register') }}" class="btn-gold px-8 py-4 rounded-xl text-base font-bold inline-flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Start Analyzing Free
                    </a>
                    <a href="#how-it-works" class="btn-outline px-8 py-4 rounded-xl text-base font-semibold inline-flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        See How It Works
                    </a>
                </div>

                <!-- Social proof -->
                <div class="fade-up-delay-3 mt-10 flex flex-wrap items-center gap-6 justify-center lg:justify-start">
                    <div class="flex -space-x-2">
                        @foreach(['2B','JM','AK','TN','SR'] as $i => $init)
                        <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold text-gray-900 ring-2 ring-gray-900" style="background:linear-gradient(135deg,#F59E0B,#D97706);z-index:{{ 5-$i }};">{{ $init }}</div>
                        @endforeach
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-white">500+ traders already use this</div>
                        <div class="text-xs text-amber-400">★★★★★ 4.9 rating</div>
                    </div>
                </div>
            </div>

            <!-- Right — Hero Card -->
            <div class="float hidden lg:block">
                <div class="relative">
                    <!-- Main analysis card -->
                    <div class="card p-6 shadow-2xl" style="border-color:rgba(245,158,11,0.2);box-shadow:0 0 60px rgba(245,158,11,0.08);">

                        <!-- Card header -->
                        <div class="flex items-center justify-between mb-5">
                            <div>
                                <div class="text-xs font-mono text-gray-500 uppercase tracking-widest">XAUUSD • H4 Chart</div>
                                <div class="text-2xl font-black text-white font-mono mt-0.5">2,341.50 <span class="text-emerald-400 text-base">+0.42%</span></div>
                            </div>
                            <div class="px-4 py-2 rounded-xl font-bold text-sm" style="background:rgba(16,185,129,0.12);color:#10B981;border:1px solid rgba(16,185,129,0.25);">
                                ↑ BULLISH
                            </div>
                        </div>

                        <!-- Chart mockup -->
                        <div class="relative h-40 mb-5 rounded-xl overflow-hidden" style="background:#070d1a;">
                            <svg viewBox="0 0 400 120" class="w-full h-full" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="chartGrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.3"/>
                                        <stop offset="100%" stop-color="#10B981" stop-opacity="0"/>
                                    </linearGradient>
                                </defs>
                                <!-- Area fill -->
                                <path d="M0,90 L20,85 L40,88 L60,75 L80,78 L100,65 L120,68 L140,55 L160,58 L180,45 L200,48 L220,35 L240,38 L260,28 L280,32 L300,22 L320,25 L340,18 L360,20 L380,15 L400,12 L400,120 L0,120 Z" fill="url(#chartGrad)"/>
                                <!-- Line -->
                                <path d="M0,90 L20,85 L40,88 L60,75 L80,78 L100,65 L120,68 L140,55 L160,58 L180,45 L200,48 L220,35 L240,38 L260,28 L280,32 L300,22 L320,25 L340,18 L360,20 L380,15 L400,12" fill="none" stroke="#10B981" stroke-width="2.5"/>
                                <!-- Candles -->
                                <g fill="none">
                                    @php $candles = [[20,75,95,78],[60,60,80,65],[100,50,72,55],[140,40,62,48],[180,30,52,38],[220,20,45,28],[260,15,38,20],[300,10,30,15],[340,8,25,12],[380,5,20,8]]; @endphp
                                    @foreach($candles as $i => $c)
                                        <rect x="{{ $c[0]-4 }}" y="{{ $c[1] }}" width="8" height="{{ $c[2]-$c[1] }}" fill="{{ $i % 3 == 0 ? '#EF4444' : '#10B981' }}" rx="1"/>
                                        <line x1="{{ $c[0] }}" y1="{{ $c[1]-4 }}" x2="{{ $c[0] }}" y2="{{ $c[2]+4 }}" stroke="{{ $i % 3 == 0 ? '#EF4444' : '#10B981' }}" stroke-width="1.5"/>
                                    @endforeach
                                </g>
                                <!-- Resistance line -->
                                <line x1="0" y1="35" x2="400" y2="35" stroke="#F59E0B" stroke-width="1" stroke-dasharray="8,4" opacity="0.6"/>
                                <text x="5" y="31" fill="#F59E0B" font-size="9" font-family="monospace" opacity="0.8">Resistance 2348.0</text>
                                <!-- Support line -->
                                <line x1="0" y1="80" x2="400" y2="80" stroke="#3B82F6" stroke-width="1" stroke-dasharray="8,4" opacity="0.6"/>
                                <text x="5" y="76" fill="#3B82F6" font-size="9" font-family="monospace" opacity="0.8">Support 2328.0</text>
                            </svg>
                            <!-- OB label -->
                            <div class="absolute top-2 right-2 px-2 py-1 rounded text-xs font-mono font-semibold" style="background:rgba(245,158,11,0.15);color:#F59E0B;border:1px solid rgba(245,158,11,0.3);">OB Detected</div>
                        </div>

                        <!-- Trade Plan -->
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <div class="rounded-xl p-3 text-center" style="background:rgba(245,158,11,0.06);border:1px solid rgba(245,158,11,0.1);">
                                <div class="text-xs text-gray-500 mb-1">Entry</div>
                                <div class="text-sm font-mono font-bold text-amber-400">2338.20</div>
                            </div>
                            <div class="rounded-xl p-3 text-center" style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.1);">
                                <div class="text-xs text-gray-500 mb-1">Stop Loss</div>
                                <div class="text-sm font-mono font-bold text-red-400">2330.00</div>
                            </div>
                            <div class="rounded-xl p-3 text-center" style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.1);">
                                <div class="text-xs text-gray-500 mb-1">TP1</div>
                                <div class="text-sm font-mono font-bold text-emerald-400">2358.00</div>
                            </div>
                        </div>

                        <!-- SMC Tags -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="text-xs px-2.5 py-1 rounded-full font-semibold" style="background:rgba(245,158,11,0.1);color:#F59E0B;border:1px solid rgba(245,158,11,0.2);">BOS ✓</span>
                            <span class="text-xs px-2.5 py-1 rounded-full font-semibold" style="background:rgba(59,130,246,0.1);color:#60A5FA;border:1px solid rgba(59,130,246,0.2);">FVG Filled</span>
                            <span class="text-xs px-2.5 py-1 rounded-full font-semibold" style="background:rgba(16,185,129,0.1);color:#10B981;border:1px solid rgba(16,185,129,0.2);">Bullish OB</span>
                            <span class="text-xs px-2.5 py-1 rounded-full font-semibold" style="background:rgba(168,85,247,0.1);color:#A78BFA;border:1px solid rgba(168,85,247,0.2);">Premium Zone</span>
                        </div>

                        <!-- Confidence bar -->
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                            <span class="text-xs text-gray-400 font-mono">AI Confidence</span>
                            <div class="flex-1 bg-gray-800 rounded-full h-1.5">
                                <div class="h-1.5 rounded-full" style="width:87%;background:linear-gradient(90deg,#10B981,#34D399);"></div>
                            </div>
                            <span class="text-xs font-bold text-emerald-400 font-mono">87%</span>
                        </div>
                    </div>

                    <!-- Floating badge -->
                    <div class="absolute -top-4 -right-4 px-4 py-2 rounded-full text-xs font-bold shadow-lg" style="background:linear-gradient(135deg,#F59E0B,#D97706);color:#0a0f1e;">
                        ⚡ Analyzed in 3s
                    </div>
                    <!-- RR badge -->
                    <div class="absolute -bottom-4 -left-4 card px-4 py-2 text-sm font-mono font-bold text-emerald-400 shadow-lg" style="border-color:rgba(16,185,129,0.3);">
                        R:R = 1:2.38 ✅
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── STATS BAR ─────────────────────────────────── -->
<section class="py-12 relative" style="background:#0d1426;border-top:1px solid rgba(245,158,11,0.06);border-bottom:1px solid rgba(245,158,11,0.06);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            @foreach([['10,000+','Charts Analyzed'],['15+','SMC Patterns'],['99.9%','Uptime'],['< 5s','Analysis Time']] as $s)
            <div>
                <div class="text-3xl xl:text-4xl font-black text-gradient mb-1">{{ $s[0] }}</div>
                <div class="text-sm text-gray-500">{{ $s[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ─── FEATURES ──────────────────────────────────── -->
<section id="features" class="py-24 relative overflow-hidden">
    <div class="glow-orb w-80 h-80 top-1/2 right-0 opacity-5" style="background:radial-gradient(circle,#F59E0B,transparent);"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold mb-5" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.15);color:#F59E0B;">Features</div>
            <h2 class="text-4xl sm:text-5xl font-black text-white mb-4">Everything a serious trader needs</h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">From Smart Money Concepts to multi-timeframe confluence — powered by state-of-the-art AI vision.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
            $features = [
                ['🧠','Claude AI Vision','Upload any screenshot from MT5, TradingView, or any platform. AI reads the chart like a senior analyst.'],
                ['📐','SMC Analysis','Full Smart Money analysis — BOS, CHoCH, Order Blocks, Fair Value Gaps, Liquidity sweeps, Premium/Discount zones.'],
                ['🎯','Complete Trade Plan','Entry, Stop Loss, TP1/TP2/TP3, Risk:Reward ratio, and detailed reasoning. Ready to execute.'],
                ['⏱️','Multi-Timeframe','Input your HTF bias (D1/W1) and let AI align the LTF trade setup for maximum confluence.'],
                ['📓','Trade Journal','Log every trade, track outcomes, measure AI accuracy, and review your performance over time.'],
                ['🧮','Position Calculator','Enter account balance, risk %, and AI auto-calculates your lot size from the detected SL distance.'],
            ];
            @endphp
            @foreach($features as $f)
            <div class="card card-glow p-6">
                <div class="feature-icon mb-4 text-2xl">{{ $f[0] }}</div>
                <h3 class="text-lg font-bold text-white mb-2">{{ $f[1] }}</h3>
                <p class="text-gray-400 text-sm leading-relaxed">{{ $f[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ─── HOW IT WORKS ───────────────────────────────── -->
<section id="how-it-works" class="py-24 relative" style="background:#0d1426;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold mb-5" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.15);color:#F59E0B;">How It Works</div>
            <h2 class="text-4xl sm:text-5xl font-black text-white mb-4">3 steps to smarter trades</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8 relative">
            @php
            $steps = [
                ['01','Upload Your Chart','Take a screenshot from MT5, TradingView, or any platform and upload it. Works with any instrument — Forex, Synthetic Indices, Gold, Crypto.'],
                ['02','Set Your Context','Select the instrument, timeframe, and optionally your HTF bias. Add notes if needed.'],
                ['03','Get Your Analysis','Claude AI analyzes the chart in seconds — SMC structure, patterns, key levels, and a full trade plan with entry, SL, and TP.'],
            ];
            @endphp
            @foreach($steps as $i => $s)
            <div class="text-center relative">
                @if($i < 2)
                    <div class="hidden md:block absolute top-8 left-1/2 w-full h-px" style="background:linear-gradient(90deg,rgba(245,158,11,0.3),transparent);"></div>
                @endif
                <div class="w-16 h-16 rounded-2xl mx-auto mb-6 flex items-center justify-center text-2xl font-black relative z-10"
                     style="background:linear-gradient(135deg,rgba(245,158,11,0.15),rgba(245,158,11,0.05));border:1px solid rgba(245,158,11,0.3);color:#F59E0B;">
                    {{ $s[0] }}
                </div>
                <h3 class="text-xl font-bold text-white mb-3">{{ $s[1] }}</h3>
                <p class="text-gray-400 text-sm leading-relaxed max-w-xs mx-auto">{{ $s[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ─── INSTRUMENTS ────────────────────────────────── -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold mb-6" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.15);color:#F59E0B;">Supported Instruments</div>
        <h2 class="text-3xl sm:text-4xl font-black text-white mb-12">Works with any market you trade</h2>
        <div class="flex flex-wrap justify-center gap-3">
            @php
            $instruments = [
                ['🏅','XAUUSD','Gold'],['💱','GBPJPY','Forex'],['💱','EURUSD','Forex'],['💱','USDJPY','Forex'],
                ['💱','AUDJPY','Forex'],['📈','Crash 300','Synthetics'],['📈','Crash 1000','Synthetics'],
                ['📉','Boom 500','Synthetics'],['📉','Boom 1000','Synthetics'],['〰️','Vol 75','Synthetics'],
                ['〰️','Vol 100','Synthetics'],['₿','BTCUSD','Crypto'],['⟠','ETHUSD','Crypto'],
            ];
            @endphp
            @foreach($instruments as $inst)
            <div class="card px-4 py-3 flex items-center gap-2 text-sm font-medium text-gray-300 hover:text-amber-400 hover:border-amber-500/30 transition-all cursor-default">
                <span>{{ $inst[0] }}</span>
                <span class="font-mono font-semibold">{{ $inst[1] }}</span>
                <span class="text-xs text-gray-600">{{ $inst[2] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ─── PRICING ────────────────────────────────────── -->
<section id="pricing" class="py-24 relative" style="background:#0d1426;">
    <div class="glow-orb w-96 h-96 bottom-0 left-1/2 opacity-5" style="background:radial-gradient(circle,#F59E0B,transparent);transform:translateX(-50%);"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold mb-5" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.15);color:#F59E0B;">Pricing</div>
            <h2 class="text-4xl sm:text-5xl font-black text-white mb-4">Start free. Scale when ready.</h2>
            <p class="text-gray-400 text-lg">No credit card required to get started.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            @php
            $plans = [
                ['Free','$0','/month','5 analyses/month',false,['5 AI chart analyses','Basic pattern detection','Trade plan generation','Community access'],['Trade journal','SMC analysis','Multi-timeframe','Position calculator'],'btn-outline','Start Free'],
                ['Trader','$19.99','/month','50 analyses/month',true,['50 AI chart analyses','Full SMC analysis (OB,FVG,BOS)','Multi-timeframe bias','Trade journal','Position calculator','Priority processing'],[],'btn-gold','Start Trading'],
                ['Pro','$49.99','/month','Unlimited analyses',false,['Unlimited AI analyses','Complete SMC suite','Advanced journal + stats','Multi-timeframe confluence','Priority AI processing','API access (coming soon)','Dedicated support'],[],'btn-outline','Go Pro'],
            ];
            @endphp
            @foreach($plans as $plan)
            <div class="plan-card p-8 relative {{ $plan[4] ? 'popular' : '' }}">
                @if($plan[4])
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 px-5 py-1.5 rounded-full text-xs font-bold" style="background:linear-gradient(135deg,#F59E0B,#D97706);color:#0a0f1e;">MOST POPULAR</div>
                @endif

                <div class="mb-6">
                    <div class="text-sm font-semibold uppercase tracking-widest text-gray-400 mb-2">{{ $plan[0] }}</div>
                    <div class="flex items-end gap-1 mb-1">
                        <span class="text-5xl font-black text-white">{{ $plan[1] }}</span>
                        <span class="text-gray-500 mb-2 text-sm">{{ $plan[2] }}</span>
                    </div>
                    <div class="text-xs font-mono text-amber-400">{{ $plan[3] }}</div>
                </div>

                <div class="space-y-3 mb-8">
                    @foreach($plan[5] as $feature)
                        <div class="flex items-start gap-2 text-sm text-gray-300">
                            <span class="text-emerald-400 mt-0.5 flex-shrink-0">✓</span>
                            {{ $feature }}
                        </div>
                    @endforeach
                    @foreach($plan[6] as $locked)
                        <div class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="flex-shrink-0">✗</span>
                            {{ $locked }}
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('register') }}" class="{{ $plan[7] }} w-full py-3.5 rounded-xl text-sm font-bold text-center block">
                    {{ $plan[8] }}
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ─── CTA ───────────────────────────────────────── -->
<section class="py-24 relative overflow-hidden">
    <div class="glow-orb w-80 h-80 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-15" style="background:radial-gradient(circle,#F59E0B,transparent);"></div>
    <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
        <div class="card p-12 sm:p-16" style="border-color:rgba(245,158,11,0.2);background:linear-gradient(135deg,rgba(13,20,38,0.9),rgba(17,24,39,0.9));">
            <div class="text-6xl mb-6">⚡</div>
            <h2 class="text-4xl sm:text-5xl font-black text-white mb-4">Ready to trade smarter?</h2>
            <p class="text-gray-400 text-lg mb-10 max-w-xl mx-auto">Join hundreds of traders using AI to get an edge in Forex, Synthetic Indices, and Gold markets.</p>
            <a href="{{ route('register') }}" class="btn-gold inline-flex items-center gap-3 px-10 py-4 rounded-xl text-lg font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Create Free Account
            </a>
            <div class="mt-6 text-sm text-gray-500">No credit card • Free 5 analyses • Cancel anytime</div>
        </div>
    </div>
</section>

<!-- ─── FOOTER ────────────────────────────────────── -->
<footer class="py-12 border-t" style="border-color:rgba(245,158,11,0.06);background:#0d1426;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
    <img src="{{ asset('images/logo.png') }}"
         alt="SmartTrader"
         class="h-9 w-auto object-contain"
         onerror="this.style.display='none';">
    <div>
        <span class="text-white font-bold text-lg">Smart<span class="text-gradient">Trader</span></span>
        <div class="text-xs text-gray-600 font-mono -mt-0.5 hidden sm:block">AI Chart Analysis</div>
    </div>
</a>            </div>
            <div class="flex gap-6 text-sm text-gray-500">
                <a href="#" class="hover:text-amber-400 transition-colors">Privacy</a>
                <a href="#" class="hover:text-amber-400 transition-colors">Terms</a>
                <a href="#" class="hover:text-amber-400 transition-colors">Support</a>
                <a href="{{ route('login') }}" class="hover:text-amber-400 transition-colors">Sign In</a>
            </div>
        </div>
        <div class="mt-6 text-center text-xs text-gray-700">
            Smart Trader is an AI analysis tool for educational purposes. Not financial advice. Always use proper risk management.
        </div>
    </div>
</footer>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
