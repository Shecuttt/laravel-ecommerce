<?php

namespace App\Filament\Resources\DeliveryAreas\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class DeliveryAreasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Kecamatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('shipping_fee')
                    ->label('Ongkir')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Dilayani'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
