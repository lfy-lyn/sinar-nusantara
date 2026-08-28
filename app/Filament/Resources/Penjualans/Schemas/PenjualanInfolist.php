<?php

namespace App\Filament\Resources\Penjualans\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PenjualanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('no_invoice')->label('No. Invoice'),
                TextEntry::make('gudang.nama')->label('Gudang'),
                TextEntry::make('pelanggan.name')->label('Pelanggan'),
                TextEntry::make('user.name')->label('Kasir'),
                TextEntry::make('tanggal')->date(),
                TextEntry::make('total')->money('IDR'),
                TextEntry::make('status')->badge(),
                RepeatableEntry::make('details')
                    ->label('Item Penjualan')
                    ->schema([
                        TextEntry::make('barang.nama_barang')->label('Barang'),
                        TextEntry::make('qty')->label('Qty'),
                        TextEntry::make('harga_jual')->label('Harga Jual')->money('IDR'),
                        TextEntry::make('subtotal')->money('IDR'),
                    ])
                    ->columns(4),
                TextEntry::make('created_at')->dateTime()->placeholder('-'),
                TextEntry::make('updated_at')->dateTime()->placeholder('-'),
            ]);
    }
}