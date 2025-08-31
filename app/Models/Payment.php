<?php

// app/Models/Payment.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['invoice_id','amount','method','transaction_id'];
    protected $casts = ['amount'=>'decimal:2'];
    public function invoice(){ return $this->belongsTo(Invoice::class); }
}
