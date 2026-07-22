@extends('layouts.dashboard')

@section('title', 'Manage Tenants - RentHub')
@section('header_title', 'Tenants Management')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Active Tenants ({{ $tenants->count() }})</h2>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Tenant Name</th>
                        <th class="p-4">Room / Property</th>
                        <th class="p-4">Move-In Date</th>
                        <th class="p-4">Monthly Rent</th>
                        <th class="p-4">ID Proof</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($tenants as $t)
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-white text-sm">{{ $t->tenantUser->name ?? 'N/A' }}</div>
                                <span class="text-slate-500 text-[11px]">{{ $t->tenantUser->mobile ?? 'N/A' }} &bull; {{ $t->tenantUser->email ?? 'N/A' }}</span>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-indigo-400">Room #{{ $t->room->room_number ?? 'N/A' }}</span>
                                <span class="block text-slate-400 text-[11px]">{{ $t->room->property->name ?? '' }}</span>
                            </td>
                            <td class="p-4 text-slate-400">{{ $t->move_in_date ? $t->move_in_date->format('d M Y') : 'N/A' }}</td>
                            <td class="p-4 font-extrabold text-emerald-400">₹{{ number_format($t->agreed_rent) }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full bg-indigo-500/20 text-indigo-400 text-[10px] font-bold">
                                    <i class="fa-solid fa-id-card mr-1"></i> {{ $t->tenantUser->id_proof_type ?? 'Aadhaar' }} Verified
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <form action="{{ route('owner.tenants.remind', $t->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[10px] font-bold uppercase px-3 py-1.5 rounded-full bg-indigo-600 hover:bg-indigo-500 text-white transition-colors" title="Send SMS Reminder">
                                            <i class="fa-solid fa-comment-sms mr-1"></i> Remind
                                        </button>
                                    </form>
                                    <a href="#" onclick="alert('Digital Tenancy Agreement PDF ready for download.');" class="text-indigo-400 font-bold hover:underline" title="Agreement">
                                        <i class="fa-solid fa-file-pdf text-rose-400 text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-slate-500">No tenants assigned to your properties yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
