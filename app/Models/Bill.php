<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_number',
        'room_id',
        'owner_id',
        'tenant_id',
        'bill_month',
        'rent_amount',
        'electricity_amount',
        'water_amount',
        'maintenance_amount',
        'other_charges',
        'late_fee',
        'discount',
        'gst_amount',
        'total_amount',
        'due_date',
        'status',
        'pdf_path',
    ];

    protected $casts = [
        'rent_amount' => 'float',
        'electricity_amount' => 'float',
        'water_amount' => 'float',
        'maintenance_amount' => 'float',
        'other_charges' => 'float',
        'late_fee' => 'float',
        'discount' => 'float',
        'gst_amount' => 'float',
        'total_amount' => 'float',
        'due_date' => 'date',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
