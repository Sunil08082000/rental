@extends('layouts.dashboard')

@section('title', 'Bills & Rent Payments - RentHub')
@section('header_title', 'Monthly Bills & Collections')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Generated Rent & Utility Bills</h2>
        <button type="button" class="btn-rent-primary px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2" data-bs-toggle="modal" data-bs-target="#generateBillModal">
            <i class="fa-solid fa-plus"></i> Generate Monthly Bill
        </button>
    </div>

    <!-- Generate Bill Modal -->
    <div class="modal fade" id="generateBillModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-slate-900 border border-slate-800 text-slate-200">
                <div class="modal-header border-b border-slate-800">
                    <h5 class="modal-title font-bold text-white"><i class="fa-solid fa-file-invoice-dollar text-indigo-400 mr-2"></i> Create Monthly Rent Bill</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('owner.bills.store') }}" method="POST">
                    @csrf
                    <div class="modal-body space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Select Occupied Room *</label>
                                <select name="room_id" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                    @foreach($rooms as $r)
                                        <option value="{{ $r->id }}">Room #{{ $r->room_number }} - {{ $r->property->name ?? '' }} (Rent: ₹{{ $r->monthly_rent }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Select Tenant *</label>
                                <select name="tenant_id" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                    @foreach($tenants as $t)
                                        <option value="{{ $t->tenant_user_id }}">{{ $t->tenantUser->name }} (Room #{{ $t->room->room_number ?? '' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Bill Month & Year *</label>
                                <input type="month" name="bill_month" value="{{ date('Y-m') }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Due Date *</label>
                                <input type="date" name="due_date" value="{{ date('Y-m-05') }}" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Base Monthly Rent (₹) *</label>
                                <input type="number" name="rent_amount" value="15000" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-emerald-400 font-bold">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Electricity Bill (₹)</label>
                                <input type="number" name="electricity_amount" value="1250" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Water Charge (₹)</label>
                                <input type="number" name="water_amount" value="200" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Maintenance Charge (₹)</label>
                                <input type="number" name="maintenance_amount" value="500" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-t border-slate-800">
                        <button type="submit" class="btn-rent-primary px-5 py-2.5 rounded-xl text-xs font-bold">Generate Bill & Send Notification</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bills Table -->
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Bill Number</th>
                        <th class="p-4">Tenant / Room</th>
                        <th class="p-4">Bill Month</th>
                        <th class="p-4">Total Amount</th>
                        <th class="p-4">Due Date</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Invoice PDF</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($bills as $b)
                        <tr>
                            <td class="p-4 font-mono font-bold text-white">{{ $b->bill_number }}</td>
                            <td class="p-4">
                                <span class="font-bold text-white block">{{ $b->tenant->name ?? 'N/A' }}</span>
                                <span class="text-slate-500 text-[11px]">Room #{{ $b->room->room_number ?? 'N/A' }}</span>
                            </td>
                            <td class="p-4 text-slate-400 font-semibold">{{ $b->bill_month }}</td>
                            <td class="p-4 font-extrabold text-emerald-400 text-sm">₹{{ number_format($b->total_amount) }}</td>
                            <td class="p-4 text-slate-400">{{ $b->due_date ? $b->due_date->format('d M Y') : 'N/A' }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $b->status === 'paid' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="{{ route('owner.bills.pdf', $b->id) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-indigo-600/20 text-indigo-400 hover:bg-indigo-600 hover:text-white font-bold text-xs inline-flex items-center gap-1 border border-indigo-500/30">
                                    <i class="fa-solid fa-file-pdf"></i> Download PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-6 text-center text-slate-500">No monthly bills generated yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
