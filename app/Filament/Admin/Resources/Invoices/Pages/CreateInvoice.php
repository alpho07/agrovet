<?php

namespace App\Filament\Admin\Resources\Invoices\Pages;

use App\Filament\Admin\Resources\Invoices\InvoiceResource;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            $receipt = \App\Models\Receipt::with([
                'items.inventoryItem',
                'supplyRequest.items',
            ])->findOrFail($data['receipt_id']);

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

            return $invoice;
        });
    }
}
