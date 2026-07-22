@extends('layouts.app')

@section('title', 'Subscription Plans & Pricing - RentHub')

@section('content')
<div class="py-16 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 text-xs font-bold uppercase tracking-wider inline-flex items-center gap-1 mb-3">
                <i class="fa-solid fa-gift"></i> 10-Day Free Trial Included
            </span>
            <h1 class="text-4xl font-extrabold text-white">Transparent SaaS Pricing Plans</h1>
            <p class="text-slate-400 text-sm mt-2">Choose the plan that fits your rental business scale. Upgrade or downgrade anytime.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($plans as $plan)
                <div class="glass-card p-8 flex flex-col justify-between relative {{ $plan->slug === 'standard' ? 'border-2 border-indigo-500 shadow-2xl scale-105' : '' }}">
                    @if($plan->slug === 'standard')
                        <span class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-indigo-600 text-white font-extrabold text-[10px] uppercase tracking-wider">
                            Most Popular Choice
                        </span>
                    @endif

                    <div>
                        <h3 class="text-xl font-extrabold text-white mb-2">{{ $plan->name }}</h3>
                        <div class="my-4">
                            <span class="text-3xl font-black text-emerald-400">₹{{ number_format($plan->price) }}</span>
                            <span class="text-xs text-slate-400">/ {{ $plan->duration_days }} Days</span>
                        </div>

                        <ul class="space-y-3 text-xs text-slate-300 my-6">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Max {{ $plan->max_properties }} Properties</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Max {{ $plan->max_rooms }} Rooms</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> {{ $plan->max_tenants }} Active Tenants</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> {{ $plan->sms_credits }} SMS Credits</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> {{ $plan->whatsapp_credits }} WhatsApp Reminders</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> {{ $plan->support_level }}</li>
                        </ul>
                    </div>

                    <a href="{{ route('register') }}" class="btn-rent-primary w-full py-3 rounded-xl font-bold text-xs text-center shadow-lg">
                        {{ $plan->price == 0 ? 'Start Free Trial' : 'Subscribe Now' }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
