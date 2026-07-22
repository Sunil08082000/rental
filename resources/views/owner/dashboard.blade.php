@extends('layouts.dashboard')

@section('title', 'Owner Dashboard - RentHub')
@section('header_title', 'Room Owner Dashboard')

@section('content')
<div class="space-y-8">

    <!-- KPI Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Rooms Card -->
        <div class="glass-card p-6 border-l-4 border-indigo-500 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Rooms</span>
                <div class="text-3xl font-extrabold text-white mt-1">{{ $totalRooms }}</div>
                <span class="text-xs text-indigo-400 mt-1 block">{{ $totalProperties }} Properties Listed</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-door-open"></i>
            </div>
        </div>

        <!-- Occupancy Ratio Card -->
        <div class="glass-card p-6 border-l-4 border-emerald-500 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Occupied / Vacant</span>
                <div class="text-3xl font-extrabold text-emerald-400 mt-1">{{ $occupiedRooms }} <span class="text-slate-500 text-lg font-normal">/ {{ $vacantRooms }}</span></div>
                <span class="text-xs text-emerald-400 mt-1 block">{{ $totalRooms > 0 ? round(($occupiedRooms / $totalRooms)*100) : 0 }}% Occupancy Rate</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Monthly Income Card -->
        <div class="glass-card p-6 border-l-4 border-purple-500 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Monthly Income</span>
                <div class="text-3xl font-extrabold text-white mt-1">₹{{ number_format($monthlyIncome) }}</div>
                <span class="text-xs text-rose-400 mt-1 block">₹{{ number_format($pendingRent) }} Pending Rent</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
        </div>

        <!-- Today's Visits & Pending Bookings Card -->
        <div class="glass-card p-6 border-l-4 border-amber-500 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Visits & Requests</span>
                <div class="text-3xl font-extrabold text-amber-400 mt-1">{{ $todaysVisits }} <span class="text-slate-500 text-lg font-normal">Visits</span></div>
                <span class="text-xs text-amber-400 mt-1 block">{{ $pendingBookingsCount }} Pending Booking Requests</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Monthly Revenue Trend Chart -->
        <div class="lg:col-span-2 glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-white text-base">Monthly Income & Rent Collection</h3>
                <span class="text-xs text-slate-400">Year 2026</span>
            </div>
            <div id="revenue-chart" class="h-64"></div>
        </div>

        <!-- Occupancy Donut Chart -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-white text-base">Room Occupancy Breakdown</h3>
                <span class="text-xs text-slate-400">Real-time</span>
            </div>
            <div id="occupancy-chart" class="h-64 flex items-center justify-center"></div>
        </div>
    </div>

    <!-- Tables Row: Bookings & Complaints -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Booking Requests Table -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4 border-b border-slate-800 pb-3">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-indigo-400"></i> Recent Booking Requests
                </h3>
                <a href="{{ route('owner.bookings.index') }}" class="text-xs text-indigo-400 hover:underline">View All</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-900/80 text-slate-400 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="p-3">Tenant</th>
                            <th class="p-3">Room</th>
                            <th class="p-3">Visit Date</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($recentBookings as $b)
                            <tr>
                                <td class="p-3 font-semibold text-white">{{ $b->tenant->name }}</td>
                                <td class="p-3">Room #{{ $b->room->room_number }}</td>
                                <td class="p-3 text-slate-400">{{ $b->visit_date ? $b->visit_date->format('d M, h:i A') : 'N/A' }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $b->status === 'approved' ? 'bg-emerald-500/20 text-emerald-400' : ($b->status === 'pending' ? 'bg-amber-500/20 text-amber-400' : 'bg-rose-500/20 text-rose-400') }}">
                                        {{ ucfirst($b->status) }}
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('owner.bookings.index') }}" class="text-indigo-400 hover:underline">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-4 text-center text-slate-500">No booking requests received yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Complaints Table -->
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-4 border-b border-slate-800 pb-3">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-rose-400"></i> Tenant Complaints Desk
                </h3>
                <a href="{{ route('owner.complaints.index') }}" class="text-xs text-indigo-400 hover:underline">View All</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-900/80 text-slate-400 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="p-3">Category</th>
                            <th class="p-3">Priority</th>
                            <th class="p-3">Room</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($recentComplaints as $c)
                            <tr>
                                <td class="p-3 font-semibold text-white uppercase text-[10px]">{{ $c->category }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $c->priority === 'emergency' || $c->priority === 'high' ? 'bg-rose-500/20 text-rose-400' : 'bg-indigo-500/20 text-indigo-400' }}">
                                        {{ ucfirst($c->priority) }}
                                    </span>
                                </td>
                                <td class="p-3">Room #{{ $c->room->room_number }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $c->status === 'resolved' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400' }}">
                                        {{ ucfirst($c->status) }}
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('owner.complaints.index') }}" class="text-indigo-400 hover:underline">Reply</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-4 text-center text-slate-500">No active tenant complaints.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    // Monthly Revenue ApexChart
    var optionsRevenue = {
        chart: { type: 'area', height: 240, toolbar: { show: false }, background: 'transparent' },
        theme: { mode: 'dark' },
        series: [{ name: 'Collected Rent (₹)', data: [14000, 18000, 22000, 19500, 25000, 20900] }],
        xaxis: { categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'] },
        colors: ['#6366f1'],
        stroke: { curve: 'smooth', width: 3 },
        fill: { type: 'gradient', gradient: { opacityFrom: 0.5, opacityTo: 0 } }
    };
    new ApexCharts(document.querySelector("#revenue-chart"), optionsRevenue).render();

    // Occupancy Donut Chart
    var optionsOccupancy = {
        chart: { type: 'donut', height: 240 },
        theme: { mode: 'dark' },
        series: [{{ $occupiedRooms }}, {{ $vacantRooms }}],
        labels: ['Occupied', 'Vacant'],
        colors: ['#10b981', '#6366f1'],
        legend: { position: 'bottom' }
    };
    new ApexCharts(document.querySelector("#occupancy-chart"), optionsOccupancy).render();
</script>
@endsection
