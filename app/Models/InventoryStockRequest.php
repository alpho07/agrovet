<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryStockRequest extends Model
{
    protected $fillable = [
        'inventory_item_id',
        'type',
        'requested_quantity',
        'reason',
        'status',
        'requested_by',
        'approved_by',
        'approved_at',
    ];

    public function item()
    {
        return $this->belongsTo(InventoryItem::class,'inventory_item_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
