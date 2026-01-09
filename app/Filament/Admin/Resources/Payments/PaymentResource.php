<?php

namespace App\Filament\Admin\Resources\Payments;

use App\Filament\Admin\Resources\Payments\Pages;
use App\Filament\Admin\Resources\Payments\Schemas;
use App\Filament\Admin\Resources\Payments\Tables;
use App\Models\Payment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Banknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Finance';

    protected static ?string $navigationLabel = 'Payments';

    public static function form(Schema $schema): Schema
    {
        return Schemas\PaymentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return Schemas\PaymentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return Tables\PaymentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'view'   => Pages\ViewPayment::route('/{record}'),
        ];
    }
}
