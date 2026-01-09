<?php

namespace App\Filament\Admin\Resources\SupplyRequests\Pages;

use App\Filament\Admin\Resources\SupplyRequests\SupplyRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSupplyRequest extends CreateRecord
{
    protected static string $resource = SupplyRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['requested_by'] = auth()->id();
        $data['status'] = 'pending_approval';

        return $data;
    }
}
