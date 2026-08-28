<?php

namespace App\Filament\Resources\BarangMasuks\Schemas;

use App\Models\Barang;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class BarangMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('no_refrensi')
                    ->label('No. Referensi')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(fn () => 'BM-'.now()->format('Ymd').'-'.strtoupper(Str::random(4))),

                Select::make('gudang_id')
                    ->label('Gudang')
                    ->relationship('gudang', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('tanggal')->required()->default(now()),

                Select::make('status')
                    ->options(['aktif' => 'Aktif', 'dibatalkan' => 'Dibatalkan'])
                    ->default('aktif')
                    ->disabledOn('create')
                    ->helperText('Pembatalan dilakukan lewat tombol "Batalkan" di tabel, bukan di sini.')
                    ->required(),

                // user_id diisi otomatis dari user login, lihat CreateBarangMasuk

                Repeater::make('details')
                    ->relationship('details')
                    ->label('Daftar Barang Masuk')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang')
                            ->relationship('barang', 'nama_barang')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set) {
                                $barang = Barang::find($state);
                                $set('harga_beli', $barang?->harga_pokok);
                            }),

                        TextInput::make('qty')->numeric()->minValue(1)->required(),

                        TextInput::make('harga_beli')
                            ->label('Harga Beli / satuan')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                    ])
                    ->columns(3)
                    ->addActionLabel('+ Tambah Barang')
                    ->reorderable(false)
                    ->required()
                    ->minItems(1),
            ]);
    }
}