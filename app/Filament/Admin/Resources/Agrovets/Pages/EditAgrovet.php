<?php

namespace App\Filament\Admin\Resources\Agrovets\Pages;

use App\Filament\Admin\Resources\Agrovets\AgrovetResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAgrovet extends EditRecord
{
    protected static string $resource = AgrovetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
