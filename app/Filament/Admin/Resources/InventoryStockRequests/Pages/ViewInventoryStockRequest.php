<?php

namespace App\Filament\Admin\Resources\InventoryStockRequests\Pages;

use App\Filament\Admin\Resources\InventoryStockRequests\InventoryStockRequestResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInventoryStockRequest extends ViewRecord
{
    protected static string $resource = InventoryStockRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
