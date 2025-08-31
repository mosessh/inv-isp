<?php
// app/Models/SmsLog.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    protected $fillable=['customer_id','phone_number','template_used','message','status','sent_at'];
    protected $casts = ['sent_at'=>'datetime'];
    public function customer(){ return $this->belongsTo(Customer::class); }
}
