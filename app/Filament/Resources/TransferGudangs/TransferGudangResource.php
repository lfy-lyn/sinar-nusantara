<?php

namespace App\Filament\Resources\TransferGudangs;

use App\Filament\Resources\TransferGudangs\Pages\CreateTransferGudang;
use App\Filament\Resources\TransferGudangs\Pages\EditTransferGudang;
use App\Filament\Resources\TransferGudangs\Pages\ListTransferGudangs;
use App\Filament\Resources\TransferGudangs\Pages\ViewTransferGudang;
use App\Filament\Resources\TransferGudangs\Schemas\TransferGudangForm;
use App\Filament\Resources\TransferGudangs\Schemas\TransferGudangInfolist;
use App\Filament\Resources\TransferGudangs\Tables\TransferGudangsTable;
use App\Models\TransferGudang;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TransferGudangResource extends Resource
{
    protected static ?string $model = TransferGudang::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'transfergudang';

    public static function form(Schema $schema): Schema
    {
        return TransferGudangForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TransferGudangInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TransferGudangsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTransferGudangs::route('/'),
            'create' => CreateTransferGudang::route('/create'),
            'view' => ViewTransferGudang::route('/{record}'),
            'edit' => EditTransferGudang::route('/{record}/edit'),
        ];
    }
}
