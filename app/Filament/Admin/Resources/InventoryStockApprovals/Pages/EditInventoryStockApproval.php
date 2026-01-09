<?php

namespace App\Filament\Admin\Resources\InventoryStockApprovals\Pages;

use App\Filament\Admin\Resources\InventoryStockApprovals\InventoryStockApprovalResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditInventoryStockApproval extends EditRecord
{
    protected static string $resource = InventoryStockApprovalResource::class;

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
