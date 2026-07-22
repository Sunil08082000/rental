<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class TenantDashboardController extends Controller
{
    public function dashboard()
    {
        $tenantId = auth()->id();

        $tenantRecord = Tenant::with(['room.property.owner', 'owner'])->where('tenant_user_id', $tenantId)->first();
        $pendingBills = Bill::where('tenant_id', $tenantId)->where('status', 'pending')->get();
        $paidBills = Bill::where('tenant_id', $tenantId)->where('status', 'paid')->get();
        $complaints = Complaint::with('room')->where('tenant_id', $tenantId)->latest()->get();
        $bookings = Booking::with('room.property')->where('tenant_id', $tenantId)->latest()->get();

        return view('tenant.dashboard', compact('tenantRecord', 'pendingBills', 'paidBills', 'complaints', 'bookings'));
    }

    public function bills()
    {
        $tenantId = auth()->id();
        $bills = Bill::with(['room.property', 'owner', 'payments'])->where('tenant_id', $tenantId)->latest()->get();
        return view('tenant.bills', compact('bills'));
    }

    public function payBill(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required|in:online,upi,card,netbanking,wallet,cash',
        ]);

        $bill = Bill::where('tenant_id', auth()->id())->findOrFail($id);

        $payment = Payment::create([
            'receipt_number' => 'REC-' . date('Ym') . '-' . rand(100, 999),
            'bill_id' => $bill->id,
            'tenant_id' => auth()->id(),
            'owner_id' => $bill->owner_id,
            'amount' => $bill->total_amount,
            'payment_method' => $request->payment_method,
            'transaction_reference' => 'TXN_PAY_' . rand(1000000, 9999999),
            'status' => 'verified',
            'notes' => 'Rent payment completed via ' . strtoupper($request->payment_method),
            'paid_at' => now(),
        ]);

        $bill->update(['status' => 'paid']);

        // Send Notification to Owner
        Notification::create([
            'user_id' => $bill->owner_id,
            'title' => 'Payment Received from ' . auth()->user()->name,
            'message' => 'Payment of ₹' . number_format($bill->total_amount, 2) . ' received for Bill #' . $bill->bill_number . '.',
            'type' => 'payment_received',
        ]);

        return back()->with('success', 'Payment successful! Receipt #' . $payment->receipt_number . ' generated.');
    }

    public function complaints()
    {
        $tenantId = auth()->id();
        $complaints = Complaint::with('room')->where('tenant_id', $tenantId)->latest()->get();
        $tenantRecord = Tenant::where('tenant_user_id', $tenantId)->first();

        return view('tenant.complaints', compact('complaints', 'tenantRecord'));
    }

    public function storeComplaint(Request $request)
    {
        $request->validate([
            'category' => 'required|in:electricity,water,cleaning,dustbin,internet,security,parking,furniture,other',
            'priority' => 'required|in:low,medium,high,emergency',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $tenantRecord = Tenant::where('tenant_user_id', auth()->id())->firstOrFail();

        $complaint = Complaint::create([
            'room_id' => $tenantRecord->room_id,
            'tenant_id' => auth()->id(),
            'owner_id' => $tenantRecord->owner_id,
            'category' => $request->category,
            'priority' => $request->priority,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        // Notify Owner
        Notification::create([
            'user_id' => $tenantRecord->owner_id,
            'title' => 'New Complaint Lodged: ' . $request->title,
            'message' => 'Tenant ' . auth()->user()->name . ' (Room #' . $tenantRecord->room->room_number . ') created a ' . $request->priority . ' priority complaint.',
            'type' => 'complaint_reply',
        ]);

        return back()->with('success', 'Complaint submitted successfully! Your property owner has been notified.');
    }

    public function favorites()
    {
        $favorites = Wishlist::with('room.property.owner')->where('tenant_id', auth()->id())->latest()->get();
        return view('tenant.favorites', compact('favorites'));
    }

    public function toggleFavorite($roomId)
    {
        $tenantId = auth()->id();
        $exists = Wishlist::where('tenant_id', $tenantId)->where('room_id', $roomId)->first();

        if ($exists) {
            $exists->delete();
            return back()->with('success', 'Room removed from favorites.');
        } else {
            Wishlist::create([
                'tenant_id' => $tenantId,
                'room_id' => $roomId,
            ]);
            return back()->with('success', 'Room added to favorites!');
        }
    }

    public function bookRoom(Request $request, $roomId)
    {
        $room = Room::findOrFail($roomId);

        Booking::create([
            'room_id' => $room->id,
            'tenant_id' => auth()->id(),
            'owner_id' => $room->owner_id,
            'status' => 'pending',
            'visit_date' => $request->visit_date ?? now()->addDays(2),
            'move_in_date' => $request->move_in_date ?? now()->addDays(5),
            'note' => $request->note ?? 'Requesting booking & visit schedule.',
        ]);

        // Notify Owner
        Notification::create([
            'user_id' => $room->owner_id,
            'title' => 'New Room Booking Request',
            'message' => auth()->user()->name . ' submitted a booking request for Room ' . $room->room_number . '.',
            'type' => 'booking_status',
        ]);

        return back()->with('success', 'Booking request submitted successfully to the Room Owner!');
    }

    // --- Profile Management ---
    public function profileEdit()
    {
        $user = auth()->user();
        return view('tenant.profile', compact('user'));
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

        return redirect()->route('tenant.profile')->with('success', 'Profile updated successfully!');
    }
}
