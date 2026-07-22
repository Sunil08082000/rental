@extends('layouts.dashboard')

@section('title', 'Manage Bookings - RentHub')
@section('header_title', 'Booking Requests & Visits')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Booking & Visit Requests ({{ $bookings->count() }})</h2>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Tenant</th>
                        <th class="p-4">Requested Room</th>
                        <th class="p-4">Scheduled Visit</th>
                        <th class="p-4">Move-In Date</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($bookings as $b)
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-white text-sm">{{ $b->tenant->name }}</div>
                                <span class="text-slate-500 text-[11px]">{{ $b->tenant->mobile }}</span>
                            </td>
                            <td class="p-4 font-semibold text-slate-200">
                                Room #{{ $b->room->room_number }} (₹{{ number_format($b->room->monthly_rent) }})
                            </td>
                            <td class="p-4 text-slate-400">{{ $b->visit_date ? $b->visit_date->format('d M Y, h:i A') : 'N/A' }}</td>
                            <td class="p-4 text-slate-400">{{ $b->move_in_date ? $b->move_in_date->format('d M Y') : 'N/A' }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $b->status === 'approved' ? 'bg-emerald-500/20 text-emerald-400' : ($b->status === 'pending' ? 'bg-amber-500/20 text-amber-400' : 'bg-rose-500/20 text-rose-400') }}">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-2">
                                @if($b->status === 'pending')
                                    <form action="{{ route('owner.bookings.updateStatus', $b->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-[10px]">
                                            Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('owner.bookings.updateStatus', $b->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-bold text-[10px]">
                                            Reject
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-500 text-[11px]">Processed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-slate-500">No booking requests received yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
