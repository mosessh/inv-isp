<?php
// app/Models/Router.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Router extends Model
{
    protected $fillable = [
        'router_type','kit_number','model','mac_address','activation_date','status',
        'location_id','customer_id','region','meta','created_by','updated_by','deleted_by'
    ];
    protected $casts = ['activation_date'=>'date','meta'=>'array'];
    public function location(){ return $this->belongsTo(Location::class); }
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function accessPoints(){ return $this->hasMany(AccessPoint::class); }
    public function assignedAccessPoints(){ return $this->hasMany(AccessPoint::class)->whereNotNull('customer_id'); } 
   
}
