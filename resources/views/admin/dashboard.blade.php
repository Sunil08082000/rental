@extends('layouts.dashboard')

@section('title', 'Super Admin Dashboard - RentHub')
@section('header_title', 'Super Admin Control Center')

@section('content')
<div class="space-y-8">

    <!-- KPI Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass-card p-6 border-l-4 border-purple-500 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Room Owners</span>
                <div class="text-3xl font-extrabold text-white mt-1">{{ $totalOwners }}</div>
                <span class="text-xs text-purple-400 mt-1 block">{{ $activeSubscriptions }} Active Subscriptions</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-user-tie"></i>
            </div>
        </div>

        <div class="glass-card p-6 border-l-4 border-indigo-500 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Registered Tenants</span>
                <div class="text-3xl font-extrabold text-indigo-400 mt-1">{{ $totalTenants }}</div>
                <span class="text-xs text-slate-400 mt-1 block">{{ $totalRooms }} Total Rooms</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="glass-card p-6 border-l-4 border-emerald-500 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Platform Revenue</span>
                <div class="text-3xl font-extrabold text-emerald-400 mt-1">₹{{ number_format($totalRevenue) }}</div>
                <span class="text-xs text-emerald-400 mt-1 block">Rent & Utilities Collected</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
        </div>

        <div class="glass-card p-6 border-l-4 border-amber-500 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">SaaS Plan Revenue</span>
                <div class="text-3xl font-extrabold text-amber-400 mt-1">₹{{ number_format($subscriptionRevenue) }}</div>
                <span class="text-xs text-amber-400 mt-1 block">{{ $trialSubscriptions }} Owners on Free Trial</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-crown"></i>
            </div>
        </div>
    </div>

    <!-- Recent Owners & Audit Logs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Recent Room Owners -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4 border-b border-slate-800 pb-3">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <i class="fa-solid fa-user-tie text-purple-400"></i> Recently Registered Room Owners
                </h3>
                <a href="{{ route('admin.owners') }}" class="text-xs text-indigo-400 hover:underline">Manage All</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="p-3">Owner Name</th>
                            <th class="p-3">Mobile / Email</th>
                            <th class="p-3">Joined Date</th>
                            <th class="p-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($recentOwners as $owner)
                            <tr>
                                <td class="p-3 font-semibold text-white">{{ $owner->name }}</td>
                                <td class="p-3 text-slate-400">{{ $owner->mobile }} &bull; {{ $owner->email }}</td>
                                <td class="p-3 text-slate-500">{{ $owner->created_at->format('d M Y') }}</td>
                                <td class="p-3 text-right"><a href="{{ route('admin.owners') }}" class="text-indigo-400 hover:underline">Details</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Audit Logs Table -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4 border-b border-slate-800 pb-3">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-indigo-400"></i> System Audit Logs
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="p-3">User</th>
                            <th class="p-3">Action</th>
                            <th class="p-3">Module</th>
                            <th class="p-3 text-right">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($recentLogs as $log)
                            <tr>
                                <td class="p-3 font-semibold text-white">{{ $log->user->name ?? 'System' }}</td>
                                <td class="p-3"><span class="px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-400 font-bold text-[10px]">{{ $log->action }}</span></td>
                                <td class="p-3 text-slate-400">{{ $log->module }}</td>
                                <td class="p-3 text-right text-slate-500 text-[10px]">{{ $log->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
