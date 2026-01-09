<?php

namespace App\Filament\Admin\Resources\TempInventoryRequests\Pages;

use App\Filament\Admin\Resources\TempInventoryRequests\TempInventoryRequestResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTempInventoryRequest extends ViewRecord
{
    protected static string $resource = TempInventoryRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
