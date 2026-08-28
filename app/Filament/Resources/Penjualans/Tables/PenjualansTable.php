<?php

namespace App\Filament\Resources\Penjualans\Tables;

use App\Models\Pembatalan;
use App\Models\Penjualan;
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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PenjualansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_invoice')->label('No. Invoice')->searchable(),
                TextColumn::make('gudang.nama')->label('Gudang')->sortable(),
                TextColumn::make('pelanggan.name')->label('Pelanggan')->searchable(),
                TextColumn::make('user.name')->label('Kasir'),
                TextColumn::make('tanggal')->date()->sortable(),
                TextColumn::make('total')->money('IDR')->sortable(),
                TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'aktif' ? 'success' : 'danger'),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('gudang_id')->label('Gudang')->relationship('gudang', 'nama'),
                SelectFilter::make('status')->options(['aktif' => 'Aktif', 'dibatalkan' => 'Dibatalkan']),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn (Penjualan $record) => $record->status === 'aktif'),
                Action::make('batalkan')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Penjualan $record) => $record->status === 'aktif')
                    ->requiresConfirmation()
                    ->schema([
                        Textarea::make('alasan')->label('Alasan Pembatalan')->required(),
                    ])
                    ->action(function (Penjualan $record, array $data) {
                        Pembatalan::create([
                            'no_referensi' => 'BTL-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                            'transaksi_type' => Penjualan::class,
                            'transaksi_id' => $record->id,
                            'alasan' => $data['alasan'],
                            'tanggal' => now(),
                            'user_id' => Auth::id(),
                        ]);

                        $record->update(['status' => 'dibatalkan']);

                        Notification::make()->title('Penjualan berhasil dibatalkan')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}