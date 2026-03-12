<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart Trader') — Smart Trader AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: { 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' },
                        brand: { 900: '#0a0f1e', 800: '#0d1426' },
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background-color: #0a0f1e; }
        input, select { background: #111827 !important; border: 1px solid rgba(245,158,11,0.12) !important; color: #e2e8f0 !important; }
        input:focus, select:focus { border-color: rgba(245,158,11,0.4) !important; outline: none !important; box-shadow: 0 0 0 3px rgba(245,158,11,0.06) !important; }
        .btn-gold { background: linear-gradient(135deg,#F59E0B,#D97706); color: #0a0f1e; font-weight: 700; transition: all 0.2s; }
        .btn-gold:hover { box-shadow: 0 0 24px rgba(245,158,11,0.4); transform: translateY(-1px); }
        .text-gradient { background: linear-gradient(135deg,#F59E0B,#FBBF24); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes float { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-12px); } }
        .float { animation: float 5s ease-in-out infinite; }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex" style="background-color:#0a0f1e;">

    <!-- Left Panel — Branding -->
    <div class="hidden lg:flex lg:w-1/2 xl:w-3/5 relative overflow-hidden flex-col justify-between p-12"
         style="background:linear-gradient(135deg,#0a0f1e 0%,#0d1426 50%,#111827 100%);">

        <!-- Background grid -->
        <div class="absolute inset-0 opacity-5"
             style="background-image:linear-gradient(rgba(245,158,11,0.3) 1px,transparent 1px),linear-gradient(90deg,rgba(245,158,11,0.3) 1px,transparent 1px);background-size:50px 50px;">
        </div>

        <!-- Glow -->
        <div class="absolute top-1/3 left-1/3 w-96 h-96 rounded-full blur-3xl opacity-10"
             style="background:radial-gradient(circle,#F59E0B,transparent);"></div>

        <!-- Top -->
        <div class="relative">
            <div class="flex items-center gap-3">
                 <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group flex-shrink-0">
                <img src="{{ asset('images/logo.png') }}"
                     alt="SmartTrader"
                     class="h-9 w-auto object-contain"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                {{-- Fallback SVG if logo.png missing --}}
                <div style="display:none;" class="items-center gap-3">
                    <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"
                         style="background:linear-gradient(135deg,#F59E0B,#D97706);">
                        <svg class="w-5 h-5 text-gray-900" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 3v18h18V3H3zm2 2h14v14H5V5zm2 10l3-4 3 3 3-5 2 3V15H7v-2z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-white font-bold text-lg tracking-tight">Smart<span class="text-gradient">Trader</span></span>
                        <div class="text-xs text-gray-500 -mt-1 font-mono">AI Chart Analysis</div>
                    </div>
                </div>
            </a>

                <div>
                    <span class="text-white font-bold text-xl">Smart<span class="text-gradient">Trader</span></span>
                    <div class="text-xs text-gray-500 font-mono -mt-0.5">AI Chart Analysis Platform</div>
                </div>
            </div>
        </div>
 
        <!-- Center content -->
        <div class="relative space-y-8 mt-5">
            <!-- Mock chart card -->
            <div class="float" style="background:rgba(13,20,38,0.9);border:1px solid rgba(245,158,11,0.15);border-radius:16px;padding:24px;max-width:420px;">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="text-xs text-gray-500 font-mono uppercase tracking-widest">XAUUSD • H4</div>
                        <div class="text-2xl font-bold text-white font-mono">2,341.50</div>
                    </div>
                    <div class="px-3 py-1.5 rounded-lg text-sm font-bold" style="background:rgba(16,185,129,0.12);color:#10B981;border:1px solid rgba(16,185,129,0.2);">
                        ↑ BULLISH
                    </div>
                </div>

                <!-- Fake mini chart bars -->
                <div class="flex items-end gap-1 h-16 mb-4">
                    @foreach([30,45,35,60,40,70,55,80,65,75,50,85,70,90,78] as $h)
                        <div class="flex-1 rounded-sm" style="height:{{ $h }}%;background:{{ $h > 60 ? 'rgba(16,185,129,0.6)' : 'rgba(239,68,68,0.5)' }};"></div>
                    @endforeach
                </div>

                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-lg p-2" style="background:rgba(245,158,11,0.06);">
                        <div class="text-xs text-gray-500">Entry</div>
                        <div class="text-sm font-mono font-semibold text-amber-400">2338.20</div>
                    </div>
                    <div class="rounded-lg p-2" style="background:rgba(239,68,68,0.06);">
                        <div class="text-xs text-gray-500">Stop Loss</div>
                        <div class="text-sm font-mono font-semibold text-red-400">2330.00</div>
                    </div>
                    <div class="rounded-lg p-2" style="background:rgba(16,185,129,0.06);">
                        <div class="text-xs text-gray-500">Target</div>
                        <div class="text-sm font-mono font-semibold text-emerald-400">2365.00</div>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-t border-amber-500/08 flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                    <span class="text-xs text-gray-400 font-mono">AI Analysis complete • Confidence: <span class="text-amber-400 font-semibold">87%</span></span>
                </div>
            </div>

            <div>
                <h2 class="text-4xl font-extrabold text-white mb-3 leading-tight">
                    Trade with the<br><span class="text-gradient">precision of AI</span>
                </h2>
                <p class="text-gray-400 text-base leading-relaxed max-w-sm">
                    Upload any chart. Get instant SMC analysis, entry/exit levels, and a full trade plan — powered by Claude AI.
                </p>
            </div>

            <!-- Stats row -->
            <div class="flex gap-8">
                <div><div class="text-2xl font-bold text-gradient">15+</div><div class="text-xs text-gray-500">Chart Patterns</div></div>
                <div><div class="text-2xl font-bold text-gradient">SMC</div><div class="text-xs text-gray-500">Smart Money</div></div>
                <div><div class="text-2xl font-bold text-gradient">∞</div><div class="text-xs text-gray-500">Instruments</div></div>
            </div>
        </div>

        <div class="relative text-xs text-gray-700">© {{ date('Y') }} Smart Trader. AI-powered chart analysis.</div>
    </div>

    <!-- Right Panel — Form -->
    <div class="w-full lg:w-1/2 xl:w-2/5 flex items-center justify-center p-6 sm:p-10 min-h-screen"
         style="background:#0a0f1e;">
        <div class="w-full max-w-md">
            <!-- Mobile logo -->
            <div class="lg:hidden flex items-center gap-3 mb-8 justify-center">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background:linear-gradient(135deg,#F59E0B,#D97706);">
                    <svg class="w-5 h-5 text-gray-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 3v18h18V3H3zm2 2h14v14H5V5zm2 10l3-4 3 3 3-5 2 3V15H7v-2z"/>
                    </svg>
                </div>
                <span class="text-white font-bold text-lg">Smart<span class="text-gradient">Trader</span></span>
            </div>

            @yield('content')
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
