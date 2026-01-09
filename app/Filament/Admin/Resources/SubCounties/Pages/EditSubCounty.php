<?php

namespace App\Filament\Admin\Resources\SubCounties\Pages;

use App\Filament\Admin\Resources\SubCounties\SubCountyResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSubCounty extends EditRecord
{
    protected static string $resource = SubCountyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
