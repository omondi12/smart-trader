@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Welcome back</h1>
        <p class="text-gray-400 text-sm">Sign in to your Smart Trader account</p>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl text-sm text-red-400" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-4 py-3 rounded-xl text-sm font-medium"
                   placeholder="trader@example.com">
        </div>

        <div>
            <div class="flex justify-between items-center mb-1.5">
                <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500">Password</label>
                <a href="#" class="text-xs text-amber-400 hover:text-amber-300">Forgot password?</a>
            </div>
            <input type="password" name="password" required
                   class="w-full px-4 py-3 rounded-xl text-sm font-medium"
                   placeholder="••••••••">
        </div>

        <div class="flex items-center gap-3">
            <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded accent-amber-500">
            <label for="remember" class="text-sm text-gray-400">Keep me signed in</label>
        </div>

        <button type="submit" class="w-full btn-gold py-3.5 rounded-xl text-sm font-bold tracking-wide">
            Sign In to Smart Trader
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-gray-500">
            No account?
            <a href="{{ route('register') }}" class="text-amber-400 hover:text-amber-300 font-semibold ml-1">Create one free →</a>
        </p>
    </div>

    <!-- Trust badges -->
    <div class="mt-8 pt-6 border-t border-amber-500/08 grid grid-cols-3 gap-3 text-center">
        <div>
            <div class="text-lg font-bold text-gradient">AI</div>
            <div class="text-xs text-gray-600">Powered</div>
        </div>
        <div>
            <div class="text-lg font-bold text-gradient">SMC</div>
            <div class="text-xs text-gray-600">Analysis</div>
        </div>
        <div>
            <div class="text-lg font-bold text-gradient">∞</div>
            <div class="text-xs text-gray-600">Instruments</div>
        </div>
    </div>
</div>
@endsection
