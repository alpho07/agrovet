<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'receipt_id',
        'invoice_number',
        'total_amount',
        'amount_paid',
        'balance',
        'status',
        'invoice_date',
        'due_date',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
    ];

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
