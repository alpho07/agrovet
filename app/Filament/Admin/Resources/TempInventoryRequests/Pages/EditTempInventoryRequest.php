<?php

namespace App\Filament\Admin\Resources\TempInventoryRequests\Pages;

use App\Filament\Admin\Resources\TempInventoryRequests\TempInventoryRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTempInventoryRequest extends EditRecord
{
    protected static string $resource = TempInventoryRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
