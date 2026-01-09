<?php

namespace App\Filament\Admin\Resources\Agrovets\Pages;

use App\Filament\Admin\Resources\Agrovets\AgrovetResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAgrovet extends ViewRecord
{
    protected static string $resource = AgrovetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
