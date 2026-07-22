@extends('layouts.dashboard')

@section('title', 'Tenant Dashboard - RentHub')
@section('header_title', 'Tenant Portal')

@section('content')
<div class="space-y-8">

    @if($tenantRecord && $tenantRecord->room)
        <!-- Active Rented Room Banner -->
        <div class="glass-card p-6 border-l-4 border-indigo-500 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <img src="{{ $tenantRecord->room->cover_image }}" class="w-20 h-20 rounded-2xl object-cover">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 font-bold text-[10px] uppercase">Rented Active Room</span>
                    <h2 class="text-xl font-bold text-white mt-1">{{ $tenantRecord->room->room_name }}</h2>
                    <p class="text-xs text-slate-400"><i class="fa-solid fa-building text-indigo-400"></i> {{ $tenantRecord->room->property->name ?? '' }} &bull; Room #{{ $tenantRecord->room->room_number }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right">
                    <span class="text-xs text-slate-400 block">Monthly Rent</span>
                    <span class="text-2xl font-extrabold text-emerald-400">₹{{ number_format($tenantRecord->agreed_rent) }}</span>
                </div>
                <a href="{{ route('tenant.bills') }}" class="btn-rent-primary px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap">
                    Pay Rent Bills
                </a>
            </div>
        </div>
    @else
        <div class="glass-card p-8 text-center">
            <i class="fa-solid fa-house-chimney-window text-4xl text-slate-600 mb-3"></i>
            <h3 class="text-lg font-bold text-white">No Active Room Rental Linked Yet</h3>
            <p class="text-slate-400 text-xs mt-1 mb-4">Browse available rooms and submit a booking request to start your stay.</p>
            <a href="{{ route('rooms.search') }}" class="btn-rent-primary px-5 py-2.5 rounded-xl font-bold text-xs inline-block">
                Search Rooms Now
            </a>
        </div>
    @endif

    <!-- Quick Stats Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="glass-card p-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase text-slate-400">Pending Bills</span>
                <div class="text-2xl font-extrabold text-white mt-1">{{ $pendingBills->count() }} Bills</div>
                <span class="text-xs text-rose-400 mt-1 block">Total ₹{{ number_format($pendingBills->sum('total_amount')) }} Due</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-500/20 text-rose-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <div class="glass-card p-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase text-slate-400">Paid Receipts</span>
                <div class="text-2xl font-extrabold text-emerald-400 mt-1">{{ $paidBills->count() }} Paid</div>
                <span class="text-xs text-slate-400 mt-1 block">All Time Rent</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <div class="glass-card p-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase text-slate-400">Active Complaints</span>
                <div class="text-2xl font-extrabold text-white mt-1">{{ $complaints->where('status', 'pending')->count() }} Open</div>
                <span class="text-xs text-indigo-400 mt-1 block">Desk Support</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-headset"></i>
            </div>
        </div>
    </div>

    <!-- Owner Details & Contact Card -->
    @if($tenantRecord && $tenantRecord->owner)
        <div class="glass-card p-6">
            <h3 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                <i class="fa-solid fa-user-shield text-indigo-400"></i> Landlord / Property Owner Contact
            </h3>
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-4 rounded-xl bg-slate-900 border border-slate-800">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-rent text-white font-bold flex items-center justify-center text-lg">
                        {{ strtoupper(substr($tenantRecord->owner->name, 0, 1)) }}
                    </div>
                    <div>
                        <span class="font-bold text-white text-sm block">{{ $tenantRecord->owner->name }}</span>
                        <span class="text-xs text-slate-400">{{ $tenantRecord->owner->business_name ?? 'Room Owner' }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <a href="tel:{{ $tenantRecord->owner->mobile }}" class="flex-1 sm:flex-initial px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs flex items-center justify-center gap-2">
                        <i class="fa-solid fa-phone text-emerald-400"></i> {{ $tenantRecord->owner->mobile }}
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $tenantRecord->owner->mobile) }}" target="_blank" class="flex-1 sm:flex-initial px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs flex items-center justify-center gap-2">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp Owner
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
