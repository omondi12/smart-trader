<nav class="sticky top-0 z-50 glass border-b border-gold-500/10" style="background:rgba(10,15,30,0.95);backdrop-filter:blur(16px);">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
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
            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-6">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link text-sm font-medium text-gray-300 hover:text-white {{ request()->routeIs('dashboard') ? 'active text-white' : '' }}">Dashboard</a>
                    <a href="{{ route('analysis.create') }}" class="nav-link text-sm font-medium text-gray-300 hover:text-white {{ request()->routeIs('analysis.*') ? 'active text-white' : '' }}">Analyze</a>
                    <a href="{{ route('journal.index') }}" class="nav-link text-sm font-medium text-gray-300 hover:text-white {{ request()->routeIs('journal.*') ? 'active text-white' : '' }}">Journal</a>
                    <a href="{{ route('pricing') }}" class="nav-link text-sm font-medium text-gray-300 hover:text-white {{ request()->routeIs('pricing') ? 'active text-white' : '' }}">Pricing</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-amber-400 hover:text-amber-300 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Admin
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-3">
                @auth
                    <!-- Analyses counter -->
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.15);">
                        <div class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></div>
                        <span class="text-xs font-mono text-amber-400 font-semibold">
                            {{ auth()->user()->remainingAnalyses() >= 9999 ? '∞' : auth()->user()->remainingAnalyses() }} analyses left
                        </span>
                    </div>

                    <!-- User menu -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-white/5 transition-colors">
                            <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-lg object-cover" alt="">
                            <div class="hidden sm:block text-left">
                                <div class="text-sm font-semibold text-white leading-tight">{{ Str::limit(auth()->user()->name, 16) }}</div>
                                <div class="text-xs font-mono capitalize" style="color:{{ auth()->user()->plan_badge_color }}">{{ auth()->user()->subscription_plan }}</div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" @click.away="open = false" x-transition
                             class="absolute right-0 mt-2 w-52 card shadow-xl z-50 py-1">
                            <div class="px-4 py-3 border-b border-amber-500/10">
                                <div class="text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <a href="{{ route('profile') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300 hover:text-white hover:bg-white/5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Profile
                            </a>
                            <a href="{{ route('pricing') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300 hover:text-white hover:bg-white/5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                Upgrade Plan
                            </a>
                            <div class="border-t border-amber-500/10 mt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                @else
                    <a href="{{ route('login') }}" class="btn-outline-gold text-sm font-semibold px-4 py-2 rounded-lg">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-gold text-sm px-4 py-2 rounded-lg">Get Started</a>
                @endauth

                <!-- Mobile menu btn -->
                <button class="md:hidden p-2 rounded-lg hover:bg-white/5" x-data @click="$dispatch('toggle-mobile-menu')">
                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
    </div>
</nav>
