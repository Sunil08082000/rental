<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rent - Modern Subscription Rental Platform')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f3ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        },
                        accent: {
                            500: '#8b5cf6',
                            600: '#7c3aed',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
        }
        .bg-gradient-rent {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #2563eb 100%);
        }
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
        }
        .glass-card-light {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 1rem;
        }
        .text-gradient {
            background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-rent-primary {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: #ffffff;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }
        .btn-rent-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.6);
            color: #ffffff;
        }
    </style>
    @yield('styles')
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-indigo-500 selection:text-white">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-slate-900/80 backdrop-blur-md border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-11 h-11 rounded-xl bg-gradient-rent flex items-center justify-center text-white text-xl font-bold shadow-lg shadow-indigo-500/30 group-hover:scale-105 transition-transform">
                            <i class="fa-solid me-0 fa-building-user"></i>
                        </div>
                        <div>
                            <span class="text-2xl font-extrabold tracking-tight text-white">Rent<span class="text-indigo-400">Hub</span></span>
                            <span class="block text-xs font-medium text-slate-400">Subscription Rental Portal</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-8 font-medium text-sm text-slate-300">
                    <a href="{{ route('home') }}" class="hover:text-indigo-400 transition-colors {{ request()->routeIs('home') ? 'text-indigo-400 font-semibold' : '' }}">Home</a>
                    <a href="{{ route('rooms.search') }}" class="hover:text-indigo-400 transition-colors {{ request()->routeIs('rooms.search') ? 'text-indigo-400 font-semibold' : '' }}">Search Rooms</a>
                    <a href="{{ route('public.about') }}" class="hover:text-indigo-400 transition-colors {{ request()->routeIs('public.about') ? 'text-indigo-400 font-semibold' : '' }}">About Us</a>
                    <a href="{{ route('public.features') }}" class="hover:text-indigo-400 transition-colors {{ request()->routeIs('public.features') ? 'text-indigo-400 font-semibold' : '' }}">Features</a>
                    <a href="{{ route('public.pricing') }}" class="hover:text-indigo-400 transition-colors {{ request()->routeIs('public.pricing') ? 'text-indigo-400 font-semibold' : '' }}">Pricing</a>
                    <a href="{{ route('public.blogs') }}" class="hover:text-indigo-400 transition-colors {{ request()->routeIs('public.blogs') ? 'text-indigo-400 font-semibold' : '' }}">Blogs</a>
                    <a href="{{ route('public.contact') }}" class="hover:text-indigo-400 transition-colors {{ request()->routeIs('public.contact') ? 'text-indigo-400 font-semibold' : '' }}">Contact</a>
                </nav>

                <!-- Auth / Profile Buttons -->
                <div class="hidden sm:flex items-center gap-4">
                    @auth
                        @if(auth()->user()->isSuperAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn-rent-primary px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2">
                                <i class="fa-solid fa-user-shield"></i> Admin Panel
                            </a>
                        @elseif(auth()->user()->isOwner())
                            <a href="{{ route('owner.dashboard') }}" class="btn-rent-primary px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2">
                                <i class="fa-solid fa-chart-line"></i> Owner Dashboard
                            </a>
                        @else
                            <a href="{{ route('tenant.dashboard') }}" class="btn-rent-primary px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2">
                                <i class="fa-solid fa-house-user"></i> My Dashboard
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700 font-medium text-sm transition-colors">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-sm transition-colors">
                            <i class="fa-solid fa-right-to-bracket mr-1"></i> Sign In
                        </a>
                        <a href="{{ route('register') }}" class="btn-rent-primary px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2">
                            <i class="fa-solid fa-user-plus"></i> Register
                        </a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-slate-400 hover:text-white text-2xl focus:outline-none">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-slate-900 border-b border-slate-800 px-4 pt-2 pb-6 space-y-3">
            <a href="{{ route('home') }}" class="block text-slate-200 font-medium py-2">Home</a>
            <a href="{{ route('rooms.search') }}" class="block text-slate-200 font-medium py-2">Search Rooms</a>
            <a href="{{ route('public.about') }}" class="block text-slate-200 font-medium py-2">About Us</a>
            <a href="{{ route('public.features') }}" class="block text-slate-200 font-medium py-2">Features</a>
            <a href="{{ route('public.pricing') }}" class="block text-slate-200 font-medium py-2">Pricing</a>
            <a href="{{ route('public.blogs') }}" class="block text-slate-200 font-medium py-2">Blogs</a>
            <a href="{{ route('public.contact') }}" class="block text-slate-200 font-medium py-2">Contact</a>
            <div class="pt-4 border-t border-slate-800 flex flex-col gap-2">
                @auth
                    <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : (auth()->user()->isSuperAdmin() ? route('admin.dashboard') : route('tenant.dashboard')) }}" class="btn-rent-primary w-full text-center py-2.5 rounded-xl font-semibold text-sm">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center py-2.5 rounded-xl bg-slate-800 text-slate-200 font-semibold text-sm">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-rent-primary w-full text-center py-2.5 rounded-xl font-semibold text-sm">Register Account</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="p-4 bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 rounded-xl flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="p-4 bg-rose-500/20 border border-rose-500/40 text-rose-300 rounded-xl flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-xl"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-800 pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-rent flex items-center justify-center text-white text-lg font-bold">
                            <i class="fa-solid fa-building-user"></i>
                        </div>
                        <span class="text-2xl font-extrabold tracking-tight text-white">Rent<span class="text-indigo-400">Hub</span></span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">
                        Next-generation subscription platform powering room owners and tenants with modern automated billing, complaints, agreements, and map-based search.
                    </p>
                    <div class="flex items-center gap-4 text-slate-400">
                        <a href="#" class="w-9 h-9 rounded-full bg-slate-900 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-9 h-9 rounded-full bg-slate-900 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="w-9 h-9 rounded-full bg-slate-900 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-9 h-9 rounded-full bg-slate-900 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold text-base mb-4">Quick Links</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li><a href="{{ route('rooms.search') }}" class="hover:text-indigo-400 transition-colors">Search Rooms</a></li>
                        <li><a href="{{ route('public.pricing') }}" class="hover:text-indigo-400 transition-colors">Subscription Plans</a></li>
                        <li><a href="{{ route('public.features') }}" class="hover:text-indigo-400 transition-colors">Owner Features</a></li>
                        <li><a href="{{ route('public.blogs') }}" class="hover:text-indigo-400 transition-colors">Rental Advice Blog</a></li>
                        <li><a href="{{ route('public.faqs') }}" class="hover:text-indigo-400 transition-colors">FAQs</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-base mb-4">Legal & Support</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li><a href="{{ route('public.privacy') }}" class="hover:text-indigo-400 transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ route('public.terms') }}" class="hover:text-indigo-400 transition-colors">Terms of Service</a></li>
                        <li><a href="{{ route('public.contact') }}" class="hover:text-indigo-400 transition-colors">Support Center</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition-colors">Report an Issue</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-base mb-4">Download App</h4>
                    <p class="text-slate-400 text-sm mb-4">Manage your rooms on the go with our top-rated mobile app.</p>
                    <div class="space-y-3">
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 hover:border-slate-700 text-white transition-all">
                            <i class="fa-brands fa-google-play text-2xl text-emerald-400"></i>
                            <div>
                                <span class="block text-xs text-slate-400">GET IT ON</span>
                                <span class="font-bold text-sm">Google Play</span>
                            </div>
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 hover:border-slate-700 text-white transition-all">
                            <i class="fa-brands fa-apple text-2xl text-slate-200"></i>
                            <div>
                                <span class="block text-xs text-slate-400">Download on the</span>
                                <span class="font-bold text-sm">App Store</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-900 text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} RentHub Rental Management Platform. All rights reserved. Designed for Desktop & Mobile.
            </div>
        </div>
    </footer>

    <!-- jQuery & Bootstrap 5 JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $('#mobile-menu-btn').on('click', function() {
            $('#mobile-menu').toggleClass('hidden');
        });
    </script>
    @yield('scripts')
</body>
</html>
