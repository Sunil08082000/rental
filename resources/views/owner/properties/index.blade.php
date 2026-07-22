@extends('layouts.dashboard')

@section('title', 'My Properties - RentHub')
@section('header_title', 'Properties Management')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Your Listed Properties ({{ $properties->count() }})</h2>
        <a href="{{ route('owner.properties.create') }}" class="btn-rent-primary px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Add New Property
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($properties as $property)
            <div class="glass-card overflow-hidden group">
                <div class="h-44 overflow-hidden relative bg-slate-900 flex items-center justify-center border-b border-slate-800">
                    <img src="{{ Str::startsWith($property->cover_image, 'http') ? $property->cover_image : asset('storage/' . $property->cover_image) }}" class="max-w-full max-h-full object-contain group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-indigo-600 text-white font-bold text-[10px] uppercase">
                        {{ ucfirst($property->property_type) }}
                    </span>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-white group-hover:text-indigo-400 transition-colors">{{ $property->name }}</h3>
                    <p class="text-xs text-slate-400 mt-1 mb-3"><i class="fa-solid fa-location-dot text-indigo-400"></i> {{ $property->address }}, {{ $property->city }} ({{ $property->pincode }})</p>

                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-xs text-slate-300">
                        <span><strong class="text-white">{{ $property->rooms_count }}</strong> Total Rooms</span>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('owner.rooms.create') }}?property_id={{ $property->id }}" class="text-indigo-400 font-bold hover:underline" title="Add Room"><i class="fa-solid fa-plus"></i></a>
                            <a href="{{ route('owner.properties.edit', $property->id) }}" class="text-amber-400 font-bold hover:underline" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form action="{{ route('owner.properties.destroy', $property->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this property? This will also delete all rooms associated with it.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 font-bold hover:underline" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 glass-card p-10 text-center text-slate-400">
                <i class="fa-solid fa-building-circle-exclamation text-4xl mb-3 text-slate-600"></i>
                <p>No properties added yet. Click "Add New Property" to get started.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
