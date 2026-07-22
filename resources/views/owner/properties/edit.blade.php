@extends('layouts.dashboard')

@section('title', 'Edit Property - RentHub')
@section('header_title', 'Edit Property')

@section('content')
<div class="max-w-3xl mx-auto glass-card p-8">
    <h2 class="text-xl font-bold text-white mb-6">Edit Property: {{ $property->name }}</h2>

    <form action="{{ route('owner.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Property Name *</label>
                <input type="text" name="name" value="{{ old('name', $property->name) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="e.g. Bandra Residency Heights">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Property Type *</label>
                <select name="property_type" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white">
                    <option value="apartment" {{ $property->property_type === 'apartment' ? 'selected' : '' }}>Apartment / Flat</option>
                    <option value="building" {{ $property->property_type === 'building' ? 'selected' : '' }}>Multi-Story Building</option>
                    <option value="villa" {{ $property->property_type === 'villa' ? 'selected' : '' }}>Villa / Bungalow</option>
                    <option value="house" {{ $property->property_type === 'house' ? 'selected' : '' }}>Independent House</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Full Address *</label>
                <input type="text" name="address" value="{{ old('address', $property->address) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="102 Hill Road, Next to St Andrew Church">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">City *</label>
                <input type="text" name="city" value="{{ old('city', $property->city) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="Mumbai">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Area / Locality *</label>
                <input type="text" name="area" value="{{ old('area', $property->area) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="Bandra West">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Pincode *</label>
                <input type="text" name="pincode" value="{{ old('pincode', $property->pincode) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="400050">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Cover Image (Leave empty to keep current)</label>
                <div id="image-preview" class="mb-2 {{ !$property->cover_image ? 'hidden' : '' }}">
                    <img src="{{ $property->cover_image ? (Str::startsWith($property->cover_image, 'http') ? $property->cover_image : asset('storage/' . $property->cover_image)) : '' }}" class="h-20 w-32 object-cover rounded-lg border border-slate-700" alt="Preview">
                </div>
                <input type="file" name="cover_image" accept="image/*" onchange="previewImage(event, 'image-preview')" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="Property details">{{ old('description', $property->description) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Rules</label>
                <textarea name="rules" rows="3" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="Property rules">{{ old('rules', $property->rules) }}</textarea>
            </div>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="btn-rent-primary flex-1 py-3 rounded-xl font-bold text-xs shadow-lg">
                Update Property
            </button>
            <a href="{{ route('owner.properties.index') }}" class="bg-slate-700 hover:bg-slate-600 text-white flex-1 py-3 rounded-xl font-bold text-xs shadow-lg text-center flex items-center justify-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(event, previewId) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById(previewId);
            output.querySelector('img').src = reader.result;
            output.classList.remove('hidden');
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection
