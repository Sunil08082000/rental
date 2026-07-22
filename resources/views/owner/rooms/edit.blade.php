@extends('layouts.dashboard')

@section('title', 'Edit Room - RentHub')
@section('header_title', 'Edit Room Listing')

@section('content')
<div class="max-w-4xl mx-auto glass-card p-8">
    <h2 class="text-xl font-bold text-white mb-6">Edit Room: {{ $room->room_name }} ({{ $room->room_number }})</h2>

    <form action="{{ route('owner.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Select Property Building *</label>
                <select name="property_id" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}" {{ $room->property_id == $prop->id ? 'selected' : '' }}>{{ $prop->name }} ({{ $prop->city }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Room Number *</label>
                <input type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white" placeholder="e.g. 101-A">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Room Display Title</label>
                <input type="text" name="room_name" value="{{ old('room_name', $room->room_name) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white" placeholder="e.g. Deluxe Single AC Room with Balcony">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Room Category *</label>
                <select name="room_type" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
                    <option value="single" {{ $room->room_type == 'single' ? 'selected' : '' }}>Single Occupancy</option>
                    <option value="double" {{ $room->room_type == 'double' ? 'selected' : '' }}>Double Sharing</option>
                    <option value="sharing" {{ $room->room_type == 'sharing' ? 'selected' : '' }}>3+ Sharing PG Bed</option>
                    <option value="bhk" {{ $room->room_type == 'bhk' ? 'selected' : '' }}>1 BHK / Flat</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Available Status</label>
                <select name="available_status" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
                    <option value="vacant" {{ $room->available_status == 'vacant' ? 'selected' : '' }}>Vacant / Available</option>
                    <option value="occupied" {{ $room->available_status == 'occupied' ? 'selected' : '' }}>Occupied</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Monthly Rent (₹) *</label>
                <input type="number" name="monthly_rent" value="{{ old('monthly_rent', $room->monthly_rent) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-emerald-400 font-bold" placeholder="15000">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Security Deposit (₹)</label>
                <input type="number" name="security_deposit" value="{{ old('security_deposit', $room->security_deposit) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white" placeholder="30000">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Electricity Rate (₹ / Unit)</label>
                <input type="number" name="electricity_charge" value="{{ old('electricity_charge', $room->electricity_charge) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Maintenance Charge (₹ / mo)</label>
                <input type="number" name="maintenance_charge" value="{{ old('maintenance_charge', $room->maintenance_charge) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-400 mb-2">Room Photo Gallery (Select multiple photos to replace current ones)</label>
            @if(is_array($room->images) && count($room->images) > 0)
                <div class="flex gap-2 mb-3 overflow-x-auto pb-2">
                    @foreach($room->images as $img)
                        <img src="{{ Str::startsWith($img, 'http') ? $img : asset('storage/' . $img) }}" class="h-16 w-24 object-cover rounded-lg border border-slate-700">
                    @endforeach
                </div>
            @endif
            <div id="images-preview" class="flex gap-2 mb-3 overflow-x-auto pb-2 hidden"></div>
            <input type="file" name="images[]" multiple accept="image/*" onchange="previewMultipleImages(event, 'images-preview')" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Room Description</label>
            <textarea name="description" rows="3" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white" placeholder="Describe room ambiance, ventilation, sunlight, etc...">{{ old('description', $room->description) }}</textarea>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="btn-rent-primary flex-1 py-4 rounded-xl font-bold text-sm shadow-xl">
                Update Room Listing <i class="fa-solid fa-paper-plane ml-2"></i>
            </button>
            <a href="{{ route('owner.rooms.index') }}" class="bg-slate-700 hover:bg-slate-600 text-white flex-1 py-4 rounded-xl font-bold text-sm shadow-xl text-center flex items-center justify-center">
                Cancel
            </a>
        </div>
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
                    img.className = 'h-16 w-24 object-cover rounded-lg border border-slate-700 flex-shrink-0';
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
