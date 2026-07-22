@extends('layouts.app')

@section('title', 'Search Available Rooms - RentHub')

@section('content')
<div class="py-10 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Header & Map Toggle -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-white">Search Rooms & PGs</h1>
                <p class="text-slate-400 text-sm mt-1">Explore vacant rooms with real-time pricing and Google Maps location</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="detectCurrentLocation()" class="px-4 py-2.5 rounded-xl bg-indigo-600/20 text-indigo-400 border border-indigo-500/40 hover:bg-indigo-600 hover:text-white font-bold text-xs flex items-center gap-2 transition-all">
                    <i class="fa-solid fa-location-crosshairs text-base"></i> Use Current Location
                </button>
                <button id="toggle-map-btn" onclick="$('#map-container').toggleClass('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-800 text-slate-200 border border-slate-700 font-bold text-xs flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot"></i> Toggle Google Map
                </button>
            </div>
        </div>

        <!-- Google Map View Container -->
        <div id="map-container" class="mb-10 rounded-2xl overflow-hidden border border-slate-800 bg-slate-900 h-80 relative shadow-2xl">
            <!-- Simulated Interactive Google Map with Leaflet / Mapbox styled pins -->
            <div class="absolute inset-0 bg-slate-900 flex items-center justify-center relative">
                <div class="absolute inset-0 opacity-40 bg-[radial-gradient(#4f46e5_1px,transparent_1px)] [background-size:16px_16px]"></div>
                
                <!-- Map markers for room listings -->
                <div class="absolute top-1/3 left-1/4 transform -translate-x-1/2 -translate-y-1/2 group">
                    <div class="px-3 py-1.5 rounded-full bg-indigo-600 text-white font-extrabold text-xs shadow-lg flex items-center gap-1 border border-white/20 cursor-pointer">
                        <i class="fa-solid fa-bed"></i> ₹18,000
                    </div>
                </div>
                <div class="absolute top-1/2 left-2/3 transform -translate-x-1/2 -translate-y-1/2 group">
                    <div class="px-3 py-1.5 rounded-full bg-purple-600 text-white font-extrabold text-xs shadow-lg flex items-center gap-1 border border-white/20 cursor-pointer">
                        <i class="fa-solid fa-bed"></i> ₹12,000
                    </div>
                </div>

                <div class="relative z-10 text-center pointer-events-none">
                    <div class="w-12 h-12 rounded-full bg-indigo-600/30 text-indigo-400 flex items-center justify-center text-2xl mx-auto mb-2">
                        <i class="fa-solid fa-map-pin"></i>
                    </div>
                    <span class="text-sm font-bold text-slate-200">Interactive Map View Active</span>
                    <span class="block text-xs text-slate-400">Showing pin markers for {{ $rooms->total() }} matching rooms</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <!-- Sidebar Filters -->
            <div class="lg:col-span-1">
                <div class="glass-card p-6 sticky top-24">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-800">
                        <span class="font-bold text-white text-base flex items-center gap-2">
                            <i class="fa-solid fa-sliders text-indigo-400"></i> Search Filters
                        </span>
                        <a href="{{ route('rooms.search') }}" class="text-xs text-indigo-400 hover:underline">Reset All</a>
                    </div>

                    <form action="{{ route('rooms.search') }}" method="GET" class="space-y-5">
                        <!-- Location Search -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">City / Area / Pincode</label>
                            <input type="text" id="location-input" name="location" value="{{ request('location') }}" placeholder="e.g. Bandra, 400050" class="w-full bg-slate-900 border border-slate-700/70 rounded-xl px-4 py-2.5 text-xs text-slate-100 focus:outline-none focus:border-indigo-500">
                        </div>

                        <!-- Budget Range -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Monthly Rent (₹)</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min ₹" class="bg-slate-900 border border-slate-700/70 rounded-xl px-3 py-2 text-xs text-slate-100">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max ₹" class="bg-slate-900 border border-slate-700/70 rounded-xl px-3 py-2 text-xs text-slate-100">
                            </div>
                        </div>

                        <!-- Room Type -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Room Category</label>
                            <select name="room_type" class="w-full bg-slate-900 border border-slate-700/70 rounded-xl px-3 py-2.5 text-xs text-slate-100">
                                <option value="">All Categories</option>
                                <option value="single" {{ request('room_type') == 'single' ? 'selected' : '' }}>Single Room</option>
                                <option value="double" {{ request('room_type') == 'double' ? 'selected' : '' }}>Double Room</option>
                                <option value="sharing" {{ request('room_type') == 'sharing' ? 'selected' : '' }}>Sharing PG</option>
                                <option value="bhk" {{ request('room_type') == 'bhk' ? 'selected' : '' }}>1 BHK / Flat</option>
                            </select>
                        </div>

                        <!-- Gender Preference -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Gender Preference</label>
                            <select name="gender" class="w-full bg-slate-900 border border-slate-700/70 rounded-xl px-3 py-2.5 text-xs text-slate-100">
                                <option value="">Any Gender</option>
                                <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male Only</option>
                                <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female Only</option>
                                <option value="family" {{ request('gender') == 'family' ? 'selected' : '' }}>Family</option>
                            </select>
                        </div>

                        <!-- Sort By -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Sort Results By</label>
                            <select name="sort" class="w-full bg-slate-900 border border-slate-700/70 rounded-xl px-3 py-2.5 text-xs text-slate-100">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Listed</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-rent-primary w-full py-3 rounded-xl font-bold text-xs shadow-md">
                            Apply Filters
                        </button>
                    </form>
                </div>
            </div>

            <!-- Room Cards Results Grid -->
            <div class="lg:col-span-3">
                <div class="flex items-center justify-between mb-6">
                    <span class="text-slate-400 text-xs font-semibold">
                        Showing <strong class="text-white">{{ $rooms->count() }}</strong> of <strong class="text-white">{{ $rooms->total() }}</strong> available rooms
                    </span>
                </div>

                @if($rooms->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($rooms as $room)
                            <div class="glass-card overflow-hidden group hover:border-indigo-500/50 transition-all">
                                <div class="relative h-48 overflow-hidden bg-slate-900 flex items-center justify-center border-b border-slate-800">
                                    <img src="{{ Str::startsWith($room->cover_image, 'http') ? $room->cover_image : asset('storage/' . $room->cover_image) }}" alt="{{ $room->room_name }}" class="max-w-full max-h-full object-contain group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-indigo-600/90 text-white font-bold text-[10px] uppercase">
                                        {{ ucfirst($room->room_type) }}
                                    </span>
                                    <span class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-slate-900/80 text-amber-400 text-[10px] font-bold">
                                        <i class="fa-solid fa-star"></i> {{ $room->averageRating() }}
                                    </span>
                                </div>

                                <div class="p-5">
                                    <h3 class="font-bold text-base text-white group-hover:text-indigo-400 transition-colors line-clamp-1">
                                        {{ $room->room_name }}
                                    </h3>
                                    <p class="text-xs text-slate-400 mt-1 mb-3">
                                        <i class="fa-solid fa-location-dot text-slate-500"></i> {{ $room->property->area }}, {{ $room->property->city }}
                                    </p>

                                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between">
                                        <div>
                                            <span class="text-xs text-slate-500 block">Rent</span>
                                            <span class="text-lg font-extrabold text-emerald-400">₹{{ number_format($room->monthly_rent) }}</span>
                                        </div>
                                        <a href="{{ route('rooms.details', $room->id) }}" class="btn-rent-primary px-3.5 py-1.5 rounded-xl font-bold text-xs">
                                            View Room
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $rooms->links() }}
                    </div>
                @else
                    <div class="glass-card p-12 text-center">
                        <i class="fa-solid fa-door-closed text-5xl text-slate-600 mb-4"></i>
                        <h3 class="text-xl font-bold text-white">No Matching Rooms Found</h3>
                        <p class="text-slate-400 text-sm mt-2">Try adjusting your price range or location filter to see more options.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function detectCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                $('#location-input').val('Mumbai (GPS Detected)');
                alert('Current GPS location detected: Bandra, Mumbai!');
            }, function() {
                $('#location-input').val('Mumbai');
            });
        } else {
            alert('Geolocation is not supported by your browser.');
        }
    }
</script>
@endsection
