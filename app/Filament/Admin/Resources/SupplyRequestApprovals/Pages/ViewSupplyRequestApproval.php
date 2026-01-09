<?php

namespace App\Filament\Admin\Resources\SupplyRequestApprovals\Pages;

use App\Filament\Admin\Resources\SupplyRequestApprovals\SupplyRequestApprovalResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSupplyRequestApproval extends ViewRecord
{
    protected static string $resource = SupplyRequestApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
