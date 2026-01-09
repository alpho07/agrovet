<?php

namespace App\Filament\Admin\Resources\SupplyRequestApprovals\Pages;

use App\Filament\Admin\Resources\SupplyRequestApprovals\SupplyRequestApprovalResource;
use App\Models\SupplyRequest;
use Filament\Resources\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ReviewSupplyRequest extends Page
{
    protected static string $resource = SupplyRequestApprovalResource::class;

    protected  string $view = 'filament.pages.review';

    /**
     * ✅ THIS makes $record available to Blade
     */
    public SupplyRequest $record;

    /**
     * Filament calls mount() automatically
     */
    public function mount(SupplyRequest $record): void
    {
        $this->record = $record->load([
            'agrovet',
            'requester',
            'items.inventoryItem',
        ]);
    }

    public function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label('Approve')
                ->color('success')
                ->requiresConfirmation()
                ->action(fn () => $this->approve()),

            Action::make('reject')
                ->label('Reject')
                ->color('danger')
                ->requiresConfirmation()
                ->action(fn () => $this->reject()),
        ];
    }

    protected function approve(): void
    {
        $this->record->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        Notification::make()
            ->title('Supply request approved')
            ->success()
            ->send();

        $this->redirect(SupplyRequestApprovalResource::getUrl());
    }

    protected function reject(): void
    {
        $this->record->update([
            'status' => 'cancelled',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        Notification::make()
            ->title('Supply request rejected')
            ->danger()
            ->send();

        $this->redirect(SupplyRequestApprovalResource::getUrl());
    }
}
