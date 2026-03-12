<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Admin') — Smart Trader Admin</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { background-color: #070c18; color: #e2e8f0; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #070c18; }
        ::-webkit-scrollbar-thumb { background: #F59E0B44; border-radius: 3px; }
        .text-gradient { background: linear-gradient(135deg,#F59E0B,#FBBF24); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .card { background:#0d1426; border:1px solid rgba(245,158,11,0.08); border-radius:12px; }
        .btn-gold { background:linear-gradient(135deg,#F59E0B,#D97706); color:#0a0f1e; font-weight:700; transition:all 0.2s; }
        .btn-gold:hover { box-shadow:0 0 20px rgba(245,158,11,0.4); transform:translateY(-1px); }
        input, select, textarea { background:#111827 !important; border:1px solid rgba(245,158,11,0.12) !important; color:#e2e8f0 !important; }
        input:focus, select:focus, textarea:focus { border-color:rgba(245,158,11,0.4) !important; outline:none !important; }
        .admin-nav-link { border-radius:8px; padding:8px 12px; display:flex; align-items:center; gap:10px; font-size:13px; font-weight:500; transition:all 0.2s; color:#9ca3af; }
        .admin-nav-link:hover { background:rgba(245,158,11,0.06); color:#F59E0B; }
        .admin-nav-link.active { background:rgba(245,158,11,0.1); color:#F59E0B; border-left:3px solid #F59E0B; padding-left:9px; }
        .badge-active { background:rgba(16,185,129,0.12); color:#10B981; border:1px solid rgba(16,185,129,0.2); }
        .badge-inactive { background:rgba(239,68,68,0.12); color:#EF4444; border:1px solid rgba(239,68,68,0.2); }
        @keyframes fadeIn { from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)} }
        .animate-fade-in { animation: fadeIn 0.4s ease-out; }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased" style="background:#070c18;">

<div class="flex min-h-screen" x-data="{ sidebarOpen: true }">

    <!-- Sidebar -->
    <aside class="hidden lg:flex flex-col w-60 min-h-screen sticky top-0"
           style="background:#0a0f1e;border-right:1px solid rgba(245,158,11,0.08);">

        <!-- Logo -->
        <div class="p-5 border-b" style="border-color:rgba(245,158,11,0.08);">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center btn-gold text-xs">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3v18h18V3H3zm2 2h14v14H5V5zm2 10l3-4 3 3 3-5 2 3V15H7v-2z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-white">Smart<span class="text-gradient">Trader</span></div>
                    <div class="text-xs text-red-400 font-mono font-bold">ADMIN PANEL</div>
                </div>
            </a>
        </div>

        <!-- Nav -->
        <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
            <p class="text-xs font-bold uppercase tracking-widest text-gray-700 px-3 py-2">Overview</p>

            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <p class="text-xs font-bold uppercase tracking-widest text-gray-700 px-3 py-2 mt-2">Management</p>

            <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Users
                <span class="ml-auto text-xs font-mono px-1.5 py-0.5 rounded" style="background:rgba(245,158,11,0.1);color:#F59E0B;">
                    {{ \App\Models\User::count() }}
                </span>
            </a>

            <a href="{{ route('admin.plans.index') }}" class="admin-nav-link {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                Plans
            </a>

            <a href="{{ route('admin.subscriptions.index') }}" class="admin-nav-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Subscriptions
            </a>

            
            <a href="#" class="admin-nav-link">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Payments
            </a>
<a href="{{ route('admin.analyses.index') }}" class="admin-nav-link {{ request()->routeIs('admin.analyses.*') ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Analyses
            </a>

            <p class="text-xs font-bold uppercase tracking-widest text-gray-700 px-3 py-2 mt-2">System</p>

            <a href="{{ route('dashboard') }}" class="admin-nav-link" target="_blank">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                View Frontend
            </a>
        </nav>

        <!-- Admin User -->
        <div class="p-3 border-t" style="border-color:rgba(245,158,11,0.08);">
            <div class="flex items-center gap-3 p-2">
                <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-lg" alt="">
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-red-400 font-mono">Administrator</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Logout" class="text-gray-600 hover:text-red-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col min-h-screen">
        <!-- Top bar -->
        <header class="sticky top-0 z-30 flex items-center justify-between px-6 h-14 border-b" style="background:rgba(7,12,24,0.95);backdrop-filter:blur(12px);border-color:rgba(245,158,11,0.08);">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                <span class="text-xs font-mono font-bold text-red-400 uppercase tracking-widest">Admin Mode</span>
            </div>
            <div class="text-xs text-gray-600 font-mono">{{ now()->format('D, M d Y — H:i') }}</div>
        </header>

        <main class="flex-1 p-6 animate-fade-in">
            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl text-sm text-emerald-400 flex items-center gap-2" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);">
                    ✓ {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-5 p-4 rounded-xl text-sm text-red-400 flex items-center gap-2" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
                    ⚠️ {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@stack('scripts')
</body>
</html>
