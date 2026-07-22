@extends('layouts.dashboard')

@section('title', 'Manage Subscriptions - RentHub Admin')
@section('header_title', 'SaaS Plans & Owner Subscriptions')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">SaaS Subscription Plans</h2>
        <button type="button" class="btn-rent-primary px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2" data-bs-toggle="modal" data-bs-target="#createPlanModal">
            <i class="fa-solid fa-plus"></i> Create New Plan
        </button>
    </div>

    <!-- Create Plan Modal -->
    <div class="modal fade" id="createPlanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-slate-900 border border-slate-800 text-slate-200">
                <div class="modal-header border-b border-slate-800">
                    <h5 class="modal-title font-bold text-white">Create SaaS Plan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.subscriptions.plan.store') }}" method="POST">
                    @csrf
                    <div class="modal-body space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Plan Name *</label>
                            <input type="text" name="name" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white" placeholder="e.g. Enterprise Business Plan">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Price (₹) *</label>
                                <input type="number" name="price" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white" placeholder="4999">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Duration Days *</label>
                                <input type="number" name="duration_days" value="30" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Max Properties</label>
                                <input type="number" name="max_properties" value="10" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Max Rooms</label>
                                <input type="number" name="max_rooms" value="50" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-t border-slate-800">
                        <button type="submit" class="btn-rent-primary px-4 py-2 rounded-xl text-xs font-bold">Save Plan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Active Plans Matrix Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @foreach($plans as $p)
            <div class="glass-card p-6 border-l-4 border-indigo-500 relative">
                <div class="flex justify-between items-start">
                    <span class="px-2.5 py-0.5 rounded-full bg-indigo-500/20 text-indigo-400 font-bold text-[10px] uppercase">Active Plan</span>
                    <div class="flex gap-3">
                        <button type="button" class="text-indigo-400 hover:text-indigo-300 transition-colors" data-bs-toggle="modal" data-bs-target="#editPlanModal{{ $p->id }}" title="Edit Plan">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <form action="{{ route('admin.subscriptions.plan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this plan?');" class="m-0 p-0 leading-none">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300 transition-colors" title="Delete Plan">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <h3 class="font-extrabold text-white text-lg mt-2">{{ $p->name }}</h3>
                <div class="text-2xl font-black text-emerald-400 my-2">₹{{ number_format($p->price) }} <span class="text-xs text-slate-500 font-normal">/ {{ $p->duration_days }}d</span></div>
                <div class="text-xs text-slate-400 space-y-1 mt-4">
                    <div>Max {{ $p->max_properties }} Properties</div>
                    <div>Max {{ $p->max_rooms }} Rooms</div>
                </div>
            </div>

            <!-- Edit Plan Modal -->
            <div class="modal fade" id="editPlanModal{{ $p->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-slate-900 border border-slate-800 text-slate-200">
                        <div class="modal-header border-b border-slate-800">
                            <h5 class="modal-title font-bold text-white">Edit SaaS Plan</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('admin.subscriptions.plan.update', $p->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body space-y-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Plan Name *</label>
                                    <input type="text" name="name" value="{{ $p->name }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Price (₹) *</label>
                                        <input type="number" name="price" value="{{ $p->price }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Duration Days *</label>
                                        <input type="number" name="duration_days" value="{{ $p->duration_days }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Max Properties</label>
                                        <input type="number" name="max_properties" value="{{ $p->max_properties }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Max Rooms</label>
                                        <input type="number" name="max_rooms" value="{{ $p->max_rooms }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-t border-slate-800">
                                <button type="submit" class="btn-rent-primary px-4 py-2 rounded-xl text-xs font-bold">Update Plan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Owner Subscriptions Table -->
    <div class="glass-card overflow-hidden">
        <div class="p-6 border-b border-slate-800">
            <h3 class="font-bold text-white text-base">Active Room Owner Subscriptions</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Owner Name</th>
                        <th class="p-4">Subscription Plan</th>
                        <th class="p-4">Started Date</th>
                        <th class="p-4">Trial / Expiry Date</th>
                        <th class="p-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($subscriptions as $sub)
                        <tr>
                            <td class="p-4 font-bold text-white">{{ $sub->owner->name ?? 'N/A' }}</td>
                            <td class="p-4 font-semibold text-indigo-400">{{ $sub->plan->name ?? '10-Day Free Trial' }}</td>
                            <td class="p-4 text-slate-400">{{ $sub->starts_at ? $sub->starts_at->format('d M Y') : 'N/A' }}</td>
                            <td class="p-4 text-slate-400">{{ $sub->ends_at ? $sub->ends_at->format('d M Y') : ($sub->trial_ends_at ? $sub->trial_ends_at->format('d M Y') : 'N/A') }}</td>
                            <td class="p-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $sub->status === 'active' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400' }}">
                                    {{ $sub->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
