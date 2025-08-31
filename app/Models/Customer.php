<?php
// app/Models/Customer.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'customer_code',
        'name',
        'email',
        'phone',
        'location_id',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    /** Relationships */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function routers()
    {
        return $this->hasMany(Router::class);
    }

    public function accessPoints()
    {
        return $this->hasMany(AccessPoint::class);
    }

    /** Optional: direct relationship to payments through invoices */
    public function payments()
    {
        return $this->hasManyThrough(Payment::class, Invoice::class);
    }
}
