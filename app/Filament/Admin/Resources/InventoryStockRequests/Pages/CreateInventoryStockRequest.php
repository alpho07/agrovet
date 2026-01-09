<?php

namespace App\Filament\Admin\Resources\InventoryStockRequests\Pages;

use App\Filament\Admin\Resources\InventoryStockRequests\InventoryStockRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInventoryStockRequest extends CreateRecord
{
    protected static string $resource = InventoryStockRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['requested_by'] = auth()->id();
        $data['status'] = 'pending';

        return $data;
    }
}
