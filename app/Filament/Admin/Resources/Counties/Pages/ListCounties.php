<?php

namespace App\Filament\Admin\Resources\Counties\Pages;

use App\Filament\Admin\Resources\Counties\CountyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCounties extends ListRecords
{
    protected static string $resource = CountyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
