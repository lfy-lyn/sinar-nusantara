<?php

namespace App\Filament\Resources\TransferGudangs\Pages;

use App\Filament\Resources\TransferGudangs\TransferGudangResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTransferGudangs extends ListRecords
{
    protected static string $resource = TransferGudangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
