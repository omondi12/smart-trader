@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')
<div class="animate-fade-in">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Start trading smarter</h1>
        <p class="text-gray-400 text-sm">Create your free Smart Trader account</p>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl text-sm text-red-400" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
            <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3 rounded-xl text-sm" placeholder="John Doe">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Phone (optional)</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="w-full px-4 py-3 rounded-xl text-sm" placeholder="+254 700 000000">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-3 rounded-xl text-sm" placeholder="trader@example.com">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Country</label>
            <select name="country" class="w-full px-4 py-3 rounded-xl text-sm">
                <option value="">Select country...</option>
                <option value="Kenya" {{ old('country') == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                <option value="Uganda">Uganda</option>
                <option value="Tanzania">Tanzania</option>
                <option value="Nigeria">Nigeria</option>
                <option value="South Africa">South Africa</option>
                <option value="Ghana">Ghana</option>
                <option value="United States">United States</option>
                <option value="United Kingdom">United Kingdom</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Password</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-3 rounded-xl text-sm" placeholder="Min. 8 characters">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-widest text-gray-500 mb-1.5">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-4 py-3 rounded-xl text-sm" placeholder="Repeat password">
            </div>
        </div>

        <button type="submit" class="w-full btn-gold py-3.5 rounded-xl text-sm font-bold tracking-wide mt-2">
            Create Free Account →
        </button>

        <p class="text-center text-xs text-gray-600">
            By creating an account you agree to our <a href="#" class="text-amber-400">Terms</a> and <a href="#" class="text-amber-400">Privacy Policy</a>
        </p>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-gray-500">
            Already have an account?
            <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-semibold ml-1">Sign in →</a>
        </p>
    </div>
</div>
@endsection
