@extends('admin.layouts.app')
@section('title','Manage User')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.users.index') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors" style="border:1px solid rgba(255,255,255,0.08);">
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <h1 class="text-xl font-black text-white">{{ $user->name }}</h1>
    <span class="text-xs font-bold capitalize px-2 py-0.5 rounded-full"
          style="background:{{ $user->plan_badge_color }}18;color:{{ $user->plan_badge_color }};">
        {{ $user->subscription_plan }}
    </span>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Edit Form -->
    <div class="card p-5">
        <h2 class="text-sm font-bold text-white mb-4">Edit User</h2>
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf @method('PUT')
            <div class="space-y-3">
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-widest block mb-1">Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" class="w-full px-3 py-2 rounded-lg text-sm">
                </div>
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-widest block mb-1">Email</label>
                    <input type="email" name="email" value="{{ $user->email }}" class="w-full px-3 py-2 rounded-lg text-sm">
                </div>
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-widest block mb-1">Plan</label>
                    <select name="subscription_plan" class="w-full px-3 py-2 rounded-lg text-sm">
                        @foreach($plans as $p)
                            <option value="{{ $p->slug }}" {{ $user->subscription_plan == $p->slug ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-500 uppercase tracking-widest block mb-1">Role</label>
                    <select name="role" class="w-full px-3 py-2 rounded-lg text-sm">
                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="flex items-center gap-3 pt-1">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ $user->is_active ? 'checked' : '' }} class="w-4 h-4 accent-amber-500">
                    <label for="is_active" class="text-sm text-gray-300">Account Active</label>
                </div>
            </div>
            <button type="submit" class="btn-gold w-full py-2.5 rounded-lg text-sm font-bold mt-4">Save Changes</button>
        </form>

        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Permanently delete this user?')" class="mt-3">
            @csrf @method('DELETE')
            <button type="submit" class="w-full py-2.5 rounded-lg text-sm font-bold text-red-400 hover:bg-red-500/10 transition-colors border border-red-500/20">
                Delete User
            </button>
        </form>
    </div>

    <!-- User Stats + Recent Activity -->
    <div class="lg:col-span-2 space-y-5">
        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4">
            @foreach([
                ['Analyses', $user->analyses->count(), '#F59E0B'],
                ['Journal Trades', $user->journal->count(), '#3B82F6'],
                ['Analyses Used', $user->analyses_used_this_month.' / mo', '#10B981'],
            ] as [$l,$v,$c])
            <div class="card p-4 text-center">
                <div class="text-2xl font-black mb-1" style="color:{{ $c }}">{{ $v }}</div>
                <div class="text-xs text-gray-500">{{ $l }}</div>
            </div>
            @endforeach
        </div>

        <!-- Recent Analyses -->
        <div class="card p-5">
            <h3 class="text-sm font-bold text-white mb-4">Recent Analyses</h3>
            @if($user->analyses->isEmpty())
                <p class="text-gray-600 text-xs text-center py-4">No analyses yet</p>
            @else
                <div class="space-y-2">
                    @foreach($user->analyses as $a)
                    <div class="flex items-center justify-between p-2.5 rounded-lg" style="background:rgba(255,255,255,0.02);">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-mono font-bold text-white">{{ $a->instrument }}</span>
                            <span class="text-xs text-amber-400 font-mono">{{ $a->timeframe }}</span>
                            @if($a->market_bias)
                            <span class="text-xs badge-{{ $a->market_bias }} px-1.5 py-0.5 rounded font-bold">{{ strtoupper($a->market_bias) }}</span>
                            @endif
                        </div>
                        <span class="text-xs text-gray-500">{{ $a->created_at->diffForHumans() }}</span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
