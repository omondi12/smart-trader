<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Smart Trader') — AI Chart Analysis</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold:  { 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' },
                        brand: { 900: '#0a0f1e', 800: '#0d1426', 700: '#111827', 600: '#1a2235', 500: '#1e2a3d' },
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    boxShadow: {
                        'gold': '0 0 20px rgba(245, 158, 11, 0.15)',
                        'glow': '0 0 40px rgba(245, 158, 11, 0.08)',
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'fade-in': 'fadeIn 0.5s ease-out',
                    }
                }
            }
        }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Livewire Styles -->
    @livewireStyles

    <style>
        body { background-color: #0a0f1e; color: #e2e8f0; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0d1426; }
        ::-webkit-scrollbar-thumb { background: #F59E0B44; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #F59E0B88; }
        .glass { background: rgba(13,20,38,0.8); backdrop-filter: blur(12px); border: 1px solid rgba(245,158,11,0.08); }
        .glass-hover:hover { border-color: rgba(245,158,11,0.2); transition: all 0.3s ease; }
        .gold-border { border: 1px solid rgba(245,158,11,0.25); }
        .gold-glow { box-shadow: 0 0 20px rgba(245,158,11,0.1); }
        .text-gradient { background: linear-gradient(135deg, #F59E0B, #FBBF24); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .ticker-bar { background: linear-gradient(90deg, transparent, rgba(245,158,11,0.03), transparent); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
        .animate-slide-in { animation: slideInRight 0.3s ease-out forwards; }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px; background: #F59E0B; transition: width 0.3s ease; }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .btn-gold { background: linear-gradient(135deg, #F59E0B, #D97706); color: #0a0f1e; font-weight: 700; transition: all 0.2s ease; }
        .btn-gold:hover { box-shadow: 0 0 20px rgba(245,158,11,0.4); transform: translateY(-1px); }
        .btn-outline-gold { border: 1px solid #F59E0B; color: #F59E0B; transition: all 0.2s ease; }
        .btn-outline-gold:hover { background: rgba(245,158,11,0.08); box-shadow: 0 0 15px rgba(245,158,11,0.2); }
        .card { background: #0d1426; border: 1px solid rgba(245,158,11,0.08); border-radius: 12px; }
        .card-hover:hover { border-color: rgba(245,158,11,0.2); transform: translateY(-2px); transition: all 0.3s ease; }
        input, select, textarea { background: #111827 !important; border: 1px solid rgba(245,158,11,0.12) !important; color: #e2e8f0 !important; transition: border-color 0.2s ease; }
        input:focus, select:focus, textarea:focus { border-color: rgba(245,158,11,0.4) !important; outline: none !important; box-shadow: 0 0 0 3px rgba(245,158,11,0.06) !important; }
        .badge-bullish { background: rgba(16,185,129,0.12); color: #10B981; border: 1px solid rgba(16,185,129,0.2); }
        .badge-bearish { background: rgba(239,68,68,0.12); color: #EF4444; border: 1px solid rgba(239,68,68,0.2); }
        .badge-ranging { background: rgba(245,158,11,0.12); color: #F59E0B; border: 1px solid rgba(245,158,11,0.2); }
        .sidebar-link { border-radius: 8px; transition: all 0.2s ease; }
        .sidebar-link:hover { background: rgba(245,158,11,0.06); color: #F59E0B; }
        .sidebar-link.active { background: rgba(245,158,11,0.1); color: #F59E0B; border-left: 3px solid #F59E0B; }
    </style>

    @stack('styles')
</head>
<body class="font-sans antialiased min-h-screen" style="background-color:#0a0f1e;">

    @include('layouts.partials.navbar')

    <div class="flex">
        @auth
            @include('layouts.partials.sidebar')
        @endauth

        <main class="flex-1 @auth min-h-screen @endauth" @auth style="margin-left:0;" @endauth>
            @yield('content')
        </main>
    </div>

    @livewireScripts

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('scripts')
</body>
</html>
