<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class TempInventoryRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'inventory_item_id',
        'agrovet_id',
        'user_id',
        'quantity',
        'status',
        'notes',
        'approval_status',
        'approved_by',
    ];

    public function approve(User $user)
    {
        $this->approval_status = 'approved';
        $this->approved_by = $user->id;
        $this->save();

        // Create final inventory item
        $item = InventoryItem::create([
            'name' => $this->item_name,
            'sku' => 'SKU-' . time(),
            'unit' => 'Piece',
            'base_price' => 0,
            'is_active' => true,
        ]);

        InventoryStock::updateOrCreate(
            [
                'agrovet_id' => $this->agrovet_id,
                'inventory_item_id' => $item->id,
            ],
            [
                'quantity' => DB::raw('quantity + ' . $this->quantity),
                'min_stock_level' => 0,
            ]
        );
    }
}
