@extends('layouts.dashboard')

@section('title', 'Manage Rooms - RentHub Admin')
@section('header_title', 'All Platform Rooms')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">All Platform Listed Rooms ({{ $rooms->total() }})</h2>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Room Title</th>
                        <th class="p-4">Owner</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Monthly Rent</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">View</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($rooms as $room)
                        <tr>
                            <td class="p-4 flex items-center gap-3">
                                <img src="{{ $room->cover_image }}" class="w-10 h-10 rounded-xl object-cover">
                                <div>
                                    <span class="font-bold text-white block">{{ $room->room_name }}</span>
                                    <span class="text-slate-500 text-[10px]">Room #{{ $room->room_number }} &bull; {{ $room->property->name ?? '' }}</span>
                                </div>
                            </td>
                            <td class="p-4 font-semibold text-slate-300">{{ $room->owner->name ?? 'N/A' }}</td>
                            <td class="p-4 font-bold text-indigo-400 uppercase text-[10px]">{{ $room->room_type }}</td>
                            <td class="p-4 font-extrabold text-emerald-400">₹{{ number_format($room->monthly_rent) }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $room->available_status === 'vacant' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                    {{ $room->available_status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="{{ route('rooms.details', $room->id) }}" target="_blank" class="text-indigo-400 hover:underline">Preview</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $rooms->links() }}
        </div>
    </div>
</div>
@endsection
