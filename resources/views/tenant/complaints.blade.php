@extends('layouts.dashboard')

@section('title', 'Lodge Complaint - RentHub')
@section('header_title', 'Tenant Maintenance Desk')

@section('content')
<div class="space-y-6">

    <!-- New Complaint Form Box -->
    <div class="glass-card p-6">
        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
            <i class="fa-solid fa-headset text-indigo-400"></i> Lodge a New Maintenance Issue / Complaint
        </h3>

        @if($tenantRecord)
            <form action="{{ route('tenant.complaints.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Issue Category *</label>
                        <select name="category" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white">
                            <option value="electricity">Electricity / Power Outage</option>
                            <option value="water">Plumbing / Water Leakage</option>
                            <option value="internet">WiFi / Broadband Issue</option>
                            <option value="cleaning">Housekeeping / Dustbin</option>
                            <option value="security">Main Gate / Security</option>
                            <option value="parking">Vehicle Parking</option>
                            <option value="furniture">Furniture & Appliance Repairs</option>
                            <option value="other">Other Issue</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Priority Level *</label>
                        <select name="priority" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white">
                            <option value="low">Low Priority</option>
                            <option value="medium" selected>Medium Priority</option>
                            <option value="high">High Priority</option>
                            <option value="emergency">Emergency Priority</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Issue Summary Title *</label>
                        <input type="text" name="title" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white" placeholder="e.g. Bathroom Tap Leaking / WiFi Not Working">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Detailed Description *</label>
                        <textarea name="description" rows="3" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white" placeholder="Describe the issue clearly for the property owner..."></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-rent-primary px-6 py-3 rounded-xl font-bold text-xs shadow-lg">
                    Submit Complaint to Owner <i class="fa-solid fa-paper-plane ml-1"></i>
                </button>
            </form>
        @else
            <div class="p-4 bg-amber-500/10 border border-amber-500/30 text-amber-300 rounded-xl text-xs">
                You must be assigned to an active rented room to lodge complaints with a property owner.
            </div>
        @endif
    </div>

    <!-- Complaints History Table -->
    <div class="glass-card p-6">
        <h3 class="text-base font-bold text-white mb-4">Your Complaint History</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-3">Category</th>
                        <th class="p-3">Priority</th>
                        <th class="p-3">Issue Title</th>
                        <th class="p-3">Owner Response</th>
                        <th class="p-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($complaints as $c)
                        <tr>
                            <td class="p-3 uppercase font-bold text-indigo-400 text-[10px]">{{ $c->category }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $c->priority === 'emergency' || $c->priority === 'high' ? 'bg-rose-500/20 text-rose-400' : 'bg-indigo-500/20 text-indigo-400' }}">
                                    {{ $c->priority }}
                                </span>
                            </td>
                            <td class="p-3 font-semibold text-white">{{ $c->title }}</td>
                            <td class="p-3 text-slate-400">{{ $c->owner_reply ?? 'Awaiting owner response...' }}</td>
                            <td class="p-3 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $c->status === 'resolved' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400' }}">
                                    {{ $c->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-4 text-center text-slate-500">No complaints submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
