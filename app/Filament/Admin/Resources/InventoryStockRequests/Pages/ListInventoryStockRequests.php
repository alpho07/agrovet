<?php

namespace App\Filament\Admin\Resources\InventoryStockRequests\Pages;

use App\Filament\Admin\Resources\InventoryStockRequests\InventoryStockRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInventoryStockRequests extends ListRecords
{
    protected static string $resource = InventoryStockRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
