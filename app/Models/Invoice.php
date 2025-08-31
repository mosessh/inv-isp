<?php

// app/Models/Invoice.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'customer_id',
        'invoice_number',
        'amount',
        'due_date',
        'status',
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount'   => 'decimal:2',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Computed balance
    public function getBalanceAttribute()
    {
        return (float)$this->amount - (float)$this->payments()->sum('amount');
    }

    // Auto-generate invoice_number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (empty($invoice->invoice_number)) {
                // Get the last inserted invoice
                $latest = self::latest('id')->first();
                $nextId = $latest ? $latest->id + 1 : 1;

                // Format: INV-2025-00001
                $year = now()->format('Y');
                $invoice->invoice_number = 'INV-' . $year . '-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
            }
        });
    }
}
