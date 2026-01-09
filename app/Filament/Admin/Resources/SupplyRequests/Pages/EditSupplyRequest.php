<?php

namespace App\Filament\Admin\Resources\SupplyRequests\Pages;

use App\Filament\Admin\Resources\SupplyRequests\SupplyRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSupplyRequest extends EditRecord
{
    protected static string $resource = SupplyRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
