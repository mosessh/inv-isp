<?php

// app/Models/Plan.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable=['name','price','billing_cycle','features'];
    protected $casts=['price'=>'decimal:2'];
    public function subscriptions(){ return $this->hasMany(Subscription::class); }
}
