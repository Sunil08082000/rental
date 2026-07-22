@extends('layouts.app')

@section('title', $room->room_name . ' - RentHub')

@section('content')
<div class="py-10 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Top Breadcrumbs & Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <a href="{{ route('rooms.search') }}" class="hover:text-white">Rooms</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-indigo-400 font-semibold">{{ $room->room_name }}</span>
            </div>

            <div class="flex items-center gap-3">
                <!-- Wishlist Toggle -->
                @auth
                    @if(auth()->user()->isTenant())
                        <form action="{{ route('tenant.favorites.toggle', $room->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl {{ $isWishlisted ? 'bg-rose-500/20 text-rose-400 border border-rose-500/40' : 'bg-slate-800 text-slate-300' }} font-bold text-xs flex items-center gap-2">
                                <i class="fa-solid fa-heart"></i> {{ $isWishlisted ? 'Saved in Wishlist' : 'Save Favorite' }}
                            </button>
                        </form>
                    @endif
                @endauth
                <button onclick="navigator.clipboard.writeText(window.location.href); alert('Room link copied to clipboard!');" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:text-white font-bold text-xs flex items-center gap-2">
                    <i class="fa-solid fa-share-nodes"></i> Share
                </button>
            </div>
        </div>

        <!-- Room Image Gallery & Slider -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-10">
            <div class="lg:col-span-2 rounded-2xl overflow-hidden h-96 relative group bg-slate-900/50 flex items-center justify-center backdrop-blur-sm border border-slate-800">
                <img id="main-gallery-img" src="{{ Str::startsWith($room->cover_image, 'http') ? $room->cover_image : asset('storage/' . $room->cover_image) }}" alt="{{ $room->room_name }}" class="max-w-full max-h-full object-contain transition-all duration-300">
                <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-indigo-600 text-white font-extrabold text-xs uppercase z-10 shadow-lg">
                    {{ ucfirst($room->room_type) }} &bull; Available
                </span>
            </div>
            <div class="grid grid-cols-2 gap-4 h-96">
                @foreach(array_slice($room->images ?? [$room->cover_image], 0, 4) as $img)
                    @php $imgSrc = Str::startsWith($img, 'http') ? $img : asset('storage/' . $img); @endphp
                    <div class="rounded-xl overflow-hidden h-44 cursor-pointer hover:opacity-80 transition-opacity bg-slate-900/50 flex items-center justify-center border border-slate-800" onclick="$('#main-gallery-img').attr('src', '{{ $imgSrc }}')">
                        <img src="{{ $imgSrc }}" class="w-full h-full object-cover">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Main Details Content & Booking Sidebar -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            <!-- Left Main Details Column -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Overview Header -->
                <div class="glass-card p-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-4 mb-4">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $room->room_name }}</h1>
                            <p class="text-slate-400 text-sm mt-1 flex items-center gap-2">
                                <i class="fa-solid fa-building text-indigo-400"></i> {{ $room->property->name }} &bull; {{ $room->property->address }}, {{ $room->property->city }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl sm:text-3xl font-black text-emerald-400">₹{{ number_format($room->monthly_rent) }}</span>
                            <span class="text-xs text-slate-500 block">per month</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                        <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800">
                            <span class="text-xs text-slate-500 block">Security Deposit</span>
                            <span class="font-bold text-white text-sm">₹{{ number_format($room->security_deposit) }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800">
                            <span class="text-xs text-slate-500 block">Room Size</span>
                            <span class="font-bold text-white text-sm">{{ $room->room_size ?? '250 sqft' }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800">
                            <span class="text-xs text-slate-500 block">Max Occupancy</span>
                            <span class="font-bold text-white text-sm">{{ $room->max_occupancy }} Person</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800">
                            <span class="text-xs text-slate-500 block">Available From</span>
                            <span class="font-bold text-indigo-400 text-sm">{{ $room->available_from ? $room->available_from->format('d M Y') : 'Immediately' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Room Description -->
                <div class="glass-card p-6">
                    <h3 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-align-left text-indigo-400"></i> Room Description
                    </h3>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        {{ $room->description }}
                    </p>
                </div>

                <!-- Facilities Checklist -->
                <div class="glass-card p-6">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-purple-400"></i> Room Facilities & Amenities
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($room->facilities ?? ['WiFi', 'AC', 'Parking', 'Kitchen', 'Attached Bathroom'] as $fac)
                            <div class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-900/70 border border-slate-800 text-xs font-semibold text-slate-200">
                                <i class="fa-solid fa-circle-check text-emerald-400"></i> {{ $fac }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Google Map Embed & Nearby Places -->
                <div class="glass-card p-6">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-map-location-dot text-rose-400"></i> Location & Nearby Places
                    </h3>
                    <div class="h-64 rounded-xl overflow-hidden bg-slate-900 border border-slate-800 relative flex items-center justify-center mb-6">
                        <div class="absolute inset-0 opacity-30 bg-[radial-gradient(#6366f1_1px,transparent_1px)] [background-size:16px_16px]"></div>
                        <div class="text-center p-4">
                            <i class="fa-solid fa-location-dot text-4xl text-rose-500 mb-2"></i>
                            <span class="block font-bold text-white text-sm">{{ $room->property->name }}</span>
                            <span class="text-xs text-slate-400">{{ $room->property->address }}, {{ $room->property->city }} (Lat: {{ $room->property->lat ?? 19.0596 }}, Lng: {{ $room->property->lng ?? 72.8295 }})</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                        <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800 text-center">
                            <i class="fa-solid fa-train text-indigo-400 text-lg mb-1 block"></i>
                            <span class="text-slate-400 block">Metro Station</span>
                            <span class="font-bold text-white">400m Away</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800 text-center">
                            <i class="fa-solid fa-hospital text-rose-400 text-lg mb-1 block"></i>
                            <span class="text-slate-400 block">Hospital</span>
                            <span class="font-bold text-white">1.2 km</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800 text-center">
                            <i class="fa-solid fa-cart-shopping text-emerald-400 text-lg mb-1 block"></i>
                            <span class="text-slate-400 block">Supermarket</span>
                            <span class="font-bold text-white">150m</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800 text-center">
                            <i class="fa-solid fa-plane text-amber-400 text-lg mb-1 block"></i>
                            <span class="text-slate-400 block">Airport</span>
                            <span class="font-bold text-white">8.5 km</span>
                        </div>
                    </div>
                </div>

                <!-- Customer Reviews -->
                <div class="glass-card p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <i class="fa-solid fa-comments text-amber-400"></i> Tenant Reviews ({{ $room->reviews->count() }})
                        </h3>
                        <span class="text-amber-400 font-bold text-sm flex items-center gap-1">
                            <i class="fa-solid fa-star"></i> {{ $room->averageRating() }} / 5.0
                        </span>
                    </div>

                    <div class="space-y-4">
                        @forelse($room->reviews as $rev)
                            <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-bold text-white text-sm">{{ $rev->tenant->name ?? 'Verified Tenant' }}</span>
                                    <div class="text-amber-400 text-xs">
                                        @for($i=1; $i<=5; $i++)
                                            <i class="fa-{{ $i <= $rev->rating ? 'solid' : 'regular' }} fa-star"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-slate-300 text-xs leading-relaxed">{{ $rev->comment }}</p>
                            </div>
                        @empty
                            <p class="text-slate-500 text-xs text-center py-4">No reviews written for this room yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Booking & Owner Sidebar -->
            <div class="lg:col-span-1">
                <div class="glass-card p-6 sticky top-24 space-y-6">

                    <!-- Owner Profile Box -->
                    <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-rent flex items-center justify-center text-white font-bold text-xl">
                            {{ strtoupper(substr($room->owner->name, 0, 1)) }}
                        </div>
                        <div>
                            <span class="block font-bold text-white text-sm">{{ $room->owner->name }}</span>
                            <span class="text-xs text-slate-400 block">Verified Room Owner</span>
                            <span class="text-[11px] text-emerald-400 font-semibold flex items-center gap-1 mt-0.5"><i class="fa-solid fa-shield-check"></i> Identity Verified</span>
                        </div>
                    </div>

                    <!-- Instant Communication Buttons -->
                    <div class="space-y-3">
                        <a href="tel:{{ $room->owner->mobile }}" class="w-full py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs flex items-center justify-center gap-2 border border-slate-700 transition-colors">
                            <i class="fa-solid fa-phone text-emerald-400"></i> Call Owner: {{ $room->owner->mobile }}
                        </a>

                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $room->owner->mobile) }}?text=Hi%20{{ urlencode($room->owner->name) }},%20I%20am%20interested%20in%20booking%20Room%20{{ urlencode($room->room_number) }}" target="_blank" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs flex items-center justify-center gap-2 transition-colors shadow-lg">
                            <i class="fa-brands fa-whatsapp text-lg"></i> Instant WhatsApp Chat
                        </a>
                    </div>

                    <div class="border-t border-slate-800 pt-4">
                        <h4 class="font-bold text-white text-sm mb-3">Book Room / Schedule Visit</h4>
                        @auth
                            @if(auth()->user()->isTenant())
                                <form action="{{ route('tenant.bookRoom', $room->id) }}" method="POST" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Preferred Visit Date</label>
                                        <input type="datetime-local" name="visit_date" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Target Move-In Date</label>
                                        <input type="date" name="move_in_date" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white">
                                    </div>
                                    <button type="submit" class="btn-rent-primary w-full py-3 rounded-xl font-bold text-xs shadow-lg">
                                        Send Booking Request
                                    </button>
                                </form>
                            @else
                                <div class="p-3 bg-amber-500/10 border border-amber-500/30 text-amber-300 rounded-xl text-xs text-center">
                                    You are logged in as {{ ucfirst(auth()->user()->role) }}. Switch to a Tenant account to send booking requests.
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-rent-primary w-full py-3 rounded-xl font-bold text-xs flex items-center justify-center gap-2">
                                Login to Book Room
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
