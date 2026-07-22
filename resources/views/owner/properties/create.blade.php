@extends('layouts.dashboard')

@section('title', 'Add New Property - RentHub')
@section('header_title', 'Create Property')

@section('content')
<div class="max-w-3xl mx-auto glass-card p-8">
    <h2 class="text-xl font-bold text-white mb-6">Add New Property Building / Apartment</h2>

    <form action="{{ route('owner.properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Property Name *</label>
                <input type="text" name="name" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="e.g. Bandra Residency Heights">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Property Type *</label>
                <select name="property_type" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white">
                    <option value="apartment">Apartment / Flat</option>
                    <option value="building">Multi-Story Building</option>
                    <option value="villa">Villa / Bungalow</option>
                    <option value="house">Independent House</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Full Address *</label>
                <input type="text" name="address" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="102 Hill Road, Next to St Andrew Church">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">City *</label>
                <input type="text" name="city" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="Mumbai">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Area / Locality *</label>
                <input type="text" name="area" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white" placeholder="Bandra West">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Cover Image</label>
                <div id="image-preview" class="mb-2 hidden">
                    <img src="" class="h-20 w-32 object-cover rounded-lg border border-slate-700" alt="Preview">
                </div>
                <input type="file" name="cover_image" accept="image/*" onchange="previewImage(event, 'image-preview')" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
        </div>

        <button type="submit" class="btn-rent-primary w-full py-3 rounded-xl font-bold text-xs shadow-lg mt-6">
            Save Property
        </button>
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
