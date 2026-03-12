@extends('admin.layouts.app')
@section('title', 'Subscription Detail')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.subscriptions.index') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5" style="border:1px solid rgba(255,255,255,0.08);">
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <h1 class="text-xl font-black text-white">Subscription #{{ $subscription->id }}</h1>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 max-w-4xl">
    @foreach([
        ['User',    $subscription->user?->name,  '#F59E0B'],
        ['Plan',    $subscription->plan?->name,  '#3B82F6'],
        ['Status',  ucfirst($subscription->status), $subscription->status === 'active' ? '#10B981' : '#EF4444'],
        ['Amount',  '$'.number_format($subscription->amount_paid,2), '#8B5CF6'],
    ] as [$l,$v,$c])
    <div class="card p-5">
        <div class="text-xs text-gray-500 mb-1">{{ $l }}</div>
        <div class="text-xl font-black" style="color:{{ $c }}">{{ $v }}</div>
    </div>
    @endforeach
</div>

<div class="mt-5">
    <a href="{{ route('admin.subscriptions.edit', $subscription->id) }}" class="btn-gold px-5 py-2.5 rounded-lg text-sm font-bold inline-flex items-center gap-2">
        Edit Subscription →
    </a>
</div>
@endsection
