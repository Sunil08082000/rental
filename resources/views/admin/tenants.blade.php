@extends('layouts.dashboard')

@section('title', 'Manage Tenants - RentHub Admin')
@section('header_title', 'Tenant Directory')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Registered Tenants ({{ $tenants->total() }})</h2>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Tenant Name</th>
                        <th class="p-4">Contact Info</th>
                        <th class="p-4">Rented Room</th>
                        <th class="p-4">ID Proof</th>
                        <th class="p-4 text-right">Account Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($tenants as $tenant)
                        <tr>
                            <td class="p-4 font-bold text-white text-sm">{{ $tenant->name }}</td>
                            <td class="p-4 text-slate-400">{{ $tenant->mobile }} &bull; {{ $tenant->email }}</td>
                            <td class="p-4">
                                <span class="font-bold text-indigo-400">Room #{{ $tenant->tenantRecord->room->room_number ?? 'N/A' }}</span>
                                <span class="block text-slate-500 text-[10px]">{{ $tenant->tenantRecord->room->property->name ?? '' }}</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full bg-indigo-500/20 text-indigo-400 font-bold text-[10px]">
                                    <i class="fa-solid fa-id-card mr-1"></i> {{ $tenant->id_proof_type ?? 'Aadhaar' }} Verified
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $tenant->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                    {{ $tenant->is_active ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $tenants->links() }}
        </div>
    </div>
</div>
@endsection
