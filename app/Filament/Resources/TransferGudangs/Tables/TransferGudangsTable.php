<?php

namespace App\Filament\Resources\TransferGudangs\Tables;

use App\Models\Pembatalan;
use App\Models\TransferGudang;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TransferGudangsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_refrensi')->label('No. Referensi')->searchable(),
                TextColumn::make('gudangAsal.nama')->label('Dari Gudang')->sortable(),
                TextColumn::make('gudangTujuan.nama')->label('Ke Gudang')->sortable(),
                TextColumn::make('user.name')->label('Dibuat oleh'),
                TextColumn::make('tanggal')->date()->sortable(),
                TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'aktif' ? 'success' : 'danger'),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options(['aktif' => 'Aktif', 'dibatalkan' => 'Dibatalkan']),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn (TransferGudang $record) => $record->status === 'aktif'),
                Action::make('batalkan')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (TransferGudang $record) => $record->status === 'aktif')
                    ->requiresConfirmation()
                    ->schema([
                        Textarea::make('alasan')->label('Alasan Pembatalan')->required(),
                    ])
                    ->action(function (TransferGudang $record, array $data) {
                        Pembatalan::create([
                            'no_referensi' => 'BTL-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                            'transaksi_type' => TransferGudang::class,
                            'transaksi_id' => $record->id,
                            'alasan' => $data['alasan'],
                            'tanggal' => now(),
                            'user_id' => Auth::id(),
                        ]);

                        $record->update(['status' => 'dibatalkan']);

                        Notification::make()->title('Transfer gudang berhasil dibatalkan')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}