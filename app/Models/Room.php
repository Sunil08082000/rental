<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_id',
        'owner_id',
        'room_number',
        'room_name',
        'floor_number',
        'room_type',
        'monthly_rent',
        'security_deposit',
        'maintenance_charge',
        'electricity_charge',
        'water_charge',
        'room_size',
        'occupancy',
        'max_occupancy',
        'available_status',
        'available_from',
        'description',
        'facilities',
        'cover_image',
        'images',
        'gender_preference',
        'is_featured',
        'views_count',
    ];

    protected $casts = [
        'facilities' => 'array',
        'images' => 'array',
        'monthly_rent' => 'float',
        'security_deposit' => 'float',
        'maintenance_charge' => 'float',
        'electricity_charge' => 'float',
        'water_charge' => 'float',
        'available_from' => 'date',
        'is_featured' => 'boolean',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function averageRating()
    {
        return round($this->reviews()->avg('rating') ?? 4.8, 1);
    }
}
