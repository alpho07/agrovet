<?php

namespace App\Filament\Admin\Resources\Payments\Pages;

use App\Filament\Admin\Resources\Payments\PaymentResource;
use App\Models\Invoice;
use App\Models\Payment;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            $invoice = Invoice::lockForUpdate()->findOrFail($data['invoice_id']);

            $payment = Payment::create($data);

            $totalPaid = $invoice->payments()->sum('amount');
            $balance = $invoice->total_amount - $totalPaid;

            $invoice->update([
                'amount_paid' => $totalPaid,
                'balance' => $balance,
                'status' => $balance <= 0
                    ? 'paid'
                    : 'partially_paid',
            ]);

            return $payment;
        });
    }
}
