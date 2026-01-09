<?php

namespace App\Filament\Admin\Resources\SubCounties\Pages;

use App\Filament\Admin\Resources\SubCounties\SubCountyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubCounties extends ListRecords
{
    protected static string $resource = SubCountyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
