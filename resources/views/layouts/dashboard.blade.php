<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - RentHub SaaS')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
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
            background-color: #0b0f19;
            color: #f1f5f9;
        }
        .bg-gradient-rent {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #2563eb 100%);
        }
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1rem;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            color: #94a3b8;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(99, 102, 241, 0.15);
            color: #818cf8;
            border-left: 3px solid #6366f1;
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
<body class="min-h-screen flex flex-col antialiased">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-slate-900 border-r border-slate-800 flex flex-col flex-shrink-0 transition-all duration-300 z-40">
            <!-- Brand header -->
            <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-rent flex items-center justify-center text-white text-lg font-bold shadow-lg shadow-indigo-500/30">
                        <i class="fa-solid fa-building-user"></i>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-white">Rent<span class="text-indigo-400">Hub</span></span>
                </a>
                <button id="close-sidebar-btn" class="md:hidden text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <!-- Role Badge -->
            <div class="px-6 py-4 border-b border-slate-800/60">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/60 border border-slate-700/50">
                    <div class="w-9 h-9 rounded-lg bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold overflow-hidden">
                        @if(auth()->user()->avatar)
                            <img src="{{ Str::startsWith(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset('storage/' . auth()->user()->avatar) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        @endif
                    </div>
                    <div class="truncate">
                        <span class="block text-sm font-semibold text-white truncate">{{ auth()->user()->name ?? 'User' }}</span>
                        <span class="inline-block px-2 py-0.5 text-[10px] uppercase font-bold tracking-wider rounded-md {{ auth()->user()->isSuperAdmin() ? 'bg-purple-500/20 text-purple-400' : (auth()->user()->isOwner() ? 'bg-indigo-500/20 text-indigo-400' : 'bg-emerald-500/20 text-emerald-400') }}">
                            {{ str_replace('_', ' ', auth()->user()->role) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 overflow-y-auto space-y-1">
                @if(auth()->user()->isOwner())
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 mb-2">Owner Panel</div>
                    <a href="{{ route('owner.dashboard') }}" class="sidebar-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
                    </a>
                    <a href="{{ route('owner.properties.index') }}" class="sidebar-link {{ request()->routeIs('owner.properties.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-building w-5"></i> Properties
                    </a>
                    <a href="{{ route('owner.rooms.index') }}" class="sidebar-link {{ request()->routeIs('owner.rooms.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-door-open w-5"></i> Rooms
                    </a>
                    <a href="{{ route('owner.tenants.index') }}" class="sidebar-link {{ request()->routeIs('owner.tenants.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users w-5"></i> Tenants
                    </a>
                    <a href="{{ route('owner.bookings.index') }}" class="sidebar-link {{ request()->routeIs('owner.bookings.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-calendar-check w-5"></i> Bookings
                    </a>
                    <a href="{{ route('owner.bills.index') }}" class="sidebar-link {{ request()->routeIs('owner.bills.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-invoice-dollar w-5"></i> Bills & Payments
                    </a>
                    <a href="{{ route('owner.complaints.index') }}" class="sidebar-link {{ request()->routeIs('owner.complaints.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-triangle-exclamation w-5"></i> Complaints
                    </a>
                    <a href="{{ route('owner.subscription') }}" class="sidebar-link {{ request()->routeIs('owner.subscription') ? 'active' : '' }}">
                        <i class="fa-solid fa-crown w-5 text-amber-400"></i> My Subscription
                    </a>
                    <a href="{{ route('owner.profile') }}" class="sidebar-link {{ request()->routeIs('owner.profile') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-circle w-5"></i> My Profile
                    </a>

                @elseif(auth()->user()->isTenant())
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 mb-2">Tenant Panel</div>
                    <a href="{{ route('tenant.dashboard') }}" class="sidebar-link {{ request()->routeIs('tenant.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-house-user w-5"></i> Dashboard
                    </a>
                    <a href="{{ route('rooms.search') }}" class="sidebar-link {{ request()->routeIs('rooms.search') ? 'active' : '' }}">
                        <i class="fa-solid fa-magnifying-glass w-5"></i> Find Rooms
                    </a>
                    <a href="{{ route('tenant.bills') }}" class="sidebar-link {{ request()->routeIs('tenant.bills') ? 'active' : '' }}">
                        <i class="fa-solid fa-receipt w-5"></i> Pay Bills & Receipts
                    </a>
                    <a href="{{ route('tenant.complaints') }}" class="sidebar-link {{ request()->routeIs('tenant.complaints') ? 'active' : '' }}">
                        <i class="fa-solid fa-headset w-5"></i> My Complaints
                    </a>
                    <a href="{{ route('tenant.favorites') }}" class="sidebar-link {{ request()->routeIs('tenant.favorites') ? 'active' : '' }}">
                        <i class="fa-solid fa-heart w-5 text-rose-400"></i> Wishlist
                    </a>
                    <a href="{{ route('tenant.profile') }}" class="sidebar-link {{ request()->routeIs('tenant.profile') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-circle w-5"></i> My Profile
                    </a>

                @elseif(auth()->user()->isSuperAdmin())
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 mb-2">Super Admin</div>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-gauge-high w-5"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.owners') }}" class="sidebar-link {{ request()->routeIs('admin.owners') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-tie w-5"></i> Manage Owners
                    </a>
                    <a href="{{ route('admin.tenants') }}" class="sidebar-link {{ request()->routeIs('admin.tenants') ? 'active' : '' }}">
                        <i class="fa-solid fa-users-gear w-5"></i> Manage Tenants
                    </a>
                    <a href="{{ route('admin.rooms') }}" class="sidebar-link {{ request()->routeIs('admin.rooms') ? 'active' : '' }}">
                        <i class="fa-solid fa-bed w-5"></i> Manage Rooms
                    </a>
                    <a href="{{ route('admin.subscriptions') }}" class="sidebar-link {{ request()->routeIs('admin.subscriptions') ? 'active' : '' }}">
                        <i class="fa-solid fa-credit-card w-5"></i> Plans & Subscriptions
                    </a>
                    <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-column w-5"></i> Revenue & Reports
                    </a>
                    <a href="{{ route('admin.cms') }}" class="sidebar-link {{ request()->routeIs('admin.cms') ? 'active' : '' }}">
                        <i class="fa-solid fa-pen-to-square w-5"></i> CMS & Templates
                    </a>
                    <a href="{{ route('admin.profile') }}" class="sidebar-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-circle w-5"></i> Admin Profile
                    </a>
                @endif

                <div class="pt-6 text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 mb-2">Public Site</div>
                <a href="{{ route('home') }}" class="sidebar-link">
                    <i class="fa-solid fa-globe w-5"></i> Return to Homepage
                </a>
            </nav>

            <!-- Bottom Logout -->
            <div class="p-4 border-t border-slate-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-rose-500/20 hover:text-rose-400 text-slate-300 font-semibold text-sm flex items-center justify-center gap-2 transition-all">
                        <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            <!-- Top Header -->
            <header class="h-20 bg-slate-900/90 border-b border-slate-800 px-6 flex items-center justify-between z-30">
                <div class="flex items-center gap-4">
                    <button id="open-sidebar-btn" class="md:hidden text-slate-400 hover:text-white text-xl">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1 class="text-xl font-bold text-white hidden sm:block">@yield('header_title', 'Dashboard Overview')</h1>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Global Search input -->
                    <div class="relative hidden lg:block w-64">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-500 text-sm"></i>
                        <input type="text" placeholder="Search dashboard..." class="w-full bg-slate-800 border border-slate-700/60 rounded-xl pl-10 pr-4 py-2 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
                    </div>

                    <!-- Notification Dropdown -->
                    @php
                        $userNotifications = auth()->user()->notifications->take(5);
                        $unreadCount = auth()->user()->notifications->where('is_read', false)->count();
                    @endphp
                    <div class="relative dropdown">
                        <button class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700/60 text-slate-300 hover:text-white flex items-center justify-center relative dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fa-regular fa-bell"></i>
                            @if($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-indigo-600 text-white font-bold text-[10px] rounded-full flex items-center justify-center">{{ $unreadCount }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl p-4 w-80 text-slate-200 mt-2">
                            <div class="flex items-center justify-between mb-3 border-b border-slate-800 pb-2">
                                <span class="font-bold text-sm text-white">Notifications</span>
                                <span class="text-xs text-indigo-400 font-semibold">{{ $unreadCount }} new</span>
                            </div>
                            <div class="space-y-3 max-h-64 overflow-y-auto">
                                @forelse($userNotifications as $notif)
                                    <div class="p-2.5 rounded-xl bg-slate-800/60 border border-slate-700/40 text-xs">
                                        <div class="font-semibold text-slate-200">{{ $notif->title }}</div>
                                        <p class="text-slate-400 mt-0.5">{{ $notif->message }}</p>
                                        <span class="text-[10px] text-slate-500 mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                                    </div>
                                @empty
                                    <div class="text-center py-4 text-slate-500 text-xs">No notifications yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="flex items-center gap-3 pl-2 border-l border-slate-800">
                        <div class="w-10 h-10 rounded-xl bg-gradient-rent flex items-center justify-center text-white font-bold shadow-md shadow-indigo-500/20 overflow-hidden">
                            @if(auth()->user()->avatar)
                                <img src="{{ Str::startsWith(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset('storage/' . auth()->user()->avatar) }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="hidden md:block text-left">
                            <span class="block text-sm font-semibold text-white leading-tight">{{ auth()->user()->name }}</span>
                            <span class="text-xs text-slate-400">{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Room Owner Trial Banner Header if owner -->
            @if(auth()->user()->isOwner())
                @php
                    $sub = auth()->user()->currentSubscription;
                    $remainingDays = $sub ? $sub->remainingDays() : 0;
                    $isTrial = $sub && $sub->status === 'trial';
                @endphp
                @if($isTrial)
                    <div class="bg-gradient-to-r from-indigo-900 via-purple-900 to-slate-900 border-b border-indigo-700/40 px-6 py-3 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm">
                        <div class="flex items-center gap-3 text-indigo-200">
                            <span class="px-2.5 py-1 rounded-lg bg-amber-500/20 text-amber-300 font-bold text-xs border border-amber-500/30 flex items-center gap-1">
                                <i class="fa-solid fa-clock"></i> 10-Day Free Trial
                            </span>
                            <span>Your owner trial expires in <strong class="text-white font-extrabold">{{ $remainingDays }} days</strong>.</span>
                        </div>
                        <a href="{{ route('owner.subscription') }}" class="btn-rent-primary px-4 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap">
                            <i class="fa-solid fa-crown mr-1"></i> Upgrade Plan Now
                        </a>
                    </div>
                @endif
            @endif

            <!-- Main Scrollable Content Area -->
            <main class="flex-1 overflow-y-auto p-6 bg-slate-950">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 rounded-xl flex items-center justify-between text-sm">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-lg"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-rose-500/20 border border-rose-500/40 text-rose-300 rounded-xl flex items-center justify-between text-sm">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-exclamation text-lg"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-rose-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $('#open-sidebar-btn').on('click', function() {
            $('#sidebar').removeClass('-translate-x-full');
        });
        $('#close-sidebar-btn').on('click', function() {
            $('#sidebar').addClass('-translate-x-full');
        });
    </script>
    @yield('scripts')
</body>
</html>
