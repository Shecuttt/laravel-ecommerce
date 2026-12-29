<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('status')
                    ->options(fn (Order $record): array => collect([$record->status, ...$record->status->nextStatuses()])
                        ->mapWithKeys(fn (OrderStatus $status) => [$status->value => $status->getLabel()])
                        ->all())
                    ->helperText('Membatalkan pesanan mengembalikan stok produknya.')
                    ->selectablePlaceholder(false)
                    ->required(),
                Select::make('payment_status')
                    ->label('Status pembayaran')
                    ->options(PaymentStatus::class)
                    ->selectablePlaceholder(false)
                    ->required(),
                TextInput::make('recipient_name')
                    ->label('Penerima')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Nomor HP')
                    ->tel()
                    ->maxLength(20),
                Textarea::make('shipping_address')
                    ->label('Alamat pengiriman')
                    ->required()
                    ->maxLength(500)
                    ->columnSpanFull(),
                TextEntry::make('delivery_area_name')
                    ->label('Kecamatan')
                    ->placeholder('-')
                    ->columnSpanFull(),
                RepeatableEntry::make('items')
                    ->label('Produk')
                    ->schema([
                        TextEntry::make('product_name')->label('Nama'),
                        TextEntry::make('quantity')->label('Jumlah'),
                        TextEntry::make('unit_price')->label('Harga satuan')->money('IDR', decimalPlaces: 0),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                TextEntry::make('shipping_fee')
                    ->label('Ongkir')
                    ->money('IDR', decimalPlaces: 0),
                TextEntry::make('total_amount')
                    ->label('Total')
                    ->money('IDR', decimalPlaces: 0),
            ]);
    }
}
