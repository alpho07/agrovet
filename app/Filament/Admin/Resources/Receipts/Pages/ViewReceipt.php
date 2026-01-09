<?php

namespace App\Filament\Admin\Resources\Receipts\Pages;

use App\Filament\Admin\Resources\Receipts\ReceiptResource;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ViewReceipt extends ViewRecord
{
    protected static string $resource = ReceiptResource::class;

    protected function resolveRecord(int | string $key): Model
    {
        return parent::resolveRecord($key)
            ->load([
                'supplyRequest.agrovet',
                'receiver',
                'items.inventoryItem',
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generateInvoice')
                ->label('Generate Invoice')
                ->icon('heroicon-o-document-text')
                ->color('success')
                ->visible(fn() => ! $this->record->invoice)
                ->requiresConfirmation()
                ->action(function () {

                    \DB::transaction(function () {

                        $receipt = $this->record->load([
                            'items.inventoryItem',
                            'supplyRequest.items',
                        ]);

                        $total = 0;

                        $invoice = Invoice::create([
                            'receipt_id' => $receipt->id,
                            'invoice_number' => 'INV-' . Str::upper(Str::random(8)),
                            'invoice_date' => now(),
                            'total_amount' => 0,
                            'amount_paid' => 0,
                            'balance' => 0,
                            'status' => 'unpaid',
                        ]);

                        foreach ($receipt->items as $receivedItem) {
                            $requestItem = $receipt->supplyRequest
                                ->items
                                ->firstWhere('inventory_item_id', $receivedItem->inventory_item_id);

                            $lineTotal = $receivedItem->quantity_received * $requestItem->negotiated_price;

                            InvoiceItem::create([
                                'invoice_id' => $invoice->id,
                                'inventory_item_id' => $receivedItem->inventory_item_id,
                                'quantity' => $receivedItem->quantity_received,
                                'unit_price' => $requestItem->negotiated_price,
                                'line_total' => $lineTotal,
                            ]);

                            $total += $lineTotal;
                        }

                        $invoice->update([
                            'total_amount' => $total,
                            'balance' => $total,
                        ]);
                    });

                    $this->redirect(\App\Filament\Admin\Resources\Invoices\InvoiceResource::getUrl());
                }),
        ];
    }
}
