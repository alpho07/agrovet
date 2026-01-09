<?php

namespace App\Filament\Admin\Resources\SupplyRequestApprovals\Pages;

use App\Filament\Admin\Resources\SupplyRequestApprovals\SupplyRequestApprovalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSupplyRequestApprovals extends ListRecords
{
    protected static string $resource = SupplyRequestApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
