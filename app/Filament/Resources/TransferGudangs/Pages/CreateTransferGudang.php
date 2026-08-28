<?php

namespace App\Filament\Resources\TransferGudangs\Pages;

use App\Filament\Resources\TransferGudangs\TransferGudangResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateTransferGudang extends CreateRecord
{
    protected static string $resource = TransferGudangResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();

        return $data;
    }
}