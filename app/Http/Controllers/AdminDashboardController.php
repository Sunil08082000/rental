<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Banner;
use App\Models\Bill;
use App\Models\Blog;
use App\Models\Booking;
use App\Models\City;
use App\Models\Complaint;
use App\Models\Faq;
use App\Models\OwnerSubscription;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Room;
use App\Models\SubscriptionPlan;
use App\Models\Template;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        $totalOwners = User::where('role', 'owner')->count();
        $totalTenants = User::where('role', 'tenant')->count();
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('available_status', 'occupied')->count();
        $vacantRooms = Room::where('available_status', 'vacant')->count();

        $activeSubscriptions = OwnerSubscription::where('status', 'active')->count();
        $trialSubscriptions = OwnerSubscription::where('status', 'trial')->count();

        $totalRevenue = Bill::where('status', 'paid')->sum('total_amount');
        $subscriptionRevenue = SubscriptionPlan::join('owner_subscriptions', 'subscription_plans.id', '=', 'owner_subscriptions.plan_id')
            ->where('owner_subscriptions.status', 'active')
            ->sum('subscription_plans.price');

        $recentOwners = User::where('role', 'owner')->latest()->take(5)->get();
        $recentLogs = AuditLog::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalOwners',
            'totalTenants',
            'totalRooms',
            'occupiedRooms',
            'vacantRooms',
            'activeSubscriptions',
            'trialSubscriptions',
            'totalRevenue',
            'subscriptionRevenue',
            'recentOwners',
            'recentLogs'
        ));
    }

    public function owners()
    {
        $owners = User::with(['properties', 'rooms', 'currentSubscription.plan'])
            ->where('role', 'owner')
            ->latest()
            ->paginate(10);
        return view('admin.owners', compact('owners'));
    }

    public function tenants()
    {
        $tenants = User::with(['tenantRecord.room.property', 'bills'])
            ->where('role', 'tenant')
            ->latest()
            ->paginate(10);
        return view('admin.tenants', compact('tenants'));
    }

    public function rooms()
    {
        $rooms = Room::with(['property', 'owner'])->latest()->paginate(10);
        return view('admin.rooms', compact('rooms'));
    }

    public function subscriptions()
    {
        $plans = SubscriptionPlan::all();
        $subscriptions = OwnerSubscription::with(['owner', 'plan'])->latest()->paginate(10);
        return view('admin.subscriptions', compact('plans', 'subscriptions'));
    }

    public function createPlan(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'duration_days' => 'required|integer',
        ]);

        SubscriptionPlan::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'max_properties' => $request->max_properties ?? 5,
            'max_rooms' => $request->max_rooms ?? 30,
            'max_images' => $request->max_images ?? 50,
            'max_tenants' => $request->max_tenants ?? 30,
            'support_level' => $request->support_level ?? 'Email & Phone',
            'is_active' => true,
        ]);

        return back()->with('success', 'New Subscription Plan created successfully!');
    }

    public function updatePlan(Request $request, $id)
    {
        $plan = SubscriptionPlan::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'duration_days' => 'required|integer',
        ]);

        $plan->update([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'max_properties' => $request->max_properties ?? 5,
            'max_rooms' => $request->max_rooms ?? 30,
            'max_images' => $request->max_images ?? 50,
            'max_tenants' => $request->max_tenants ?? 30,
            'support_level' => $request->support_level ?? 'Email & Phone',
        ]);

        return back()->with('success', 'Subscription Plan updated successfully!');
    }

    public function destroyPlan($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);
        
        // Prevent deletion if there are active subscriptions
        if(OwnerSubscription::where('plan_id', $id)->exists()){
            return back()->with('error', 'Cannot delete this plan because it has active subscriptions.');
        }

        $plan->delete();
        return back()->with('success', 'Subscription Plan deleted successfully!');
    }

    public function reports()
    {
        $monthlyRevenue = Bill::where('status', 'paid')->sum('total_amount');
        $dueRentTotal = Bill::where('status', 'pending')->sum('total_amount');
        $totalElectricityCollected = Bill::where('status', 'paid')->sum('electricity_amount');
        $resolvedComplaintsCount = Complaint::where('status', 'resolved')->count();
        $pendingComplaintsCount = Complaint::where('status', 'pending')->count();

        return view('admin.reports', compact(
            'monthlyRevenue',
            'dueRentTotal',
            'totalElectricityCollected',
            'resolvedComplaintsCount',
            'pendingComplaintsCount'
        ));
    }

    public function cms()
    {
        $blogs = Blog::latest()->get();
        $faqs = Faq::orderBy('sort_order')->get();
        $banners = Banner::orderBy('sort_order')->get();
        $templates = Template::all();

        return view('admin.cms', compact('blogs', 'faqs', 'banners', 'templates'));
    }

    // --- Profile Management ---
    public function profileEdit()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'mobile' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|max:5120', // 5MB max
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
        ];

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()->route('admin.profile')->with('success', 'Admin Profile updated successfully!');
    }
}
