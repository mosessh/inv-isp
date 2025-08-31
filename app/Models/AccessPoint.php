<?php

// app/Models/AccessPoint.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessPoint extends Model
{
    protected $fillable = [
        'ap_code',
        'model',
        'mac_address',
        'installation_date',
        'status',
        'router_id',
        'location_id',
        'customer_id',   // ✅ add this
        'gis_code',
        'photo_url',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'installation_date' => 'date',
    ];

    public function router()
    {
        return $this->belongsTo(Router::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}

