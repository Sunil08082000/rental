@extends('layouts.app')

@section('title', 'Platform Features - RentHub')

@section('content')
<div class="py-16 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-purple-400 font-bold text-xs uppercase tracking-wider">Powerful Capabilities</span>
            <h1 class="text-4xl font-black text-white mt-2">Built for Room Owners & Tenants</h1>
            <p class="text-slate-400 text-sm mt-3">Re-imagining rental management with automated workflows and sleek glassmorphism dashboard aesthetics.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            <div class="glass-card p-8 border-l-4 border-indigo-500">
                <div class="flex items-center gap-3 mb-4">
                    <i class="fa-solid fa-house-laptop text-2xl text-indigo-400"></i>
                    <h3 class="text-2xl font-bold text-white">For Room Owners</h3>
                </div>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> 10-Day Free Trial automatically created on signup</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Multi-Property & Unlimited Room Management</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Drag & Drop Image Upload with gallery slider</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Auto-Calculated Monthly Rent + Electricity + Water Bills</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> PDF Bill & Receipt Generation for accounting</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Complaint Priority Tracking (Low, Medium, Emergency)</li>
                </ul>
            </div>

            <div class="glass-card p-8 border-l-4 border-purple-500">
                <div class="flex items-center gap-3 mb-4">
                    <i class="fa-solid fa-user-graduate text-2xl text-purple-400"></i>
                    <h3 class="text-2xl font-bold text-white">For Tenants</h3>
                </div>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Location-based Google Maps Search without login</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Direct WhatsApp & Call owner buttons</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Schedule Room Visit with real-time status</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Pay Bills Online via UPI, Net Banking & Cards</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Track Complaint Resolution history with reply logs</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Save Favorite Wishlist rooms & Download digital receipts</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
