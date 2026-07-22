@extends('layouts.dashboard')

@section('title', 'My Bills & Receipts - RentHub')
@section('header_title', 'Rent & Utility Bills')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Your Monthly Rent Invoices ({{ $bills->count() }})</h2>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-900 text-slate-400 uppercase text-[10px] font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Bill Number</th>
                        <th class="p-4">Bill Month</th>
                        <th class="p-4">Rent + Utilities</th>
                        <th class="p-4">Due Date</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Action / Receipt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($bills as $b)
                        <tr>
                            <td class="p-4 font-mono font-bold text-white">{{ $b->bill_number }}</td>
                            <td class="p-4 font-semibold text-slate-200">{{ $b->bill_month }}</td>
                            <td class="p-4">
                                <span class="font-extrabold text-emerald-400 text-sm block">₹{{ number_format($b->total_amount) }}</span>
                                <span class="text-slate-500 text-[10px]">Rent: ₹{{ $b->rent_amount }} | Elec: ₹{{ $b->electricity_amount }}</span>
                            </td>
                            <td class="p-4 text-slate-400">{{ $b->due_date ? $b->due_date->format('d M Y') : 'N/A' }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $b->status === 'paid' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                @if($b->status === 'pending')
                                    <button type="button" class="btn-rent-primary px-3 py-1.5 rounded-lg text-xs font-bold" data-bs-toggle="modal" data-bs-target="#payModal{{ $b->id }}">
                                        Pay Online Now
                                    </button>

                                    <!-- Pay Modal -->
                                    <div class="modal fade text-left" id="payModal{{ $b->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content bg-slate-900 border border-slate-800 text-slate-200">
                                                <div class="modal-header border-b border-slate-800">
                                                    <h5 class="modal-title font-bold text-white">Pay Rent Bill #{{ $b->bill_number }}</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="{{ route('tenant.bills.pay', $b->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-body space-y-4">
                                                        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-center">
                                                            <span class="text-xs text-slate-400 block">Total Payment Amount</span>
                                                            <span class="text-2xl font-black text-emerald-400">₹{{ number_format($b->total_amount, 2) }}</span>
                                                        </div>

                                                        <div>
                                                            <label class="block text-xs font-bold uppercase text-slate-400 mb-2">Select Payment Method</label>
                                                            <div class="space-y-2">
                                                                <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-950 border border-slate-800 cursor-pointer">
                                                                    <input type="radio" name="payment_method" value="upi" checked class="text-indigo-600">
                                                                    <span class="font-bold text-xs text-white"><i class="fa-solid fa-mobile text-indigo-400 mr-2"></i> UPI (Google Pay, PhonePe, Paytm)</span>
                                                                </label>
                                                                <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-950 border border-slate-800 cursor-pointer">
                                                                    <input type="radio" name="payment_method" value="card" class="text-indigo-600">
                                                                    <span class="font-bold text-xs text-white"><i class="fa-regular fa-credit-card text-purple-400 mr-2"></i> Credit / Debit Card</span>
                                                                </label>
                                                                <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-950 border border-slate-800 cursor-pointer">
                                                                    <input type="radio" name="payment_method" value="netbanking" class="text-indigo-600">
                                                                    <span class="font-bold text-xs text-white"><i class="fa-solid fa-building-columns text-emerald-400 mr-2"></i> Net Banking</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-t border-slate-800">
                                                        <button type="submit" class="btn-rent-primary w-full py-3 rounded-xl text-xs font-bold">
                                                            Confirm Payment & Download Receipt
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ route('owner.bills.pdf', $b->id) }}" target="_blank" class="text-indigo-400 font-bold hover:underline text-xs flex items-center justify-end gap-1">
                                        <i class="fa-solid fa-file-pdf text-rose-400"></i> Download Receipt
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-slate-500">No rent bills found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
