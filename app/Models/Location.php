<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_id', // for nested locations
        'region',
        'address',
        'description',
    ];

    // Parent location
    public function parent()
    {
        return $this->belongsTo(Location::class, 'parent_id');
    }

    // Child locations
    public function children()
    {
        return $this->hasMany(Location::class, 'parent_id');
    }

    // Routers at this location
    public function routers()
    {
        return $this->hasMany(Router::class);
    }

    // Access points at this location
    public function accessPoints()
    {
        return $this->hasMany(AccessPoint::class);
    }
}
