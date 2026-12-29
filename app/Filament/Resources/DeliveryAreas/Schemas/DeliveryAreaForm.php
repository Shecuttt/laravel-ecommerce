<?php

namespace App\Filament\Resources\DeliveryAreas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DeliveryAreaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Kecamatan')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('shipping_fee')
                    ->label('Ongkir')
                    ->required()
                    ->integer()
                    ->minValue(0)
                    ->prefix('Rp'),
                Toggle::make('is_active')
                    ->label('Dilayani')
                    ->default(true),
            ]);
    }
}
