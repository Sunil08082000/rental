@extends('layouts.dashboard')

@section('title', 'My Subscription - RentHub')
@section('header_title', 'Owner Subscription Plan')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">

    <!-- Active Subscription Status Banner -->
    <div class="glass-card p-8 border-l-4 border-indigo-500 relative overflow-hidden">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
            <div>
                <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 font-bold text-xs uppercase border border-amber-500/30 inline-flex items-center gap-1 mb-2">
                    <i class="fa-solid fa-clock"></i> {{ $subscription ? strtoupper($subscription->status) : 'TRIAL' }} PLAN ACTIVE
                </span>
                <h2 class="text-2xl font-extrabold text-white">Current Plan: {{ $subscription->plan->name ?? '10-Day Free Trial' }}</h2>
                <p class="text-slate-400 text-sm mt-1">
                    @if($subscription && $subscription->status === 'trial')
                        Your free trial expires on <strong>{{ $subscription->trial_ends_at ? $subscription->trial_ends_at->format('d M Y') : 'N/A' }}</strong> ({{ $subscription->remainingDays() }} days remaining).
                    @else
                        Subscription valid until <strong>{{ $subscription->ends_at ? $subscription->ends_at->format('d M Y') : 'N/A' }}</strong>.
                    @endif
                </p>
            </div>

            <div class="text-right">
                <span class="text-3xl font-black text-emerald-400">₹{{ number_format($subscription->plan->price ?? 0) }}</span>
                <span class="text-xs text-slate-400 block">per {{ $subscription->plan->duration_days ?? 10 }} days</span>
            </div>
        </div>
    </div>

    <!-- Available Upgrade Plans Grid -->
    <div>
        <h3 class="text-xl font-bold text-white mb-6">Upgrade Your Subscription Plan</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($plans as $plan)
                <div class="glass-card p-6 flex flex-col justify-between relative {{ $plan->slug === 'standard' ? 'border-2 border-indigo-500' : '' }}">
                    <div>
                        <h4 class="text-lg font-bold text-white mb-2">{{ $plan->name }}</h4>
                        <div class="my-3">
                            <span class="text-2xl font-extrabold text-emerald-400">₹{{ number_format($plan->price) }}</span>
                            <span class="text-xs text-slate-400">/ {{ $plan->duration_days }} Days</span>
                        </div>

                        <ul class="space-y-2 text-xs text-slate-300 my-4">
                            <li><i class="fa-solid fa-check text-emerald-400 mr-1"></i> {{ $plan->max_properties }} Properties</li>
                            <li><i class="fa-solid fa-check text-emerald-400 mr-1"></i> {{ $plan->max_rooms }} Rooms</li>
                            <li><i class="fa-solid fa-check text-emerald-400 mr-1"></i> {{ $plan->max_tenants }} Tenants</li>
                            <li><i class="fa-solid fa-check text-emerald-400 mr-1"></i> {{ $plan->support_level }}</li>
                        </ul>
                    </div>

                    <form action="{{ route('owner.subscription.upgrade') }}" method="POST">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <button type="submit" class="btn-rent-primary w-full py-2.5 rounded-xl font-bold text-xs shadow-lg">
                            Upgrade to {{ $plan->name }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
