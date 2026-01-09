<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplyRequestItem extends Model
{
    protected $fillable = [
        'supply_request_id',
        'inventory_item_id',
        'quantity_requested',
        'base_price',
        'negotiated_price',
        'line_total',
    ];

    protected static function booted()
{
    static::saving(function ($item) {
        $item->line_total = $item->quantity_requested * $item->negotiated_price;
    });
}

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function supplyRequest()
    {
        return $this->belongsTo(SupplyRequest::class);
    }

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }
}
