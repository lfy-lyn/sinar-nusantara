<?php

namespace App\Filament\Resources\TransferGudangs\Pages;

use App\Filament\Resources\TransferGudangs\TransferGudangResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTransferGudang extends ViewRecord
{
    protected static string $resource = TransferGudangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
