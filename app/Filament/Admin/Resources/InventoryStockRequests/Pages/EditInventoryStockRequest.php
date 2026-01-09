<?php

namespace App\Filament\Admin\Resources\InventoryStockRequests\Pages;

use App\Filament\Admin\Resources\InventoryStockRequests\InventoryStockRequestResource;
use Filament\Resources\Pages\EditRecord;

class EditInventoryStockRequest extends EditRecord
{
    protected static string $resource = InventoryStockRequestResource::class;

    protected function authorizeAccess(): void
    {
        abort_if($this->record->status !== 'pending', 403);
    }
}
