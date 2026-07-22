<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'state', 'country', 'is_popular', 'image'];

    protected $casts = [
        'is_popular' => 'boolean',
    ];

    public function areas()
    {
        return $this->hasMany(Area::class);
    }
}
