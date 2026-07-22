@extends('layouts.dashboard')

@section('title', 'Manage Room Owners - RentHub Admin')
@section('header_title', 'Room Owners Directory')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Registered Room Owners ({{ $owners->total() }})</h2>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Owner Info</th>
                        <th class="p-4">Business / GST</th>
                        <th class="p-4">Properties</th>
                        <th class="p-4">Rooms</th>
                        <th class="p-4">Subscription Plan</th>
                        <th class="p-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($owners as $owner)
                        <tr>
                            <td class="p-4">
                                <span class="font-bold text-white block text-sm">{{ $owner->name }}</span>
                                <span class="text-slate-500 text-[11px]">{{ $owner->mobile }} &bull; {{ $owner->email }}</span>
                            </td>
                            <td class="p-4 text-slate-300">
                                <span class="font-semibold block">{{ $owner->business_name ?? 'N/A' }}</span>
                                <span class="text-slate-500 text-[10px]">GST: {{ $owner->gst_number ?? 'N/A' }}</span>
                            </td>
                            <td class="p-4 font-bold text-indigo-400">{{ $owner->properties->count() }} Properties</td>
                            <td class="p-4 font-bold text-purple-400">{{ $owner->rooms->count() }} Rooms</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                    {{ $owner->currentSubscription->plan->name ?? '10-Day Free Trial' }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $owner->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                    {{ $owner->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $owners->links() }}
        </div>
    </div>
</div>
@endsection
