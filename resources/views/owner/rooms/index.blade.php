@extends('layouts.dashboard')

@section('title', 'Manage Rooms - RentHub')
@section('header_title', 'Rooms Management')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Your Listed Rooms ({{ $rooms->count() }})</h2>
        <a href="{{ route('owner.rooms.create') }}" class="btn-rent-primary px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Add New Room
        </a>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Room Details</th>
                        <th class="p-4">Property</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Monthly Rent</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($rooms as $r)
                        <tr>
                            <td class="p-4 flex items-center gap-3">
                                <img src="{{ Str::startsWith($r->cover_image, 'http') ? $r->cover_image : asset('storage/' . $r->cover_image) }}" class="w-12 h-12 rounded-xl object-cover">
                                <div>
                                    <span class="block font-bold text-white text-sm">{{ $r->room_name }}</span>
                                    <span class="text-slate-500 text-[11px]">Room #{{ $r->room_number }} &bull; Floor {{ $r->floor_number }}</span>
                                </div>
                            </td>
                            <td class="p-4 font-semibold text-slate-200">{{ $r->property->name ?? 'N/A' }}</td>
                            <td class="p-4 uppercase font-bold text-indigo-400 text-[11px]">{{ $r->room_type }}</td>
                            <td class="p-4 font-extrabold text-emerald-400 text-sm">₹{{ number_format($r->monthly_rent) }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $r->available_status === 'vacant' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                    {{ $r->available_status }}
                                </span>
                            </td>
                            <td class="p-4 text-right flex items-center justify-end gap-3">
                                <a href="{{ route('rooms.details', $r->id) }}" class="text-indigo-400 font-bold hover:underline" target="_blank" title="View Live"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('owner.rooms.edit', $r->id) }}" class="text-amber-400 font-bold hover:underline" title="Edit Room"><i class="fa-solid fa-pen-to-square"></i></a>
                                <form action="{{ route('owner.rooms.destroy', $r->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this room?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 font-bold hover:underline" title="Delete Room"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-slate-500">No rooms listed yet. Click "Add New Room" to publish your first room.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
