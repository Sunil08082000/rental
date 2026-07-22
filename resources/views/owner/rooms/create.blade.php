@extends('layouts.dashboard')

@section('title', 'Add New Room - RentHub')
@section('header_title', 'Create Room Listing')

@section('content')
<div class="max-w-4xl mx-auto glass-card p-8">
    <h2 class="text-xl font-bold text-white mb-6">Create New Room Listing</h2>

    <form action="{{ route('owner.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Select Property Building *</label>
                <select name="property_id" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}">{{ $prop->name }} ({{ $prop->city }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Room Number *</label>
                <input type="text" name="room_number" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white" placeholder="e.g. 101-A">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Room Display Title</label>
                <input type="text" name="room_name" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white" placeholder="e.g. Deluxe Single AC Room with Balcony">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Room Category *</label>
                <select name="room_type" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
                    <option value="single">Single Occupancy</option>
                    <option value="double">Double Sharing</option>
                    <option value="sharing">3+ Sharing PG Bed</option>
                    <option value="bhk">1 BHK / Flat</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Monthly Rent (₹) *</label>
                <input type="number" name="monthly_rent" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-emerald-400 font-bold" placeholder="15000">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Security Deposit (₹)</label>
                <input type="number" name="security_deposit" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white" placeholder="30000">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Electricity Rate (₹ / Unit)</label>
                <input type="number" name="electricity_charge" value="10" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Maintenance Charge (₹ / mo)</label>
                <input type="number" name="maintenance_charge" value="500" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
            </div>
        </div>

        <!-- Facilities Checklist -->
        <div>
            <label class="block text-xs font-bold uppercase text-slate-400 mb-2">Room Facilities & Amenities</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @php
                    $availableFacilities = ['High-Speed WiFi', 'Air Conditioner (AC)', 'Attached Bathroom', 'Geyser', 'Wooden Cupboard', 'Single/Double Bed', 'Study Table & Chair', 'Private Balcony', 'TV', 'Refrigerator', 'RO Water Purifier', 'Power Backup', 'CCTV Security'];
                @endphp
                @foreach($availableFacilities as $fac)
                    <label class="flex items-center gap-2 p-3 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 cursor-pointer hover:border-indigo-500">
                        <input type="checkbox" name="facilities[]" value="{{ $fac }}" checked class="rounded bg-slate-800 border-slate-700 text-indigo-600">
                        <span>{{ $fac }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Image Upload Area -->
        <div>
            <label class="block text-xs font-bold uppercase text-slate-400 mb-2">Room Photo Gallery (Select multiple photos)</label>
            <div class="border-2 border-dashed border-slate-700 hover:border-indigo-500 rounded-2xl p-8 text-center bg-slate-900/60 transition-colors">
                <i class="fa-solid fa-images text-4xl text-indigo-400 mb-2"></i>
                <span class="block font-bold text-white text-sm mb-4">Choose room images</span>
                <div id="images-preview" class="flex gap-2 mb-3 overflow-x-auto pb-2 hidden"></div>
                <input type="file" id="images_input" name="images[]" multiple accept="image/*" onchange="previewMultipleImages(event, 'images-preview')" class="w-full max-w-md mx-auto block bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <span class="text-xs text-slate-400 block mt-2">The first image will be used as the cover photo.</span>
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Room Description</label>
            <textarea name="description" rows="3" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white" placeholder="Describe room ambiance, ventilation, sunlight, etc..."></textarea>
        </div>

        <button type="submit" class="btn-rent-primary w-full py-4 rounded-xl font-bold text-sm shadow-xl">
            Publish Room Listing <i class="fa-solid fa-paper-plane ml-2"></i>
        </button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function previewMultipleImages(event, previewId) {
        const preview = document.getElementById(previewId);
        preview.innerHTML = ''; // clear existing
        if(event.target.files.length > 0) {
            preview.classList.remove('hidden');
            for(let i=0; i<event.target.files.length; i++) {
                const reader = new FileReader();
                reader.onload = function(e){
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'h-20 w-32 object-cover rounded-lg border border-slate-700 flex-shrink-0';
                    preview.appendChild(img);
                };
                reader.readAsDataURL(event.target.files[i]);
            }
        } else {
            preview.classList.add('hidden');
        }
    }
</script>
@endsection
