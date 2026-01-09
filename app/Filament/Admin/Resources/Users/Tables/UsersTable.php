<?php

namespace App\Filament\Admin\Resources\Users\Tables;

use App\Filament\Admin\Resources\Users\UserResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('role.name')
                    ->label('Role')
                    ->badge(),

                Tables\Columns\TextColumn::make('parent.name')
                    ->label('Primary Supervisor')
                    ->sortable(),

                Tables\Columns\TextColumn::make('subordinates_count')
                    ->label('Subordinates')
                    ->counts('subordinates')
                    ->badge(),

            ])->toolbarActions([
                  Action::make('impersonate')
                    ->label('Login As')
                    ->icon('heroicon-o-arrow-right-on-rectangle')
                    ->visible(fn($record) => auth()->user()->hasAnyRole(['Shop Owner (SO)',
    'Super Admin (SA)',
    'super_admin']))
                    ->action(fn($record) => auth()->user()->impersonate($record))
            ])
             ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])

            ->defaultSort('name')
            ->recordUrl(fn($record) => UserResource::getUrl('view', ['record' => $record]));
    }
}
