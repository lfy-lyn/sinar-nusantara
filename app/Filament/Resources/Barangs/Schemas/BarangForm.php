<?php

namespace App\Filament\Resources\Barangs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BarangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('SKU')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(fn () => 'SKU-'.strtoupper(Str::random(6))),

                TextInput::make('nama_barang')
                    ->required()
                    ->maxLength(255),

                
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                    ]),

                TextInput::make('satuan')
                    ->helperText('Contoh: pcs, dus, kg, box')
                    ->required(),

                TextInput::make('harga_pokok')
                    ->label('Harga Pokok (beli)')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                TextInput::make('harga_jual')
                    ->label('Harga Jual')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true)
                    ->required(),
            ]);
    }
}