<?php

namespace App\Filament\Admin\Resources\SupplyRequestApprovals\Pages;

use App\Filament\Admin\Resources\SupplyRequestApprovals\SupplyRequestApprovalResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSupplyRequestApproval extends EditRecord
{
    protected static string $resource = SupplyRequestApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
