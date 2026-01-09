<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplyRequest extends Model
{
    protected $fillable = [
        'agrovet_id',
        'requested_by',
        'status',
        'approved_by',
        'approved_at',
        'notes',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function agrovet()
    {
        return $this->belongsTo(Agrovet::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(SupplyRequestItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getTotalAmountAttribute(): float
    {
        return $this->items->sum('line_total');
    }
    public function isPendingApproval(): bool
    {
        return $this->status === 'pending_approval';
    }
    public function dispatch()
    {
        return $this->hasOne(Dispatch::class);
    }

    public function receipt()
    {
        return $this->hasOne(Receipt::class);
    }
}
