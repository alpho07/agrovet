<?php

namespace App\Filament\Admin\Resources\SubCounties\Pages;

use App\Filament\Admin\Resources\SubCounties\SubCountyResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSubCounty extends ViewRecord
{
    protected static string $resource = SubCountyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
