@extends('layouts.dashboard')

@section('title', 'Manage Complaints - RentHub')
@section('header_title', 'Tenant Complaints Desk')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Tenant Complaints ({{ $complaints->count() }})</h2>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Category</th>
                        <th class="p-4">Priority</th>
                        <th class="p-4">Title & Issue</th>
                        <th class="p-4">Tenant / Room</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($complaints as $c)
                        <tr>
                            <td class="p-4 font-bold text-indigo-400 uppercase text-[10px]">{{ $c->category }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $c->priority === 'emergency' || $c->priority === 'high' ? 'bg-rose-500/20 text-rose-400' : 'bg-indigo-500/20 text-indigo-400' }}">
                                    {{ $c->priority }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-white block text-sm">{{ $c->title }}</span>
                                <p class="text-slate-400 text-xs mt-0.5">{{ $c->description }}</p>
                                @if($c->owner_reply)
                                    <div class="mt-2 p-2 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 text-[11px]">
                                        <strong class="text-indigo-400">Your Response:</strong> {{ $c->owner_reply }}
                                    </div>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="font-semibold text-white block">{{ $c->tenant->name }}</span>
                                <span class="text-slate-500 text-[11px]">Room #{{ $c->room->room_number }}</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $c->status === 'resolved' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400' }}">
                                    {{ $c->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <button type="button" class="btn-rent-primary px-3 py-1.5 rounded-lg text-xs font-bold" data-bs-toggle="modal" data-bs-target="#replyModal{{ $c->id }}">
                                    Reply & Update
                                </button>

                                <!-- Reply Modal -->
                                <div class="modal fade text-left" id="replyModal{{ $c->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content bg-slate-900 border border-slate-800 text-slate-200">
                                            <div class="modal-header border-b border-slate-800">
                                                <h5 class="modal-title font-bold text-white">Reply to Complaint #{{ $c->id }}</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('owner.complaints.updateStatus', $c->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body space-y-4">
                                                    <div>
                                                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Status</label>
                                                        <select name="status" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                                            <option value="resolved" {{ $c->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                                            <option value="pending" {{ $c->status === 'pending' ? 'selected' : '' }}>In Progress / Pending</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Owner Reply Message</label>
                                                        <textarea name="owner_reply" rows="3" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white" placeholder="Plumber assigned / Technician visiting at 4 PM...">{{ $c->owner_reply }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-t border-slate-800">
                                                    <button type="submit" class="btn-rent-primary px-4 py-2 rounded-xl text-xs font-bold">Save & Notify Tenant</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-slate-500">No complaints logged by tenants.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
