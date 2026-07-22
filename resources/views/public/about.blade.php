@extends('layouts.app')

@section('title', 'About Us - RentHub Subscription Platform')

@section('content')
<div class="py-16 bg-slate-950">
    <div class="max-w-5xl mx-auto px-4 text-center">
        <span class="text-indigo-400 font-bold text-xs uppercase tracking-wider">Our Platform Mission</span>
        <h1 class="text-4xl font-extrabold text-white mt-2 mb-6">Modernizing Rental Living & Property Management</h1>
        <p class="text-slate-300 text-base leading-relaxed mb-12">
            RentHub is a subscription-based desktop and mobile web platform that connects room owners and tenants. We streamline room discovery, automated monthly utility billing, digital payment receipts, and issue resolution into a seamless SaaS dashboard.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
            <div class="glass-card p-6">
                <div class="w-12 h-12 rounded-xl bg-indigo-500/20 text-indigo-400 text-xl font-bold flex items-center justify-center mb-4">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Verified Listings</h3>
                <p class="text-slate-400 text-xs leading-relaxed">Every room owner undergoes identity and property location verification before publishing listings.</p>
            </div>
            <div class="glass-card p-6">
                <div class="w-12 h-12 rounded-xl bg-purple-500/20 text-purple-400 text-xl font-bold flex items-center justify-center mb-4">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Automated Billing</h3>
                <p class="text-slate-400 text-xs leading-relaxed">Generate monthly rent, electricity, and maintenance invoices in seconds with instant PDF download.</p>
            </div>
            <div class="glass-card p-6">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 text-xl font-bold flex items-center justify-center mb-4">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Complaint Desk</h3>
                <p class="text-slate-400 text-xs leading-relaxed">Tenants lodge priority maintenance complaints directly into the owner dashboard with automatic notification.</p>
            </div>
        </div>
    </div>
</div>
@endsection
