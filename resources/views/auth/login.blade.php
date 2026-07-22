@extends('layouts.app')

@section('title', 'Sign In - RentHub Platform')

@section('content')
<div class="py-16 px-4 max-w-md mx-auto">
    <div class="glass-card p-8 shadow-2xl relative overflow-hidden">
        <div class="absolute -top-12 -right-12 w-36 h-36 bg-indigo-500/20 rounded-full blur-2xl"></div>

        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-white">Welcome Back</h2>
            <p class="text-slate-400 text-sm mt-2">Sign in to access your Tenant, Owner, or Admin dashboard</p>
        </div>

        <!-- Login Tabs (Password vs OTP) -->
        <ul class="nav nav-pills nav-justified mb-6 bg-slate-900/80 p-1 rounded-xl border border-slate-800" id="loginTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-lg text-xs font-bold py-2.5 text-slate-300" id="password-tab" data-bs-toggle="tab" data-bs-target="#password-pane" type="button" role="tab">
                    <i class="fa-solid fa-key mr-1"></i> Email & Password
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-lg text-xs font-bold py-2.5 text-slate-300" id="otp-tab" data-bs-toggle="tab" data-bs-target="#otp-pane" type="button" role="tab">
                    <i class="fa-solid fa-mobile-screen-button mr-1"></i> Mobile OTP Login
                </button>
            </li>
        </ul>

        <div class="tab-content" id="loginTabContent">
            <!-- Password Form -->
            <div class="tab-pane fade show active" id="password-pane" role="tabpanel">
                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Email or Mobile Number</label>
                        <div class="relative">
                            <i class="fa-solid fa-envelope absolute left-3.5 top-3.5 text-slate-500 text-sm"></i>
                            <input type="text" name="email" value="{{ old('email', 'owner1@rent.com') }}" required class="w-full bg-slate-900 border border-slate-700/60 rounded-xl pl-10 pr-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500" placeholder="admin@rent.com / owner1@rent.com / tenant1@rent.com">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Password</label>
                            <a href="#" class="text-xs text-indigo-400 hover:underline">Forgot Password?</a>
                        </div>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3.5 top-3.5 text-slate-500 text-sm"></i>
                            <input type="password" name="password" value="password" required class="w-full bg-slate-900 border border-slate-700/60 rounded-xl pl-10 pr-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded bg-slate-900 border-slate-700 text-indigo-600 focus:ring-indigo-500">
                        <label for="remember" class="ml-2 text-xs text-slate-400">Remember me on this device</label>
                    </div>

                    <button type="submit" class="btn-rent-primary w-full py-3.5 rounded-xl font-bold text-sm shadow-lg">
                        Sign In Now <i class="fa-solid fa-arrow-right ml-2"></i>
                    </button>
                </form>
            </div>

            <!-- OTP Form -->
            <div class="tab-pane fade" id="otp-pane" role="tabpanel">
                <form action="{{ route('otp.login') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Registered Mobile Number</label>
                        <input type="text" name="mobile" value="+91 9820011223" required class="w-full bg-slate-900 border border-slate-700/60 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500" placeholder="+91 9876543210">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Enter 6-Digit OTP</label>
                        <input type="text" name="otp" value="123456" maxlength="6" required class="w-full bg-slate-900 border border-slate-700/60 rounded-xl px-4 py-3 text-center text-lg font-bold tracking-widest text-indigo-400 focus:outline-none focus:border-indigo-500" placeholder="123456">
                    </div>
                    <button type="submit" class="btn-rent-primary w-full py-3.5 rounded-xl font-bold text-sm">
                        Verify OTP & Login <i class="fa-solid fa-shield-halved ml-2"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="my-6 flex items-center justify-center gap-3">
            <span class="h-px bg-slate-800 flex-1"></span>
            <span class="text-xs text-slate-500 uppercase font-semibold">Or Continue With</span>
            <span class="h-px bg-slate-800 flex-1"></span>
        </div>

        <!-- Single Click Demo Google Sign In -->
        <a href="{{ route('google.login') }}" class="w-full py-3 rounded-xl bg-slate-900 border border-slate-700/80 hover:bg-slate-800 text-slate-200 font-semibold text-sm flex items-center justify-center gap-3 transition-colors">
            <i class="fa-brands fa-google text-rose-500"></i> Google Single Sign-On
        </a>

        <!-- Quick Demo Credentials Box -->
        <div class="mt-8 p-4 rounded-xl bg-slate-900/90 border border-indigo-500/30 text-xs space-y-1 text-slate-300">
            <div class="font-bold text-indigo-400 mb-1"><i class="fa-solid fa-circle-info mr-1"></i> Quick Demo Logins (Password: <code>password</code>)</div>
            <div><strong>Super Admin:</strong> <code>admin@rent.com</code></div>
            <div><strong>Room Owner (10-Day Trial):</strong> <code>owner1@rent.com</code></div>
            <div><strong>Tenant:</strong> <code>tenant1@rent.com</code></div>
        </div>

        <p class="text-center text-slate-400 text-xs mt-6">
            Don't have an account? <a href="{{ route('register') }}" class="text-indigo-400 font-bold hover:underline">Register Now</a>
        </p>
    </div>
</div>
@endsection
