<aside class="hidden lg:flex flex-col w-60 min-h-screen sticky top-0 flex-shrink-0"
       style="background:#0a0f1e;border-right:1px solid rgba(245,158,11,0.07);">

    <!-- Nav -->
    <nav class="flex-1 p-3 overflow-y-auto pt-4">

        <p class="text-xs font-bold uppercase tracking-widest text-gray-700 px-3 py-2">MAIN</p>

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5 text-sm font-medium transition-all
                  {{ request()->routeIs('dashboard') ? 'text-amber-400 bg-amber-500/10' : 'text-gray-400 hover:text-white hover:bg-white/4' }}"
           @if(request()->routeIs('dashboard')) style="border-left:3px solid #F59E0B;padding-left:9px;" @endif>
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('analysis.create') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5 text-sm font-medium transition-all
                  {{ request()->routeIs('analysis.create') ? 'text-amber-400 bg-amber-500/10' : 'text-gray-400 hover:text-white hover:bg-white/4' }}"
           @if(request()->routeIs('analysis.create')) style="border-left:3px solid #F59E0B;padding-left:9px;" @endif>
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            <span>New Analysis</span>
            <span class="ml-auto text-xs font-bold px-1.5 py-0.5 rounded flex-shrink-0" style="background:rgba(245,158,11,0.15);color:#F59E0B;">AI</span>
        </a>

        <a href="{{ route('analysis.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5 text-sm font-medium transition-all
                  {{ request()->routeIs('analysis.index') ? 'text-amber-400 bg-amber-500/10' : 'text-gray-400 hover:text-white hover:bg-white/4' }}"
           @if(request()->routeIs('analysis.index')) style="border-left:3px solid #F59E0B;padding-left:9px;" @endif>
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            <span>My Analyses</span>
        </a>

        <p class="text-xs font-bold uppercase tracking-widest text-gray-700 px-3 py-2 mt-3">TOOLS</p>

        <a href="{{ route('journal.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5 text-sm font-medium transition-all
                  {{ request()->routeIs('journal.*') ? 'text-amber-400 bg-amber-500/10' : 'text-gray-400 hover:text-white hover:bg-white/4' }}"
           @if(request()->routeIs('journal.*')) style="border-left:3px solid #F59E0B;padding-left:9px;" @endif>
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            <span>Trade Journal</span>
        </a>

        <a href="{{ route('calculator') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5 text-sm font-medium transition-all
                  {{ request()->routeIs('calculator*') ? 'text-amber-400 bg-amber-500/10' : 'text-gray-400 hover:text-white hover:bg-white/4' }}"
           @if(request()->routeIs('calculator*')) style="border-left:3px solid #F59E0B;padding-left:9px;" @endif>
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            <span>Position Calculator</span>
        </a>

        <p class="text-xs font-bold uppercase tracking-widest text-gray-700 px-3 py-2 mt-3">ACCOUNT</p>

        <a href="{{ route('pricing') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5 text-sm font-medium transition-all
                  {{ request()->routeIs('pricing') ? 'text-amber-400 bg-amber-500/10' : 'text-gray-400 hover:text-white hover:bg-white/4' }}"
           @if(request()->routeIs('pricing')) style="border-left:3px solid #F59E0B;padding-left:9px;" @endif>
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
            <span>Upgrade Plan</span>
        </a>

        <a href="{{ route('profile') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5 text-sm font-medium transition-all
                  {{ request()->routeIs('profile*') ? 'text-amber-400 bg-amber-500/10' : 'text-gray-400 hover:text-white hover:bg-white/4' }}"
           @if(request()->routeIs('profile*')) style="border-left:3px solid #F59E0B;padding-left:9px;" @endif>
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>Profile</span>
        </a>

        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5 text-sm font-medium transition-all mt-2 text-red-400 hover:bg-red-500/8">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            <span>Admin Panel</span>
        </a>
        @endif

    </nav>

    <!-- Plan Usage Card -->
    <div class="p-3 border-t" style="border-color:rgba(245,158,11,0.07);">
        @php
            $remaining = auth()->user()->remainingAnalyses();
            $planColor = auth()->user()->plan_badge_color;
            $planObj   = \App\Models\SubscriptionPlan::where('slug', auth()->user()->subscription_plan)->first();
            $limit     = $planObj?->analyses_per_month ?? 5;
            $used      = auth()->user()->analyses_used_this_month;
            $pct       = $limit >= 999 ? 5 : min(100, $limit > 0 ? round(($used / $limit) * 100) : 0);
        @endphp
        <div class="p-3 rounded-xl" style="background:rgba(245,158,11,0.05);border:1px solid rgba(245,158,11,0.1);">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wide" style="color:{{ $planColor }}">
                    {{ strtoupper(auth()->user()->subscription_plan) }} PLAN
                </span>
                <span class="text-xs font-mono text-white">
                    {{ $remaining >= 9999 ? '∞' : $remaining }} left
                </span>
            </div>
            @if($remaining < 9999)
            <div class="w-full bg-gray-800 rounded-full h-1.5 mb-2">
                <div class="h-1.5 rounded-full transition-all"
                     style="width:{{ $pct }}%;background:{{ $pct >= 80 ? '#EF4444' : $planColor }};"></div>
            </div>
            @endif
            @if(auth()->user()->subscription_plan === 'free')
            <a href="{{ route('pricing') }}" class="block text-center text-xs font-bold text-amber-400 hover:text-amber-300 mt-1">
                Upgrade → Get More Analyses
            </a>
            @endif
        </div>
    </div>

</aside>
