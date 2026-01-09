<?php

namespace App\Filament\Admin\Resources\InventoryItems\Pages;

use App\Filament\Admin\Resources\InventoryItems\InventoryItemResource;
use App\Models\InventoryStockRequest;
use Filament\Resources\Pages\CreateRecord;

class CreateInventoryItem extends CreateRecord
{
    protected static string $resource = InventoryItemResource::class;

    protected function afterCreate(): void
    {
        if (
            auth()->user()?->hasRole('Production Manager (PM)')
            && ! empty($this->data['initial_quantity'])
        ) {
            InventoryStockRequest::create([
                'inventory_item_id' => $this->record->id,
                'type' => 'increase',
                'requested_quantity' => $this->data['initial_quantity'],
                'requested_by' => auth()->id(),
            ]);
        }
    }
}
