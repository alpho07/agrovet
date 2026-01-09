<?php

namespace App\Services;

use App\Models\TempInventoryRequest;
use App\Models\InventoryItem;
use App\Models\InventoryStock;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TempInventoryApprovalService
{
    public function approve(TempInventoryRequest $record, User $approver): void
    {
        DB::transaction(function () use ($record, $approver) {

            $record->update([
                'approval_status' => 'approved',
                'approved_by' => $approver->id,
            ]);

            $item = InventoryItem::create([
                'name' => $record->item_name,
                'sku' => 'SKU-' . time(),
                'unit' => 'Piece',
                'base_price' => $record->base_price ?? 0,
                'is_active' => true,
            ]);

            InventoryStock::updateOrCreate(
                [
                    'agrovet_id' => $record->agrovet_id,
                    'inventory_item_id' => $item->id,
                ],
                [
                    'quantity' => DB::raw('quantity + ' . $record->quantity),
                    'min_stock_level' => 0,
                ]
            );
        });
    }
}
