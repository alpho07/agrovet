<?php

namespace App\Filament\Admin\Resources\Agrovets\Pages;

use App\Filament\Admin\Resources\Agrovets\AgrovetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAgrovets extends ListRecords
{
    protected static string $resource = AgrovetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
