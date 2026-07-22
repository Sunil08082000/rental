@extends('layouts.dashboard')

@section('title', 'Reports & Analytics - RentHub Admin')
@section('header_title', 'Revenue & Performance Analytics')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">System Reports & Financial Audits</h2>
        <div class="flex items-center gap-3">
            <button onclick="alert('Exporting Revenue Report as CSV / Excel file...');" class="px-4 py-2 rounded-xl bg-emerald-600/20 text-emerald-400 border border-emerald-500/40 font-bold text-xs flex items-center gap-2 hover:bg-emerald-600 hover:text-white transition-all">
                <i class="fa-solid fa-file-excel text-base"></i> Export Excel
            </button>
            <button onclick="alert('Generating Financial Summary PDF...');" class="px-4 py-2 rounded-xl bg-rose-600/20 text-rose-400 border border-rose-500/40 font-bold text-xs flex items-center gap-2 hover:bg-rose-600 hover:text-white transition-all">
                <i class="fa-solid fa-file-pdf text-base"></i> Export PDF
            </button>
        </div>
    </div>

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass-card p-6 border-l-4 border-emerald-500">
            <span class="text-xs font-bold uppercase text-slate-400">Total Rent Collected</span>
            <div class="text-3xl font-extrabold text-emerald-400 mt-1">₹{{ number_format($monthlyRevenue) }}</div>
            <span class="text-xs text-slate-500 mt-1 block">Verified Payments</span>
        </div>

        <div class="glass-card p-6 border-l-4 border-rose-500">
            <span class="text-xs font-bold uppercase text-slate-400">Total Outstanding Rent</span>
            <div class="text-3xl font-extrabold text-rose-400 mt-1">₹{{ number_format($dueRentTotal) }}</div>
            <span class="text-xs text-rose-400 mt-1 block">Pending Invoices</span>
        </div>

        <div class="glass-card p-6 border-l-4 border-amber-500">
            <span class="text-xs font-bold uppercase text-slate-400">Electricity Utility Bills</span>
            <div class="text-3xl font-extrabold text-amber-400 mt-1">₹{{ number_format($totalElectricityCollected) }}</div>
            <span class="text-xs text-slate-500 mt-1 block">Reimbursed to Owners</span>
        </div>

        <div class="glass-card p-6 border-l-4 border-indigo-500">
            <span class="text-xs font-bold uppercase text-slate-400">Complaints Resolved Rate</span>
            <div class="text-3xl font-extrabold text-indigo-400 mt-1">{{ $resolvedComplaintsCount }} <span class="text-slate-500 text-base font-normal">/ {{ $resolvedComplaintsCount + $pendingComplaintsCount }}</span></div>
            <span class="text-xs text-indigo-400 mt-1 block">{{ $resolvedComplaintsCount + $pendingComplaintsCount > 0 ? round(($resolvedComplaintsCount / ($resolvedComplaintsCount + $pendingComplaintsCount))*100) : 100 }}% Resolution Rate</span>
        </div>
    </div>
</div>
@endsection
