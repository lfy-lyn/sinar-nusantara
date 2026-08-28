<?php

namespace App\Filament\Resources\Penjualans\Schemas;

use App\Models\Barang;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class PenjualanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('no_invoice')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(fn() => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4))),

                Select::make('gudang_id')
                    ->label('Gudang')
                    ->relationship('gudang', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('pelanggan_id')
                    ->label('Pelanggan')
                    ->relationship('pelanggan', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        TextInput::make('nomor_hp'),
                        TextInput::make('alamat')->required(),
                    ]),

                DatePicker::make('tanggal')->required()->default(now()),

                Select::make('status')
                    ->options(['aktif' => 'Aktif', 'dibatalkan' => 'Dibatalkan'])
                    ->default('aktif')
                    ->disabledOn('create')
                    ->helperText('Pembatalan dilakukan lewat tombol "Batalkan" di tabel, bukan di sini.')
                    ->required(),

                // user_id diisi otomatis dari user login, lihat CreatePenjualan

                Repeater::make('details')
                    ->relationship('details')
                    ->label('Item Penjualan')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang')
                            ->relationship('barang', 'nama_barang')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set, Get $get) {
                                $barang = Barang::find($state);
                                $set('harga_jual', $barang?->harga_jual);
                                $set('subtotal', ($barang?->harga_jual ?? 0) * (int) ($get('qty') ?: 1));
                            }),

                        TextInput::make('qty')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get) {
                                $set('subtotal', (int) $get('qty') * (float) $get('harga_jual'));
                            }),

                        TextInput::make('harga_jual')
                            ->numeric()
                            ->prefix('Rp')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get) {
                                $set('subtotal', (int) $get('qty') * (float) $get('harga_jual'));
                            }),

                        TextInput::make('subtotal')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly()
                            ->required(),
                    ])
                    ->columns(4)
                    ->addActionLabel('+ Tambah Item')
                    ->reorderable(false)
                    ->required()
                    ->minItems(1)
                    ->live()

                    ->afterStateUpdated(function (Set $set, Get $get) {
                        $total = collect($get('details'))->sum(fn($item) => (float) ($item['subtotal'] ?? 0));
                        $set('total', $total);
                    }),

                TextInput::make('total')
                    ->numeric()
                    ->prefix('Rp')
                    ->readOnly()
                    ->required()
                    ->default(0),
            ]);
    }
}
