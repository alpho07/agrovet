<?php

namespace App\Filament\Admin\Resources\TempInventoryRequests\Pages;

use App\Filament\Admin\Resources\TempInventoryRequests\TempInventoryRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTempInventoryRequests extends ListRecords
{
    protected static string $resource = TempInventoryRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
