@extends('admin.layouts.app')
@section('title','Users')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-black text-white">Users</h1>
    <span class="text-sm text-gray-500 font-mono">{{ $users->total() }} total</span>
</div>

<!-- Filters -->
<form method="GET" class="card p-4 mb-6 flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
           class="px-3 py-2 rounded-lg text-sm flex-1 min-w-48" style="background:#111827 !important;">
    <select name="plan" class="px-3 py-2 rounded-lg text-sm">
        <option value="">All Plans</option>
        @foreach($plans as $p)
            <option value="{{ $p->slug }}" {{ request('plan') == $p->slug ? 'selected' : '' }}>{{ $p->name }}</option>
        @endforeach
    </select>
    <select name="status" class="px-3 py-2 rounded-lg text-sm">
        <option value="">All Status</option>
        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
    </select>
    <button type="submit" class="btn-gold px-4 py-2 rounded-lg text-sm font-bold">Filter</button>
    @if(request()->hasAny(['search','plan','status']))
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg text-sm text-gray-400 hover:text-white border border-white/10">Clear</a>
    @endif
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-gray-600 uppercase tracking-widest border-b border-white/4">
                    <th class="text-left px-5 py-4">User</th>
                    <th class="text-left px-4 py-4">Plan</th>
                    <th class="text-left px-4 py-4">Analyses</th>
                    <th class="text-left px-4 py-4">Trades</th>
                    <th class="text-left px-4 py-4">Status</th>
                    <th class="text-left px-4 py-4">Joined</th>
                    <th class="px-4 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/4">
                @foreach($users as $u)
                <tr class="hover:bg-white/2 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <img src="{{ $u->avatar_url }}" class="w-8 h-8 rounded-lg" alt="">
                            <div>
                                <div class="text-sm font-semibold text-white">{{ $u->name }}</div>
                                <div class="text-xs text-gray-500">{{ $u->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5">
                        <span class="text-xs font-bold capitalize px-2 py-0.5 rounded-full"
                              style="background:{{ $u->plan_badge_color }}18;color:{{ $u->plan_badge_color }};">
                            {{ $u->subscription_plan }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 font-mono text-amber-400 text-sm">{{ $u->analyses_count }}</td>
                    <td class="px-4 py-3.5 font-mono text-blue-400 text-sm">{{ $u->journal_count }}</td>
                    <td class="px-4 py-3.5">
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $u->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $u->is_active ? 'Active' : 'Suspended' }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-500">{{ $u->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3.5">
                        <a href="{{ route('admin.users.show', $u) }}" class="text-xs text-amber-400 hover:text-amber-300 font-semibold">Manage →</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $users->links() }}</div>
@endsection
