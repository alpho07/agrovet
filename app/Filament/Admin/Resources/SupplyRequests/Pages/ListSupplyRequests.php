<?php

namespace App\Filament\Admin\Resources\SupplyRequests\Pages;

use App\Filament\Admin\Resources\SupplyRequests\SupplyRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSupplyRequests extends ListRecords
{
    protected static string $resource = SupplyRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
