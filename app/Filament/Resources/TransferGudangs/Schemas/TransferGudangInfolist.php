<?php

namespace App\Filament\Resources\TransferGudangs\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TransferGudangInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('no_refrensi')->label('No. Referensi'),
                TextEntry::make('gudangAsal.nama')->label('Dari Gudang'),
                TextEntry::make('gudangTujuan.nama')->label('Ke Gudang'),
                TextEntry::make('user.name')->label('Dibuat oleh'),
                TextEntry::make('tanggal')->date(),
                TextEntry::make('status')->badge(),
                RepeatableEntry::make('details')
                    ->label('Daftar Barang')
                    ->schema([
                        TextEntry::make('barang.nama_barang')->label('Barang'),
                        TextEntry::make('qty')->label('Qty'),
                    ])
                    ->columns(2),
                TextEntry::make('created_at')->dateTime()->placeholder('-'),
                TextEntry::make('updated_at')->dateTime()->placeholder('-'),
            ]);
    }
}
