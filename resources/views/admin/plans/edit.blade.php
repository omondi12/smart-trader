@extends('admin.layouts.app')
@section('title', 'Edit Plan — ' . $plan->name)

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.plans.index') }}" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-white/5 transition-colors" style="border:1px solid rgba(255,255,255,0.08);">
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <div>
        <h1 class="text-xl font-black text-white flex items-center gap-3">
            Edit Plan —
            <span style="color:{{ $plan->badge_color }}">{{ $plan->name }}</span>
        </h1>
        <p class="text-xs text-gray-500 font-mono">{{ $plan->slug }}</p>
    </div>
</div>

@if($errors->any())
    <div class="mb-5 p-4 rounded-xl text-sm text-red-400" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);">
        <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.plans.update', $plan) }}">
    @csrf @method('PUT')
    @include('admin.plans.partials.form')
</form>
@endsection
