<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\OwnerSubscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->has('remember');

        // Check login by email or mobile
        $user = User::where('email', $credentials['email'])
            ->orWhere('mobile', $credentials['email'])
            ->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            if (!$user->is_active) {
                return back()->with('error', 'Your account has been deactivated. Please contact support.');
            }

            Auth::login($user, $remember);

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'LOGIN',
                'module' => 'Authentication',
                'description' => 'User logged in successfully.',
                'ip_address' => $request->ip(),
            ]);

            if ($user->isSuperAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back Super Admin!');
            } elseif ($user->isOwner()) {
                return redirect()->route('owner.dashboard')->with('success', 'Welcome back Room Owner!');
            } else {
                return redirect()->route('tenant.dashboard')->with('success', 'Welcome back Tenant!');
            }
        }

        return back()->with('error', 'Invalid login credentials. Please try again.');
    }

    public function otpLogin(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string',
            'otp' => 'required|string',
        ]);

        // Demo OTP verification (Any 6 digit OTP accepted for demo)
        $user = User::where('mobile', $request->mobile)->first();

        if (!$user) {
            return back()->with('error', 'Mobile number not registered in the system.');
        }

        Auth::login($user);
        return redirect()->route($user->isOwner() ? 'owner.dashboard' : ($user->isSuperAdmin() ? 'admin.dashboard' : 'tenant.dashboard'))
            ->with('success', 'OTP Login Successful!');
    }

    public function googleLogin()
    {
        // Simulate instant Google OAuth Login as Tenant or Owner
        $user = User::where('role', 'tenant')->first();
        if ($user) {
            Auth::login($user);
            return redirect()->route('tenant.dashboard')->with('success', 'Google Single Sign-On Successful!');
        }
        return redirect()->route('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'mobile' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:tenant,owner',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => true,
        ];

        if ($request->role === 'tenant') {
            $userData['gender'] = $request->gender ?? 'Male';
            $userData['occupation'] = $request->occupation;
            $userData['company'] = $request->company;
            $userData['emergency_contact'] = $request->emergency_contact;
            $userData['current_address'] = $request->current_address;
            $userData['preferred_location'] = $request->preferred_location;
            $userData['id_proof_type'] = $request->id_proof_type ?? 'Aadhaar';
        } else { // owner
            $userData['business_name'] = $request->business_name;
            $userData['address'] = $request->address;
            $userData['city'] = $request->city ?? 'Mumbai';
            $userData['state'] = $request->state ?? 'Maharashtra';
            $userData['pincode'] = $request->pincode;
            $userData['gst_number'] = $request->gst_number;
            $userData['pan_number'] = $request->pan_number;
            $userData['bank_details'] = $request->bank_details;
            $userData['upi_id'] = $request->upi_id;
        }

        $user = User::create($userData);

        // If registered as Room Owner, automatically trigger 10-Day Free Trial Plan!
        if ($user->isOwner()) {
            $trialPlan = SubscriptionPlan::where('slug', 'free-trial')->first();
            OwnerSubscription::create([
                'user_id' => $user->id,
                'plan_id' => $trialPlan ? $trialPlan->id : null,
                'status' => 'trial',
                'starts_at' => now(),
                'trial_ends_at' => now()->addDays(10),
                'ends_at' => now()->addDays(10),
            ]);
        }

        Auth::login($user);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'REGISTER',
            'module' => 'Authentication',
            'description' => 'User registered as ' . $user->role,
            'ip_address' => $request->ip(),
        ]);

        if ($user->isOwner()) {
            return redirect()->route('owner.dashboard')->with('success', 'Registration successful! Your 10-Day Free Trial is now active.');
        }

        return redirect()->route('tenant.dashboard')->with('success', 'Registration successful! Welcome to RentHub.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }
}
