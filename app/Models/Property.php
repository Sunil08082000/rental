<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'property_type',
        'address',
        'city',
        'area',
        'pincode',
        'lat',
        'lng',
        'description',
        'rules',
        'amenities',
        'cover_image',
        'is_active',
    ];

    protected $casts = [
        'amenities' => 'array',
        'lat' => 'float',
        'lng' => 'float',
        'is_active' => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
