<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'sku',
        'unit',
        'base_price',
        'description',
        'is_active',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function stock()
    {
        return $this->hasOne(InventoryStock::class);
    }

    public function stockRequests()
    {
        return $this->hasMany(InventoryStockRequest::class);
    }
}
