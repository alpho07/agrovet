<?php

namespace App\Filament\Admin\Resources\Receipts\Pages;

use App\Filament\Admin\Resources\Receipts\ReceiptResource;
use App\Models\ReceiptItem;
use App\Models\InventoryStock;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateReceipt extends CreateRecord
{
    protected static string $resource = ReceiptResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['received_by'] = auth()->id();
        return $data;
    }

    /**
     * 🔒 Single source of truth for receipt creation
     */
    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            // 1️⃣ Extract repeater items from form state
            $items = $data['items'] ?? [];
            unset($data['items']);

            // 2️⃣ Create receipt
            $receipt = static::getModel()::create($data);

            // 3️⃣ Persist receipt items + reduce inventory
            foreach ($items as $item) {
                ReceiptItem::create([
                    'receipt_id' => $receipt->id,
                    'inventory_item_id' => $item['inventory_item_id'],
                    'quantity_received' => $item['quantity_received'],
                ]);

                $stock = InventoryStock::firstOrCreate(
                    ['inventory_item_id' => $item['inventory_item_id']],
                    ['quantity' => 0]
                );

                $stock->quantity -= $item['quantity_received'];
                $stock->save();
            }

            // 4️⃣ Update supply request status
            $receipt->supplyRequest->update([
                'status' => 'received',
            ]);

            return $receipt;
        });
    }
}
