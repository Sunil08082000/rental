<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'role',
        'avatar',
        'gender',
        'occupation',
        'company',
        'emergency_contact',
        'current_address',
        'preferred_location',
        'home_name',
        'room_number',
        'id_proof_type',
        'id_proof_file',
        'business_name',
        'address',
        'city',
        'state',
        'pincode',
        'lat',
        'lng',
        'gst_number',
        'pan_number',
        'bank_details',
        'upi_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'lat' => 'float',
            'lng' => 'float',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isTenant(): bool
    {
        return $this->role === 'tenant';
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'user_id');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class, 'owner_id');
    }

    public function ownerSubscriptions()
    {
        return $this->hasMany(OwnerSubscription::class, 'user_id');
    }

    public function currentSubscription()
    {
        return $this->hasOne(OwnerSubscription::class, 'user_id')->latestOfMany();
    }

    public function tenantRecord()
    {
        return $this->hasOne(Tenant::class, 'tenant_user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'tenant_id');
    }

    public function ownerBookings()
    {
        return $this->hasMany(Booking::class, 'owner_id');
    }

    public function bills()
    {
        return $this->hasMany(Bill::class, 'tenant_id');
    }

    public function ownerBills()
    {
        return $this->hasMany(Bill::class, 'owner_id');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'tenant_id');
    }

    public function ownerComplaints()
    {
        return $this->hasMany(Complaint::class, 'owner_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id')->latest();
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'tenant_id');
    }
}
