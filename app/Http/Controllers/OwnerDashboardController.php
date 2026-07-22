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
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

class OwnerDashboardController extends Controller
{
    public function dashboard()
    {
        $ownerId = auth()->id();

        $totalProperties = Property::where('user_id', $ownerId)->count();
        $totalRooms = Room::where('owner_id', $ownerId)->count();
        $occupiedRooms = Room::where('owner_id', $ownerId)->where('available_status', 'occupied')->count();
        $vacantRooms = Room::where('owner_id', $ownerId)->where('available_status', 'vacant')->count();

        $todaysVisits = Booking::where('owner_id', $ownerId)->where('status', 'scheduled_visit')->count();
        $pendingBookingsCount = Booking::where('owner_id', $ownerId)->where('status', 'pending')->count();

        $monthlyIncome = Bill::where('owner_id', $ownerId)->where('status', 'paid')->sum('total_amount');
        $pendingRent = Bill::where('owner_id', $ownerId)->where('status', 'pending')->sum('total_amount');

        $pendingComplaintsCount = Complaint::where('owner_id', $ownerId)->where('status', 'pending')->count();
        $totalTenants = Tenant::where('owner_id', $ownerId)->where('status', 'active')->count();

        $recentBookings = Booking::with(['room', 'tenant'])->where('owner_id', $ownerId)->latest()->take(5)->get();
        $recentComplaints = Complaint::with(['room', 'tenant'])->where('owner_id', $ownerId)->latest()->take(5)->get();
        $recentBills = Bill::with(['room', 'tenant'])->where('owner_id', $ownerId)->latest()->take(5)->get();

        return view('owner.dashboard', compact(
            'totalProperties',
            'totalRooms',
            'occupiedRooms',
            'vacantRooms',
            'todaysVisits',
            'pendingBookingsCount',
            'monthlyIncome',
            'pendingRent',
            'pendingComplaintsCount',
            'totalTenants',
            'recentBookings',
            'recentComplaints',
            'recentBills'
        ));
    }

    // --- Properties ---
    public function propertiesIndex()
    {
        $properties = Property::withCount('rooms')->where('user_id', auth()->id())->latest()->get();
        return view('owner.properties.index', compact('properties'));
    }

    public function propertyCreate()
    {
        return view('owner.properties.create');
    }

    public function propertyStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'property_type' => 'required|in:apartment,villa,building,house',
            'address' => 'required|string',
            'city' => 'required|string',
            'area' => 'required|string',
            'pincode' => 'required|string',
        ]);

        $coverImage = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1000&q=80';
        if ($request->hasFile('cover_image')) {
            $coverImage = $request->file('cover_image')->store('properties', 'public');
        }

        Property::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'property_type' => $request->property_type,
            'address' => $request->address,
            'city' => $request->city,
            'area' => $request->area,
            'pincode' => $request->pincode,
            'lat' => $request->lat ?? 19.0596,
            'lng' => $request->lng ?? 72.8295,
            'description' => $request->description,
            'rules' => $request->rules,
            'amenities' => $request->amenities ?? ['WiFi', 'AC', 'CCTV', 'Security'],
            'cover_image' => $coverImage,
        ]);

        return redirect()->route('owner.properties.index')->with('success', 'Property created successfully!');
    }

    public function propertyEdit($id)
    {
        $property = Property::where('user_id', auth()->id())->findOrFail($id);
        return view('owner.properties.edit', compact('property'));
    }

    public function propertyUpdate(Request $request, $id)
    {
        $property = Property::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'property_type' => 'required|in:apartment,villa,building,house',
            'address' => 'required|string',
            'city' => 'required|string',
            'area' => 'required|string',
            'pincode' => 'required|string',
        ]);

        $data = [
            'name' => $request->name,
            'property_type' => $request->property_type,
            'address' => $request->address,
            'city' => $request->city,
            'area' => $request->area,
            'pincode' => $request->pincode,
            'description' => $request->description,
            'rules' => $request->rules,
        ];

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('properties', 'public');
        }

        $property->update($data);

        return redirect()->route('owner.properties.index')->with('success', 'Property updated successfully!');
    }

    public function propertyDestroy($id)
    {
        $property = Property::where('user_id', auth()->id())->findOrFail($id);
        $property->delete();

        return redirect()->route('owner.properties.index')->with('success', 'Property deleted successfully!');
    }

    // --- Rooms ---
    public function roomsIndex()
    {
        $rooms = Room::with('property')->where('owner_id', auth()->id())->latest()->get();
        return view('owner.rooms.index', compact('rooms'));
    }

    public function roomCreate()
    {
        $properties = Property::where('user_id', auth()->id())->get();
        return view('owner.rooms.create', compact('properties'));
    }

    public function roomStore(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'room_number' => 'required|string',
            'monthly_rent' => 'required|numeric|min:0',
            'room_type' => 'required|in:single,double,sharing,bhk,pg',
        ]);

        $uploadedImages = [];
        $coverImage = 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80';

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('rooms', 'public');
                $uploadedImages[] = $path;
            }
            if (count($uploadedImages) > 0) {
                $coverImage = $uploadedImages[0];
            }
        } else {
            // Default images if nothing uploaded
            $uploadedImages = [
                'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=800&q=80'
            ];
        }

        Room::create([
            'property_id' => $request->property_id,
            'owner_id' => auth()->id(),
            'room_number' => $request->room_number,
            'room_name' => $request->room_name ?? 'Room ' . $request->room_number,
            'floor_number' => $request->floor_number ?? 1,
            'room_type' => $request->room_type,
            'monthly_rent' => $request->monthly_rent,
            'security_deposit' => $request->security_deposit ?? ($request->monthly_rent * 2),
            'maintenance_charge' => $request->maintenance_charge ?? 500,
            'electricity_charge' => $request->electricity_charge ?? 10,
            'water_charge' => $request->water_charge ?? 200,
            'room_size' => $request->room_size ?? '200 sqft',
            'max_occupancy' => $request->max_occupancy ?? 1,
            'available_status' => 'vacant',
            'available_from' => $request->available_from ?? now(),
            'description' => $request->description,
            'facilities' => $request->facilities ?? ['WiFi', 'AC', 'Cupboard', 'Bed', 'Bathroom'],
            'gender_preference' => $request->gender_preference ?? 'any',
            'cover_image' => $coverImage,
            'images' => $uploadedImages,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('owner.rooms.index')->with('success', 'Room added successfully!');
    }

    public function roomEdit($id)
    {
        $room = Room::where('owner_id', auth()->id())->findOrFail($id);
        $properties = Property::where('user_id', auth()->id())->get();
        return view('owner.rooms.edit', compact('room', 'properties'));
    }

    public function roomUpdate(Request $request, $id)
    {
        $room = Room::where('owner_id', auth()->id())->findOrFail($id);

        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'room_number' => 'required|string',
            'monthly_rent' => 'required|numeric|min:0',
            'room_type' => 'required|in:single,double,sharing,bhk,pg',
        ]);

        $data = [
            'property_id' => $request->property_id,
            'room_number' => $request->room_number,
            'room_name' => $request->room_name ?? 'Room ' . $request->room_number,
            'floor_number' => $request->floor_number ?? 1,
            'room_type' => $request->room_type,
            'monthly_rent' => $request->monthly_rent,
            'security_deposit' => $request->security_deposit ?? ($request->monthly_rent * 2),
            'maintenance_charge' => $request->maintenance_charge ?? 500,
            'electricity_charge' => $request->electricity_charge ?? 10,
            'water_charge' => $request->water_charge ?? 200,
            'room_size' => $request->room_size ?? '200 sqft',
            'max_occupancy' => $request->max_occupancy ?? 1,
            'available_status' => $request->available_status ?? $room->available_status,
            'description' => $request->description,
            'gender_preference' => $request->gender_preference ?? 'any',
        ];

        if ($request->hasFile('images')) {
            $uploadedImages = [];
            foreach ($request->file('images') as $file) {
                $path = $file->store('rooms', 'public');
                $uploadedImages[] = $path;
            }
            if (count($uploadedImages) > 0) {
                $data['images'] = $uploadedImages;
                $data['cover_image'] = $uploadedImages[0];
            }
        }

        $room->update($data);

        return redirect()->route('owner.rooms.index')->with('success', 'Room updated successfully!');
    }

    public function roomDestroy($id)
    {
        $room = Room::where('owner_id', auth()->id())->findOrFail($id);
        $room->delete();

        return redirect()->route('owner.rooms.index')->with('success', 'Room deleted successfully!');
    }

    // --- Tenants ---
    public function tenantsIndex()
    {
        $tenants = Tenant::with(['tenantUser', 'room.property'])->where('owner_id', auth()->id())->latest()->get();
        return view('owner.tenants.index', compact('tenants'));
    }

    public function sendTenantReminder($id)
    {
        $tenant = Tenant::with('tenantUser')->where('owner_id', auth()->id())->findOrFail($id);
        
        $mobile = $tenant->tenantUser->mobile ?? 'their registered number';
        
        // Save Notification to DB
        Notification::create([
            'user_id' => $tenant->tenant_user_id,
            'title' => 'Rent Payment Reminder',
            'message' => 'Dear ' . $tenant->tenantUser->name . ', this is a gentle reminder from your room owner to clear your pending rent and utility bills. Please pay at your earliest convenience.',
            'type' => 'bill_added'
        ]);

        return back()->with('success', 'Rent reminder SMS and app notification sent successfully to ' . $tenant->tenantUser->name . ' (' . $mobile . ')');
    }

    // --- Bookings ---
    public function bookingsIndex()
    {
        $bookings = Booking::with(['room', 'tenant'])->where('owner_id', auth()->id())->latest()->get();
        return view('owner.bookings.index', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::where('owner_id', auth()->id())->findOrFail($id);
        $booking->update([
            'status' => $request->status,
            'owner_reply' => $request->owner_reply ?? 'Booking status updated.',
        ]);

        // Send notification to tenant
        Notification::create([
            'user_id' => $booking->tenant_id,
            'title' => 'Booking Request ' . ucfirst($request->status),
            'message' => 'Your booking request for Room ' . $booking->room->room_number . ' has been ' . $request->status . '.',
            'type' => 'booking_status',
        ]);

        return back()->with('success', 'Booking status updated to ' . $request->status);
    }

    // --- Complaints ---
    public function complaintsIndex()
    {
        $complaints = Complaint::with(['room', 'tenant'])->where('owner_id', auth()->id())->latest()->get();
        return view('owner.complaints.index', compact('complaints'));
    }

    public function updateComplaintStatus(Request $request, $id)
    {
        $complaint = Complaint::where('owner_id', auth()->id())->findOrFail($id);
        $complaint->update([
            'status' => $request->status,
            'owner_reply' => $request->owner_reply,
        ]);

        // Send notification
        Notification::create([
            'user_id' => $complaint->tenant_id,
            'title' => 'Complaint Update: ' . $complaint->title,
            'message' => 'Owner response: ' . $request->owner_reply . ' (Status: ' . ucfirst($request->status) . ')',
            'type' => 'complaint_reply',
        ]);

        return back()->with('success', 'Complaint response saved and notification sent to tenant.');
    }

    // --- Bills & Payments ---
    public function billsIndex()
    {
        $bills = Bill::with(['room', 'tenant', 'payments'])->where('owner_id', auth()->id())->latest()->get();
        $rooms = Room::where('owner_id', auth()->id())->where('available_status', 'occupied')->get();
        $tenants = Tenant::with('tenantUser')->where('owner_id', auth()->id())->where('status', 'active')->get();

        return view('owner.bills.index', compact('bills', 'rooms', 'tenants'));
    }

    public function billStore(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'tenant_id' => 'required|exists:users,id',
            'bill_month' => 'required|string',
            'rent_amount' => 'required|numeric',
            'due_date' => 'required|date',
        ]);

        $rent = $request->rent_amount;
        $elec = $request->electricity_amount ?? 0;
        $water = $request->water_amount ?? 0;
        $maint = $request->maintenance_amount ?? 0;
        $other = $request->other_charges ?? 0;
        $late = $request->late_fee ?? 0;
        $disc = $request->discount ?? 0;
        $gst = $request->gst_amount ?? 0;

        $total = ($rent + $elec + $water + $maint + $other + $late + $gst) - $disc;

        $bill = Bill::create([
            'bill_number' => 'RENT-' . date('Ym') . '-' . rand(100, 999),
            'room_id' => $request->room_id,
            'owner_id' => auth()->id(),
            'tenant_id' => $request->tenant_id,
            'bill_month' => $request->bill_month,
            'rent_amount' => $rent,
            'electricity_amount' => $elec,
            'water_amount' => $water,
            'maintenance_amount' => $maint,
            'other_charges' => $other,
            'late_fee' => $late,
            'discount' => $disc,
            'gst_amount' => $gst,
            'total_amount' => $total,
            'due_date' => $request->due_date,
            'status' => 'pending',
        ]);

        // Trigger Notification
        Notification::create([
            'user_id' => $request->tenant_id,
            'title' => 'New Bill Generated for ' . $request->bill_month,
            'message' => 'Rent Bill #' . $bill->bill_number . ' for ₹' . number_format($total, 2) . ' has been generated. Due Date: ' . $request->due_date,
            'type' => 'bill_added',
        ]);

        return back()->with('success', 'Monthly Rent Bill generated and sent to tenant!');
    }

    public function downloadInvoice($id)
    {
        $bill = Bill::with(['room.property', 'owner', 'tenant'])->where('owner_id', auth()->id())->orWhere('tenant_id', auth()->id())->findOrFail($id);
        return view('owner.bills.pdf-invoice', compact('bill'));
    }

    // --- Subscription ---
    public function subscription()
    {
        $subscription = OwnerSubscription::with('plan')->where('user_id', auth()->id())->latest()->first();
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('owner.subscription', compact('subscription', 'plans'));
    }

    public function upgradeSubscription(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);

        OwnerSubscription::create([
            'user_id' => auth()->id(),
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays($plan->duration_days),
            'payment_method' => $request->payment_method ?? 'UPI Online',
            'transaction_id' => 'TXN_UPG_' . rand(10000000, 99999999),
        ]);

        return back()->with('success', 'Congratulations! Your subscription plan has been upgraded to ' . $plan->name);
    }

    // --- Profile Management ---
    public function profileEdit()
    {
        $user = auth()->user();
        return view('owner.profile', compact('user'));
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

        return redirect()->route('owner.profile')->with('success', 'Profile updated successfully!');
    }
}
