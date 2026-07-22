@extends('layouts.app')

@section('title', 'RentHub - Modern Subscription Rental Management & Room Finder')

@section('content')
<!-- Hero Section -->
<div class="relative overflow-hidden py-20 lg:py-28 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950">
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-indigo-600/20 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="px-4 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 text-xs font-bold uppercase tracking-wider inline-flex items-center gap-2 mb-4">
                <i class="fa-solid fa-sparkles text-amber-400"></i> Next-Gen Subscription Rental Website
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight mb-6">
                Find Your Ideal Room or <span class="text-gradient">Manage Rentals</span> Effortlessly
            </h1>
            <p class="text-slate-400 text-base sm:text-lg leading-relaxed">
                Connect directly with property owners, automate monthly rent & utility bills, manage complaints in real-time, and search nearby rooms with Google Maps integration.
            </p>
        </div>

        <!-- Glassmorphism Search Bar -->
        <div class="max-w-5xl mx-auto">
            <div class="glass-card p-4 sm:p-6 shadow-2xl border border-slate-700/60">
                <form action="{{ route('rooms.search') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5"><i class="fa-solid fa-location-dot text-indigo-400 mr-1"></i> Location / City</label>
                        <input type="text" name="location" placeholder="e.g. Bandra West, Mumbai" class="w-full bg-slate-900 border border-slate-700/70 rounded-xl px-4 py-3 text-base md:text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5"><i class="fa-solid fa-door-open text-purple-400 mr-1"></i> Room Type</label>
                        <select name="room_type" class="w-full bg-slate-900 border border-slate-700/70 rounded-xl px-4 py-3 text-base md:text-sm text-slate-100 focus:outline-none focus:border-indigo-500">
                            <option value="">All Types (Single, Double, PG)</option>
                            <option value="single">Single Room</option>
                            <option value="double">Double Room</option>
                            <option value="sharing">Sharing PG</option>
                            <option value="bhk">1 BHK / Apartment</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5"><i class="fa-solid fa-indian-rupee-sign text-emerald-400 mr-1"></i> Max Rent Budget</label>
                        <select name="max_price" class="w-full bg-slate-900 border border-slate-700/70 rounded-xl px-4 py-3 text-base md:text-sm text-slate-100 focus:outline-none focus:border-indigo-500">
                            <option value="">Any Budget</option>
                            <option value="10000">Under ₹10,000 / mo</option>
                            <option value="15000">Under ₹15,000 / mo</option>
                            <option value="25000">Under ₹25,000 / mo</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn-rent-primary w-full py-3.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 shadow-lg">
                            <i class="fa-solid fa-magnifying-glass"></i> Search Rooms
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- KPI Metrics Strip -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto mt-16 text-center">
            <div class="p-4 rounded-2xl bg-slate-900/40 border border-slate-800">
                <span class="block text-3xl font-extrabold text-white">5,000+</span>
                <span class="text-xs text-slate-400 font-medium">Verified Rooms</span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-900/40 border border-slate-800">
                <span class="block text-3xl font-extrabold text-indigo-400">1,200+</span>
                <span class="text-xs text-slate-400 font-medium">Active Room Owners</span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-900/40 border border-slate-800">
                <span class="block text-3xl font-extrabold text-purple-400">99.4%</span>
                <span class="text-xs text-slate-400 font-medium">On-Time Rent Collection</span>
            </div>
            <div class="p-4 rounded-2xl bg-slate-900/40 border border-slate-800">
                <span class="block text-3xl font-extrabold text-emerald-400">4.9 ★</span>
                <span class="text-xs text-slate-400 font-medium">Tenant Satisfaction</span>
            </div>
        </div>
    </div>
</div>

<!-- Featured Rooms Section -->
<div class="py-16 bg-slate-900 border-t border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="text-indigo-400 font-bold text-xs uppercase tracking-wider">Top Rated Accommodations</span>
                <h2 class="text-3xl font-extrabold text-white mt-1">Featured Available Rooms</h2>
            </div>
            <a href="{{ route('rooms.search') }}" class="mt-4 md:mt-0 text-indigo-400 hover:text-indigo-300 text-sm font-bold flex items-center gap-2">
                Explore All Rooms <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredRooms as $room)
                <div class="glass-card overflow-hidden group hover:border-indigo-500/50 transition-all duration-300">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ $room->cover_image }}" alt="{{ $room->room_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-indigo-600/90 text-white font-bold text-xs uppercase tracking-wider">
                            {{ ucfirst($room->room_type) }}
                        </span>
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-slate-900/80 backdrop-blur-md text-amber-400 text-xs font-bold flex items-center gap-1">
                            <i class="fa-solid fa-star"></i> {{ $room->averageRating() }}
                        </span>
                    </div>

                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-bold text-lg text-white group-hover:text-indigo-400 transition-colors line-clamp-1">
                                {{ $room->room_name }}
                            </h3>
                        </div>
                        <p class="text-xs text-slate-400 mb-4 flex items-center gap-1">
                            <i class="fa-solid fa-building text-slate-500"></i> {{ $room->property->name }} &bull; {{ $room->property->area }}, {{ $room->property->city }}
                        </p>

                        <div class="flex flex-wrap gap-2 mb-6 text-[11px] text-slate-300">
                            @foreach(array_slice($room->facilities ?? [], 0, 4) as $facility)
                                <span class="px-2.5 py-1 rounded-md bg-slate-800 border border-slate-700/60"><i class="fa-solid fa-check text-emerald-400 mr-1"></i> {{ $facility }}</span>
                            @endforeach
                        </div>

                        <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                            <div>
                                <span class="text-xs text-slate-400 block">Monthly Rent</span>
                                <span class="text-xl font-extrabold text-emerald-400">₹{{ number_format($room->monthly_rent) }}</span> <span class="text-xs text-slate-500">/mo</span>
                            </div>
                            <a href="{{ route('rooms.details', $room->id) }}" class="btn-rent-primary px-4 py-2 rounded-xl font-bold text-xs flex items-center gap-2">
                                View Details <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Popular Cities Grid -->
<div class="py-16 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl font-extrabold text-white">Popular Rental Cities</h2>
            <p class="text-slate-400 text-sm mt-2">Explore premium room listings across India's top metropolitan hubs</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
            @foreach($cities as $city)
                <a href="{{ route('rooms.search', ['city' => $city->name]) }}" class="relative h-64 rounded-2xl overflow-hidden group shadow-xl">
                    <img src="{{ $city->image }}" alt="{{ $city->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-400 block">{{ $city->state }}</span>
                        <h3 class="text-2xl font-extrabold text-white group-hover:text-indigo-300 transition-colors">{{ $city->name }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- How It Works Section -->
<div class="py-20 bg-slate-900 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-purple-400 font-bold text-xs uppercase tracking-wider">Simple & Transparent</span>
            <h2 class="text-3xl font-extrabold text-white mt-1">How RentHub Works</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="glass-card p-8 text-center relative">
                <div class="w-16 h-16 rounded-2xl bg-indigo-500/20 text-indigo-400 text-2xl font-bold flex items-center justify-center mx-auto mb-6">
                    1
                </div>
                <h3 class="font-bold text-xl text-white mb-3">Search & Filter Rooms</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Filter by exact location, budget, room type (Single, Double, PG), gender preferences, and facilities. View map locations.
                </p>
            </div>

            <div class="glass-card p-8 text-center relative">
                <div class="w-16 h-16 rounded-2xl bg-purple-500/20 text-purple-400 text-2xl font-bold flex items-center justify-center mx-auto mb-6">
                    2
                </div>
                <h3 class="font-bold text-xl text-white mb-3">Schedule Visit & Book</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Contact room owners directly via WhatsApp/Call or schedule an in-person room visit with real-time confirmation.
                </p>
            </div>

            <div class="glass-card p-8 text-center relative">
                <div class="w-16 h-16 rounded-2xl bg-emerald-500/20 text-emerald-400 text-2xl font-bold flex items-center justify-center mx-auto mb-6">
                    3
                </div>
                <h3 class="font-bold text-xl text-white mb-3">Automated Bills & Stay</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Receive digital monthly rent and utility invoices, pay online via UPI, download receipts, and lodge maintenance complaints.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Download Mobile App Banner -->
<div class="py-16 bg-gradient-rent relative overflow-hidden text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
        <div class="max-w-xl">
            <span class="px-3 py-1 rounded-full bg-white/20 text-white text-xs font-bold uppercase tracking-wider mb-3 inline-block">Mobile Experience</span>
            <h2 class="text-3xl sm:text-4xl font-black mb-4">Manage Your Rental Life Anywhere, Anytime</h2>
            <p class="text-indigo-100 text-sm leading-relaxed mb-6">
                Receive instant WhatsApp push notifications for rent due reminders, owner approvals, and instant payment receipts.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#" class="px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-950 text-white font-bold text-sm flex items-center gap-3">
                    <i class="fa-brands fa-google-play text-emerald-400 text-2xl"></i> Google Play Store
                </a>
                <a href="#" class="px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-950 text-white font-bold text-sm flex items-center gap-3">
                    <i class="fa-brands fa-apple text-2xl"></i> Apple App Store
                </a>
            </div>
        </div>

        <div class="w-72 h-72 rounded-3xl bg-slate-900/40 p-4 border border-white/20 flex flex-col justify-between shadow-2xl">
            <div class="flex items-center justify-between">
                <span class="font-bold text-xs text-indigo-200">RentHub Mobile App</span>
                <i class="fa-solid fa-wifi text-emerald-400 text-xs"></i>
            </div>
            <div class="my-auto text-center">
                <i class="fa-solid fa-mobile-screen text-6xl text-white mb-2"></i>
                <div class="font-extrabold text-base">Instant Bill Receipts</div>
                <div class="text-xs text-indigo-200">OTP Auth & Real-Time Reminders</div>
            </div>
            <div class="h-2 w-24 bg-white/30 rounded-full mx-auto"></div>
        </div>
    </div>
</div>
@endsection
