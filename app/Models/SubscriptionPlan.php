<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'duration_days',
        'max_properties',
        'max_rooms',
        'max_images',
        'max_tenants',
        'support_level',
        'reports_enabled',
        'sms_credits',
        'whatsapp_credits',
        'storage_mb',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'reports_enabled' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function subscriptions()
    {
        return $this->hasMany(OwnerSubscription::class, 'plan_id');
    }
}
