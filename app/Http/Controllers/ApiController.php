<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Notification;
use App\Models\OwnerSubscription;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Room;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ApiController extends Controller
{
    // Auth API: Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->orWhere('mobile', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid email/mobile or password',
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Login successful',
            'data' => [
                'user' => $user,
                'token' => 'Bearer_API_TOKEN_' . base64_encode($user->id . ':' . time()),
            ],
        ]);
    }

    // Auth API: Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|string',
            'password' => 'required|string|min:6',
            'role' => 'required|in:tenant,owner',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => true,
        ]);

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

        return response()->json([
            'status' => 'success',
            'message' => 'User registered successfully',
            'data' => $user,
        ], 201);
    }

    // Rooms REST API
    public function getRooms(Request $request)
    {
        $query = Room::with(['property', 'owner'])->where('available_status', 'vacant');

        if ($request->filled('location')) {
            $loc = $request->location;
            $query->whereHas('property', function ($q) use ($loc) {
                $q->where('city', 'like', "%{$loc}%")->orWhere('area', 'like', "%{$loc}%");
            });
        }

        if ($request->filled('room_type')) {
            $query->where('room_type', $request->room_type);
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->get(),
        ]);
    }

    public function getRoomDetails($id)
    {
        $room = Room::with(['property', 'owner', 'reviews'])->find($id);
        if (!$room) {
            return response()->json(['status' => 'error', 'message' => 'Room not found'], 404);
        }
        return response()->json(['status' => 'success', 'data' => $room]);
    }

    // Properties API
    public function getProperties()
    {
        return response()->json([
            'status' => 'success',
            'data' => Property::with('rooms')->get(),
        ]);
    }

    // Bookings API
    public function getBookings(Request $request)
    {
        $userId = $request->user_id ?? 1;
        $bookings = Booking::with(['room.property', 'tenant', 'owner'])
            ->where('tenant_id', $userId)
            ->orWhere('owner_id', $userId)
            ->get();

        return response()->json(['status' => 'success', 'data' => $bookings]);
    }

    public function createBooking(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'tenant_id' => 'required|exists:users,id',
        ]);

        $room = Room::findOrFail($request->room_id);

        $booking = Booking::create([
            'room_id' => $room->id,
            'tenant_id' => $request->tenant_id,
            'owner_id' => $room->owner_id,
            'status' => 'pending',
            'visit_date' => $request->visit_date ?? now()->addDays(2),
            'move_in_date' => $request->move_in_date ?? now()->addDays(5),
            'note' => $request->note ?? 'API booking request',
        ]);

        return response()->json(['status' => 'success', 'data' => $booking], 201);
    }

    // Bills API
    public function getBills(Request $request)
    {
        $userId = $request->user_id ?? 1;
        $bills = Bill::with(['room', 'tenant', 'owner'])
            ->where('tenant_id', $userId)
            ->orWhere('owner_id', $userId)
            ->get();

        return response()->json(['status' => 'success', 'data' => $bills]);
    }

    // Payments API
    public function getPayments(Request $request)
    {
        $userId = $request->user_id ?? 1;
        $payments = Payment::with(['bill', 'tenant', 'owner'])
            ->where('tenant_id', $userId)
            ->orWhere('owner_id', $userId)
            ->get();

        return response()->json(['status' => 'success', 'data' => $payments]);
    }

    // Complaints API
    public function getComplaints(Request $request)
    {
        $userId = $request->user_id ?? 1;
        $complaints = Complaint::with(['room', 'tenant', 'owner'])
            ->where('tenant_id', $userId)
            ->orWhere('owner_id', $userId)
            ->get();

        return response()->json(['status' => 'success', 'data' => $complaints]);
    }

    public function createComplaint(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'tenant_id' => 'required|exists:users,id',
            'category' => 'required',
            'title' => 'required',
            'description' => 'required',
        ]);

        $room = Room::findOrFail($request->room_id);

        $complaint = Complaint::create([
            'room_id' => $room->id,
            'tenant_id' => $request->tenant_id,
            'owner_id' => $room->owner_id,
            'category' => $request->category,
            'priority' => $request->priority ?? 'medium',
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return response()->json(['status' => 'success', 'data' => $complaint], 201);
    }

    // Notifications API
    public function getNotifications(Request $request)
    {
        $userId = $request->user_id ?? 1;
        $notifications = Notification::where('user_id', $userId)->latest()->get();
        return response()->json(['status' => 'success', 'data' => $notifications]);
    }

    // Subscriptions API
    public function getSubscriptions()
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return response()->json(['status' => 'success', 'data' => $plans]);
    }

    // Reports API
    public function getReports()
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'total_rooms' => Room::count(),
                'occupied_rooms' => Room::where('available_status', 'occupied')->count(),
                'vacant_rooms' => Room::where('available_status', 'vacant')->count(),
                'total_revenue' => Bill::where('status', 'paid')->sum('total_amount'),
                'pending_rent' => Bill::where('status', 'pending')->sum('total_amount'),
            ],
        ]);
    }
}
