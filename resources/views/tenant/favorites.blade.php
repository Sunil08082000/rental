@extends('layouts.dashboard')

@section('title', 'My Wishlist - RentHub')
@section('header_title', 'Saved Rooms & Wishlist')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Your Saved Wishlist Rooms ({{ $favorites->count() }})</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($favorites as $fav)
            @if($fav->room)
                <div class="glass-card overflow-hidden group">
                    <div class="h-44 overflow-hidden relative">
                        <img src="{{ $fav->room->cover_image }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-indigo-600 text-white font-bold text-[10px] uppercase">
                            {{ ucfirst($fav->room->room_type) }}
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-base text-white group-hover:text-indigo-400 transition-colors">{{ $fav->room->room_name }}</h3>
                        <p class="text-xs text-slate-400 mt-1 mb-3"><i class="fa-solid fa-location-dot text-indigo-400"></i> {{ $fav->room->property->area ?? '' }}, {{ $fav->room->property->city ?? '' }}</p>

                        <div class="pt-3 border-t border-slate-800 flex items-center justify-between">
                            <span class="text-lg font-extrabold text-emerald-400">₹{{ number_format($fav->room->monthly_rent) }}<span class="text-xs text-slate-500 font-normal">/mo</span></span>
                            <div class="flex items-center gap-2">
                                <form action="{{ route('tenant.favorites.toggle', $fav->room->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg bg-rose-500/20 text-rose-400 hover:bg-rose-500 hover:text-white text-xs">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                                <a href="{{ route('rooms.details', $fav->room->id) }}" class="btn-rent-primary px-3 py-1.5 rounded-lg text-xs font-bold">View</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-span-3 glass-card p-10 text-center text-slate-500">
                <i class="fa-solid fa-heart-crack text-4xl mb-3 text-slate-600"></i>
                <p>No saved rooms in your wishlist yet. Search rooms and click "Save Favorite" to bookmark.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
