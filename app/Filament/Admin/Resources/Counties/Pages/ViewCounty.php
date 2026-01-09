<?php

namespace App\Filament\Admin\Resources\Counties\Pages;

use App\Filament\Admin\Resources\Counties\CountyResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCounty extends ViewRecord
{
    protected static string $resource = CountyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
