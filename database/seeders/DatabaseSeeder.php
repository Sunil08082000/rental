<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\AuditLog;
use App\Models\Banner;
use App\Models\Bill;
use App\Models\Blog;
use App\Models\Booking;
use App\Models\City;
use App\Models\Complaint;
use App\Models\Faq;
use App\Models\Notification;
use App\Models\OwnerSubscription;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Review;
use App\Models\Room;
use App\Models\SubscriptionPlan;
use App\Models\Template;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Super Admin, Owners, Tenants)
        $admin = User::create([
            'name' => 'System Super Admin',
            'email' => 'admin@rent.com',
            'mobile' => '+91 9876543210',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $owner1 = User::create([
            'name' => 'Rajesh Sharma',
            'email' => 'owner1@rent.com',
            'mobile' => '+91 9820011223',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'business_name' => 'Sharma Residency & Living',
            'address' => '102 Hill Road, Bandra West',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400050',
            'lat' => 19.0596,
            'lng' => 72.8295,
            'gst_number' => '27ABCDE1234F1Z5',
            'pan_number' => 'ABCDE1234F',
            'bank_details' => 'HDFC Bank, A/C: 501002345678, IFSC: HDFC0000123',
            'upi_id' => 'rajesh@hdfcbank',
            'is_active' => true,
        ]);

        $owner2 = User::create([
            'name' => 'Ananya Iyer',
            'email' => 'owner2@rent.com',
            'mobile' => '+91 9988776655',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'business_name' => 'Iyer Premium Living',
            'address' => '45 100ft Road, Indiranagar',
            'city' => 'Bangalore',
            'state' => 'Karnataka',
            'pincode' => '560038',
            'lat' => 12.9784,
            'lng' => 77.6408,
            'gst_number' => '29XYZAB5678G1Z9',
            'pan_number' => 'XYZAB5678G',
            'bank_details' => 'ICICI Bank, A/C: 000401556789, IFSC: ICIC0000004',
            'upi_id' => 'ananya@icici',
            'is_active' => true,
        ]);

        $tenant1 = User::create([
            'name' => 'Rohan Malhotra',
            'email' => 'tenant1@rent.com',
            'mobile' => '+91 9123456789',
            'password' => Hash::make('password'),
            'role' => 'tenant',
            'gender' => 'Male',
            'occupation' => 'Software Engineer',
            'company' => 'TCS Digital',
            'emergency_contact' => '+91 9876512345 (Father)',
            'current_address' => 'Flat 101, Sharma Residency, Bandra West, Mumbai',
            'preferred_location' => 'Bandra West, Mumbai',
            'home_name' => 'Sharma Residency',
            'room_number' => '101',
            'id_proof_type' => 'Aadhaar',
            'is_active' => true,
        ]);

        $tenant2 = User::create([
            'name' => 'Priya Nair',
            'email' => 'tenant2@rent.com',
            'mobile' => '+91 9898989898',
            'password' => Hash::make('password'),
            'role' => 'tenant',
            'gender' => 'Female',
            'occupation' => 'Product Designer',
            'company' => 'Flipkart',
            'emergency_contact' => '+91 9900112233 (Mother)',
            'current_address' => 'Indiranagar, Bangalore',
            'preferred_location' => 'Indiranagar, Bangalore',
            'id_proof_type' => 'Passport',
            'is_active' => true,
        ]);

        // 2. Subscription Plans
        $trialPlan = SubscriptionPlan::create([
            'name' => 'Free Trial',
            'slug' => 'free-trial',
            'price' => 0,
            'duration_days' => 10,
            'max_properties' => 1,
            'max_rooms' => 3,
            'max_images' => 5,
            'max_tenants' => 3,
            'support_level' => 'Email',
            'reports_enabled' => false,
            'sms_credits' => 10,
            'whatsapp_credits' => 10,
            'storage_mb' => 100,
            'is_active' => true,
        ]);

        $basicPlan = SubscriptionPlan::create([
            'name' => 'Basic Plan',
            'slug' => 'basic',
            'price' => 299,
            'duration_days' => 30,
            'max_properties' => 2,
            'max_rooms' => 10,
            'max_images' => 20,
            'max_tenants' => 10,
            'support_level' => 'Standard Email',
            'reports_enabled' => true,
            'sms_credits' => 100,
            'whatsapp_credits' => 100,
            'storage_mb' => 500,
            'is_active' => true,
        ]);

        $standardPlan = SubscriptionPlan::create([
            'name' => 'Standard SaaS',
            'slug' => 'standard',
            'price' => 799,
            'duration_days' => 30,
            'max_properties' => 5,
            'max_rooms' => 30,
            'max_images' => 50,
            'max_tenants' => 30,
            'support_level' => 'Priority Support',
            'reports_enabled' => true,
            'sms_credits' => 500,
            'whatsapp_credits' => 500,
            'storage_mb' => 2000,
            'is_active' => true,
        ]);

        $premiumPlan = SubscriptionPlan::create([
            'name' => 'Premium Ultra',
            'slug' => 'premium',
            'price' => 1499,
            'duration_days' => 30,
            'max_properties' => 20,
            'max_rooms' => 100,
            'max_images' => 200,
            'max_tenants' => 100,
            'support_level' => '24/7 Dedicated Manager',
            'reports_enabled' => true,
            'sms_credits' => 2000,
            'whatsapp_credits' => 2000,
            'storage_mb' => 10000,
            'is_active' => true,
        ]);

        // 3. Owner Subscriptions
        OwnerSubscription::create([
            'user_id' => $owner1->id,
            'plan_id' => $trialPlan->id,
            'status' => 'trial',
            'starts_at' => now(),
            'trial_ends_at' => now()->addDays(8),
            'ends_at' => now()->addDays(8),
        ]);

        OwnerSubscription::create([
            'user_id' => $owner2->id,
            'plan_id' => $standardPlan->id,
            'status' => 'active',
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->addDays(25),
            'payment_method' => 'UPI',
            'transaction_id' => 'TXN_SUB_99887766',
        ]);

        // 4. Cities & Areas
        $mumbai = City::create([
            'name' => 'Mumbai',
            'state' => 'Maharashtra',
            'country' => 'India',
            'is_popular' => true,
            'image' => 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?auto=format&fit=crop&w=800&q=80',
        ]);

        $bangalore = City::create([
            'name' => 'Bangalore',
            'state' => 'Karnataka',
            'country' => 'India',
            'is_popular' => true,
            'image' => 'https://images.unsplash.com/photo-1596176530529-78163a4f7af2?auto=format&fit=crop&w=800&q=80',
        ]);

        $delhi = City::create([
            'name' => 'Delhi NCR',
            'state' => 'Delhi',
            'country' => 'India',
            'is_popular' => true,
            'image' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?auto=format&fit=crop&w=800&q=80',
        ]);

        $areaBandra = Area::create([
            'city_id' => $mumbai->id,
            'name' => 'Bandra West',
            'pincode' => '400050',
        ]);

        $areaIndiranagar = Area::create([
            'city_id' => $bangalore->id,
            'name' => 'Indiranagar',
            'pincode' => '560038',
        ]);

        // 5. Properties
        $property1 = Property::create([
            'user_id' => $owner1->id,
            'name' => 'Sharma Residency & Co-Living',
            'property_type' => 'building',
            'address' => '102 Hill Road, Opposite St. Andrews',
            'city' => 'Mumbai',
            'area' => 'Bandra West',
            'pincode' => '400050',
            'lat' => 19.0596,
            'lng' => 72.8295,
            'description' => 'Modern luxury co-living building equipped with high-speed fiber internet, 24/7 biometric security, daily housekeeping, and full power backup.',
            'rules' => 'No smoking inside rooms. Quiet hours from 10 PM to 7 AM. Visitors allowed till 9 PM.',
            'amenities' => ['WiFi', 'AC', 'Parking', 'Kitchen', 'Attached Bathroom', 'Laundry', 'RO Water', 'Power Backup', 'CCTV', 'Security', 'Lift'],
            'cover_image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1000&q=80',
            'is_active' => true,
        ]);

        $property2 = Property::create([
            'user_id' => $owner2->id,
            'name' => 'Iyer Sapphire Luxury PG',
            'property_type' => 'villa',
            'address' => '45 100ft Road, Stage 2',
            'city' => 'Bangalore',
            'area' => 'Indiranagar',
            'pincode' => '560038',
            'lat' => 12.9784,
            'lng' => 77.6408,
            'description' => 'Spacious executive PG and private room villa located in the heart of Indiranagar tech hub. Walking distance to metro.',
            'rules' => 'Cleanliness mandatory. Guests must register at reception.',
            'amenities' => ['WiFi', 'AC', 'Parking', 'Kitchen', 'RO Water', 'Balcony', 'Power Backup', 'CCTV', 'Furnished'],
            'cover_image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1000&q=80',
            'is_active' => true,
        ]);

        // 6. Rooms
        $room1 = Room::create([
            'property_id' => $property1->id,
            'owner_id' => $owner1->id,
            'room_number' => '101',
            'room_name' => 'Executive Single AC Room',
            'floor_number' => 1,
            'room_type' => 'single',
            'monthly_rent' => 18000,
            'security_deposit' => 36000,
            'maintenance_charge' => 1500,
            'electricity_charge' => 10, // per unit
            'water_charge' => 200,
            'room_size' => '250 sqft',
            'occupancy' => 1,
            'max_occupancy' => 1,
            'available_status' => 'occupied',
            'available_from' => now()->subMonths(1),
            'description' => 'Fully furnished single room with queen size bed, work desk, wardrobe, attached balcony, and private bathroom.',
            'facilities' => ['WiFi', 'AC', 'TV', 'Fridge', 'Kitchen', 'Cupboard', 'Bed', 'Mattress', 'Table', 'Chair', 'Balcony', 'Window', 'Bathroom'],
            'cover_image' => 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80',
            'images' => [
                'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=800&q=80',
            ],
            'gender_preference' => 'male',
            'is_featured' => true,
            'views_count' => 142,
        ]);

        $room2 = Room::create([
            'property_id' => $property2->id,
            'owner_id' => $owner2->id,
            'room_number' => '202',
            'room_name' => 'Deluxe Twin Sharing Suite',
            'floor_number' => 2,
            'room_type' => 'sharing',
            'monthly_rent' => 12000,
            'security_deposit' => 24000,
            'maintenance_charge' => 1000,
            'electricity_charge' => 8,
            'water_charge' => 150,
            'room_size' => '320 sqft',
            'occupancy' => 0,
            'max_occupancy' => 2,
            'available_status' => 'vacant',
            'available_from' => now(),
            'description' => 'Premium twin sharing room with ergonomic chairs, individual study tables, split AC, and large window overviewing green gardens.',
            'facilities' => ['WiFi', 'AC', 'Cupboard', 'Bed', 'Mattress', 'Table', 'Chair', 'Window', 'Bathroom', 'RO Water'],
            'cover_image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=800&q=80',
            'images' => [
                'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80',
            ],
            'gender_preference' => 'female',
            'is_featured' => true,
            'views_count' => 98,
        ]);

        // 7. Bookings
        Booking::create([
            'room_id' => $room1->id,
            'tenant_id' => $tenant1->id,
            'owner_id' => $owner1->id,
            'status' => 'approved',
            'visit_date' => now()->subDays(30),
            'move_in_date' => now()->subDays(25),
            'note' => 'Looking for long-term stay of 1 year.',
            'owner_reply' => 'Approved! Move-in paperwork completed.',
        ]);

        Booking::create([
            'room_id' => $room2->id,
            'tenant_id' => $tenant2->id,
            'owner_id' => $owner2->id,
            'status' => 'pending',
            'visit_date' => now()->addDays(2),
            'move_in_date' => now()->addDays(5),
            'note' => 'Would like to visit this Saturday around 3 PM.',
        ]);

        // 8. Tenants
        Tenant::create([
            'owner_id' => $owner1->id,
            'room_id' => $room1->id,
            'tenant_user_id' => $tenant1->id,
            'move_in_date' => now()->subDays(25),
            'rent_amount' => 18000,
            'deposit_amount' => 36000,
            'status' => 'active',
        ]);

        // 9. Bills
        $bill1 = Bill::create([
            'bill_number' => 'RENT-2026-0701',
            'room_id' => $room1->id,
            'owner_id' => $owner1->id,
            'tenant_id' => $tenant1->id,
            'bill_month' => 'July 2026',
            'rent_amount' => 18000,
            'electricity_amount' => 1200,
            'water_amount' => 200,
            'maintenance_amount' => 1500,
            'other_charges' => 0,
            'late_fee' => 0,
            'discount' => 0,
            'gst_amount' => 0,
            'total_amount' => 20900,
            'due_date' => now()->addDays(5),
            'status' => 'paid',
        ]);

        $bill2 = Bill::create([
            'bill_number' => 'RENT-2026-0801',
            'room_id' => $room1->id,
            'owner_id' => $owner1->id,
            'tenant_id' => $tenant1->id,
            'bill_month' => 'August 2026',
            'rent_amount' => 18000,
            'electricity_amount' => 1350,
            'water_amount' => 200,
            'maintenance_amount' => 1500,
            'other_charges' => 0,
            'late_fee' => 0,
            'discount' => 0,
            'gst_amount' => 0,
            'total_amount' => 21050,
            'due_date' => now()->addDays(15),
            'status' => 'pending',
        ]);

        // 10. Payments
        Payment::create([
            'receipt_number' => 'REC-2026-00981',
            'bill_id' => $bill1->id,
            'tenant_id' => $tenant1->id,
            'owner_id' => $owner1->id,
            'amount' => 20900,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI/628192019283/HDFC',
            'status' => 'verified',
            'notes' => 'July rent & utilities paid online via GPay',
            'paid_at' => now()->subDays(2),
        ]);

        // 11. Complaints
        Complaint::create([
            'room_id' => $room1->id,
            'tenant_id' => $tenant1->id,
            'owner_id' => $owner1->id,
            'category' => 'water',
            'priority' => 'high',
            'title' => 'Hot water geyser not heating properly',
            'description' => 'The bathroom geyser in room 101 takes more than 30 minutes to warm up water.',
            'status' => 'resolved',
            'owner_reply' => 'Plumber replaced the heating coil on July 18th.',
        ]);

        Complaint::create([
            'room_id' => $room1->id,
            'tenant_id' => $tenant1->id,
            'owner_id' => $owner1->id,
            'category' => 'internet',
            'priority' => 'medium',
            'title' => 'WiFi connection dropping intermittently',
            'description' => 'Speed slows down during peak hours from 8 PM to 10 PM.',
            'status' => 'pending',
        ]);

        // 12. Notifications
        Notification::create([
            'user_id' => $tenant1->id,
            'title' => 'August Rent Invoice Generated',
            'message' => 'Your rent invoice for August 2026 (₹21,050) has been generated. Due date is ' . now()->addDays(15)->format('d M Y') . '.',
            'type' => 'bill_added',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $owner1->id,
            'title' => 'New Visit Booking Received',
            'message' => 'Priya Nair requested a room visit for Room 202 on ' . now()->addDays(2)->format('d M Y') . '.',
            'type' => 'booking_status',
            'is_read' => true,
        ]);

        // 13. Wishlists
        Wishlist::create([
            'tenant_id' => $tenant1->id,
            'room_id' => $room2->id,
        ]);

        // 14. Reviews
        Review::create([
            'room_id' => $room1->id,
            'tenant_id' => $tenant1->id,
            'rating' => 5,
            'comment' => 'Excellent room! Very peaceful environment, high-speed WiFi, and very responsive owner.',
        ]);

        // 15. Blogs
        Blog::create([
            'title' => 'Top 10 Tips for Finding Perfect Rental Accommodation',
            'slug' => 'top-10-tips-finding-rental-accommodation',
            'excerpt' => 'Discover how to choose the right location, negotiate rent, and verify property amenities before signing your agreement.',
            'content' => '<p>Finding the right rental room can be stressful. Always check the proximity to your workplace, verify water supply and power backup, and inspect safety measures like CCTV and smart locks...</p>',
            'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80',
            'author' => 'Rental Expert Team',
            'is_published' => true,
        ]);

        Blog::create([
            'title' => 'How Room Owners Can Maximize Rental Yields in 2026',
            'slug' => 'how-room-owners-maximize-rental-yields-2026',
            'excerpt' => 'Learn key strategies to modernize property management, automate billing, and attract high-quality long-term tenants.',
            'content' => '<p>Digitalizing property management reduces vacancy rates and eliminates rent default risks. Automated SMS/WhatsApp reminders and online bill generation streamline cash flow...</p>',
            'image' => 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=800&q=80',
            'author' => 'Property Tech Insights',
            'is_published' => true,
        ]);

        // 16. FAQs
        Faq::create([
            'question' => 'How do I schedule a room visit?',
            'answer' => 'Search for your preferred room, click on "Book Room" or "Schedule Visit", select your preferred date/time, and the owner will confirm your appointment instantly.',
            'category' => 'Tenant FAQs',
            'sort_order' => 1,
        ]);

        Faq::create([
            'question' => 'What happens during the 10-day Free Trial for Owners?',
            'answer' => 'When a new Room Owner registers, a 10-day Free Trial is automatically activated with full access to add properties, manage rooms, track tenants, and generate digital bills.',
            'category' => 'Owner FAQs',
            'sort_order' => 2,
        ]);

        // 17. Banners
        Banner::create([
            'title' => 'Modern Subscription Rental Platform',
            'subtitle' => 'Seamless room management for owners and hassle-free living for tenants',
            'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80',
            'link' => '/search-rooms',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // 18. Templates
        Template::create([
            'type' => 'email',
            'name' => 'Monthly Rent Due Reminder',
            'slug' => 'rent-due-reminder-email',
            'subject' => 'Reminder: Rent due for {MONTH}',
            'body' => 'Dear {TENANT_NAME}, your rent bill for {MONTH} of amount ₹{AMOUNT} is due on {DUE_DATE}. Please make payment online via your tenant portal.',
        ]);

        Template::create([
            'type' => 'whatsapp',
            'name' => 'Bill Invoice Generated WhatsApp',
            'slug' => 'bill-generated-whatsapp',
            'subject' => 'New Bill Notice',
            'body' => 'Hello {TENANT_NAME}! Your {MONTH} rent bill of ₹{AMOUNT} is ready. Pay online: {PAYMENT_LINK}',
        ]);

        // 19. Audit Logs
        AuditLog::create([
            'user_id' => $owner1->id,
            'action' => 'REGISTER_OWNER',
            'module' => 'Authentication',
            'description' => 'Room Owner Rajesh Sharma registered and started 10-day trial.',
            'ip_address' => '127.0.0.1',
        ]);

        AuditLog::create([
            'user_id' => $owner1->id,
            'action' => 'CREATE_BILL',
            'module' => 'Bills Management',
            'description' => 'Generated monthly rent bill RENT-2026-0701 for Room 101.',
            'ip_address' => '127.0.0.1',
        ]);
    }
}
