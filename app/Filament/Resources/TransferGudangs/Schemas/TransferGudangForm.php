<?php

namespace App\Filament\Resources\TransferGudangs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TransferGudangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('no_refrensi')
                    ->label('No. Referensi')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(fn () => 'TF-'.now()->format('Ymd').'-'.strtoupper(Str::random(4))),

                Select::make('gudang_asal')
                    ->label('Gudang Asal')
                    ->relationship('gudangAsal', 'nama')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required(),

                Select::make('gudang_tujuan')
                    ->label('Gudang Tujuan')
                    ->relationship('gudangTujuan', 'nama')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->rules(['different:gudang_asal'])
                    ->validationMessages([
                        'different' => 'Gudang tujuan harus berbeda dari gudang asal.',
                    ]),

                DatePicker::make('tanggal')->required()->default(now()),

                Select::make('status')
                    ->options(['aktif' => 'Aktif', 'dibatalkan' => 'Dibatalkan'])
                    ->default('aktif')
                    ->disabledOn('create')
                    ->helperText('Pembatalan dilakukan lewat tombol "Batalkan" di tabel, bukan di sini.')
                    ->required(),

                // user_id diisi otomatis dari user login, lihat CreateTransferGudang

                Repeater::make('details')
                    ->relationship('details')
                    ->label('Daftar Barang yang Ditransfer')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang')
                            ->relationship('barang', 'nama_barang')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('qty')->numeric()->minValue(1)->required(),
                    ])
                    ->columns(2)
                    ->addActionLabel('+ Tambah Barang')
                    ->reorderable(false)
                    ->required()
                    ->minItems(1),
            ]);
    }
}