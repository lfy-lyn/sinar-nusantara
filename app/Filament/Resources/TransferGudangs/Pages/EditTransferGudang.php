<?php

namespace App\Filament\Resources\TransferGudangs\Pages;

use App\Filament\Resources\TransferGudangs\TransferGudangResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTransferGudang extends EditRecord
{
    protected static string $resource = TransferGudangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
