<?php

namespace App\Filament\Resources\BarangMasuks\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BarangMasukInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('no_refrensi')->label('No. Referensi'),
                TextEntry::make('gudang.nama')->label('Gudang'),
                TextEntry::make('user.name')->label('Dibuat oleh'),
                TextEntry::make('tanggal')->date(),
                TextEntry::make('status')->badge(),
                RepeatableEntry::make('details')
                    ->label('Daftar Barang')
                    ->schema([
                        TextEntry::make('barang.nama_barang')->label('Barang'),
                        TextEntry::make('qty')->label('Qty'),
                        TextEntry::make('harga_beli')->label('Harga Beli')->money('IDR'),
                    ])
                    ->columns(3),
                TextEntry::make('created_at')->dateTime()->placeholder('-'),
                TextEntry::make('updated_at')->dateTime()->placeholder('-'),
            ]);
    }
}