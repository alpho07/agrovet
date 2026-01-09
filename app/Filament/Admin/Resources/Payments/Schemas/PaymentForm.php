<?php

namespace App\Filament\Admin\Resources\Payments\Schemas;

use App\Models\Invoice;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Select::make('invoice_id')
                    ->label('Invoice')
                    ->options(
                        Invoice::query()
                            ->whereIn('status', ['unpaid', 'partially_paid'])
                            ->get()
                            ->mapWithKeys(fn ($invoice) => [
                                $invoice->id =>
                                    $invoice->invoice_number
                                    .' | '.$invoice->receipt->supplyRequest->agrovet->name
                                    .' | Balance: KES '.number_format($invoice->balance, 2),
                            ])
                    )
                    ->searchable()
                    ->required()
                    ->columnSpan(2),

                TextInput::make('amount')
                    ->label('Payment Amount')
                    ->numeric()
                    ->required()
                    ->rule(function (callable $get) {
                        return function ($attribute, $value, $fail) use ($get) {
                            $invoice = Invoice::find($get('invoice_id'));
                            if ($invoice && $value > $invoice->balance) {
                                $fail('Payment amount cannot exceed invoice balance.');
                            }
                        };
                    }),

                Select::make('method')
                    ->label('Payment Method')
                    ->options([
                        'cash' => 'Cash',
                        'mpesa' => 'Mpesa',
                        'bank_transfer' => 'Bank Transfer',
                        'cheque' => 'Cheque',
                    ])
                    ->required(),

                DateTimePicker::make('paid_at')
                    ->label('Paid At')
                    ->default(now())
                    ->required(),

                Textarea::make('reference')
                    ->label('Reference / Notes')
                    ->columnSpan(2),
            ]);
    }
}
