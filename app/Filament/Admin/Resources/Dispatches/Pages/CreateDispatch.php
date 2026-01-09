<?php

namespace App\Filament\Admin\Resources\Dispatches\Pages;

use App\Filament\Admin\Resources\Dispatches\DispatchResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDispatch extends CreateRecord
{
    protected static string $resource = DispatchResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['dispatched_by'] = auth()->id();
        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->supplyRequest->update([
            'status' => 'dispatched',
        ]);
    }
}
