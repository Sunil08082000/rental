@extends('layouts.app')

@section('title', 'Register Account - RentHub Platform')

@section('content')
<div class="py-12 px-4 max-w-3xl mx-auto">
    <div class="glass-card p-8 md:p-10 shadow-2xl relative">

        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-white">Create Your Account</h2>
            <p class="text-slate-400 text-sm mt-2">Join RentHub to list properties, manage rooms, or find your perfect living space</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Role Selector Card Buttons -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Select User Role</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="relative flex items-center p-4 rounded-xl border border-slate-700 bg-slate-900 cursor-pointer hover:border-indigo-500 transition-all group">
                        <input type="radio" name="role" value="tenant" checked class="hidden role-radio" onchange="toggleRoleFields('tenant')">
                        <div class="role-card-content flex items-center gap-4 w-full">
                            <div class="w-12 h-12 rounded-xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xl font-bold">
                                <i class="fa-solid fa-user-graduate"></i>
                            </div>
                            <div>
                                <span class="block font-bold text-white group-hover:text-indigo-400">I am a Tenant</span>
                                <span class="text-xs text-slate-400">Search rooms, pay rent, & lodge complaints</span>
                            </div>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 rounded-xl border border-slate-700 bg-slate-900 cursor-pointer hover:border-indigo-500 transition-all group">
                        <input type="radio" name="role" value="owner" class="hidden role-radio" onchange="toggleRoleFields('owner')">
                        <div class="role-card-content flex items-center gap-4 w-full">
                            <div class="w-12 h-12 rounded-xl bg-purple-500/20 text-purple-400 flex items-center justify-center text-xl font-bold">
                                <i class="fa-solid fa-house-laptop"></i>
                            </div>
                            <div>
                                <span class="block font-bold text-white group-hover:text-purple-400">I am a Room Owner</span>
                                <span class="text-xs text-slate-400">List properties & get <strong>10-Day Free Trial</strong></span>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Common Basic Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Full Name *</label>
                    <input type="text" name="name" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500" placeholder="e.g. Rahul Verma">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Email Address *</label>
                    <input type="email" name="email" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500" placeholder="name@example.com">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Mobile Number *</label>
                    <input type="text" name="mobile" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500" placeholder="+91 9876543210">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Password *</label>
                    <input type="password" name="password" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500" placeholder="Minimum 6 characters">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500" placeholder="Re-enter password">
                </div>
            </div>

            <!-- Tenant Specific Fields Section -->
            <div id="tenant-fields" class="space-y-4 pt-4 border-t border-slate-800">
                <h4 class="text-sm font-bold text-indigo-400 uppercase tracking-wider"><i class="fa-solid fa-user-tag mr-2"></i> Tenant Details</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Gender</label>
                        <select name="gender" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Family">Family / Married Couple</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Occupation</label>
                        <input type="text" name="occupation" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="Software Developer, Student, Banker...">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Company / College Name</label>
                        <input type="text" name="company" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="TCS, Wipro, IIT Mumbai...">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Emergency Contact Number</label>
                        <input type="text" name="emergency_contact" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="+91 9900011122 (Parent/Guardian)">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Preferred Location</label>
                        <input type="text" name="preferred_location" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="Bandra West, Indiranagar...">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Upload ID Proof Type</label>
                        <select name="id_proof_type" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100">
                            <option value="Aadhaar">Aadhaar Card</option>
                            <option value="PAN">PAN Card</option>
                            <option value="Passport">Passport</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Room Owner Specific Fields Section -->
            <div id="owner-fields" class="space-y-4 pt-4 border-t border-slate-800 hidden">
                <div class="p-3 bg-indigo-500/10 border border-indigo-500/30 text-indigo-300 rounded-xl text-xs flex items-center gap-2">
                    <i class="fa-solid fa-gift text-lg text-amber-400"></i>
                    <span><strong>Bonus:</strong> Completing Room Owner registration automatically activates your <strong>10-Day Free Trial Plan</strong> with full access to add properties & rooms!</span>
                </div>
                <h4 class="text-sm font-bold text-purple-400 uppercase tracking-wider"><i class="fa-solid fa-building-circle-check mr-2"></i> Room Owner Property Details</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Property / Home Name</label>
                        <input type="text" name="home_name" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="Sharma Heights & Residency">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Business Name (Optional)</label>
                        <input type="text" name="business_name" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="Sharma Property Management Pvt Ltd">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">City</label>
                        <input type="text" name="city" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="Mumbai, Bangalore, Delhi...">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Pincode</label>
                        <input type="text" name="pincode" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="400050">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">GST Number (Optional)</label>
                        <input type="text" name="gst_number" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="27ABCDE1234F1Z5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">UPI ID for Rent Receiving</label>
                        <input type="text" name="upi_id" class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="owner@hdfcbank">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-rent-primary w-full py-4 rounded-xl font-bold text-base shadow-xl">
                Complete Registration <i class="fa-solid fa-user-check ml-2"></i>
            </button>
        </form>

        <p class="text-center text-slate-400 text-xs mt-6">
            Already have an account? <a href="{{ route('login') }}" class="text-indigo-400 font-bold hover:underline">Sign In Here</a>
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleRoleFields(role) {
        if (role === 'owner') {
            $('#tenant-fields').addClass('hidden');
            $('#owner-fields').removeClass('hidden');
        } else {
            $('#owner-fields').addClass('hidden');
            $('#tenant-fields').removeClass('hidden');
        }
    }
</script>
@endsection
