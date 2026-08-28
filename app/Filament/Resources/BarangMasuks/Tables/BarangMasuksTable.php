<?php

namespace App\Filament\Resources\BarangMasuks\Tables;

use App\Models\BarangMasuk;
use App\Models\Pembatalan;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BarangMasuksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_refrensi')
                    ->label('No. Referensi')
                    ->searchable(),

                TextColumn::make('gudang.nama')
                    ->label('Gudang')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Dibuat Oleh'),

                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('details_sum_qty')
                    ->label('Total Qty')
                    ->state(function (BarangMasuk $record) {
                        return $record->details()->sum('qty');
                    }),

                TextColumn::make('status')
                    ->badge()
                    ->color(function (string $state) {
                        return $state === 'aktif'
                            ? 'success'
                            : 'danger';
                    }),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diubah')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                SelectFilter::make('gudang_id')
                    ->label('Gudang')
                    ->relationship('gudang', 'nama'),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'dibatalkan' => 'Dibatalkan',
                    ]),
            ])

            ->recordActions([
                ViewAction::make(),

                EditAction::make()
                    ->visible(function (BarangMasuk $record) {
                        return $record->status === 'aktif';
                    }),

                Action::make('batalkan')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(function (BarangMasuk $record) {
                        return $record->status === 'aktif';
                    })
                    ->requiresConfirmation()
                    ->schema([
                        Textarea::make('alasan')
                            ->label('Alasan Pembatalan')
                            ->required(),
                    ])
                    ->action(function (BarangMasuk $record, array $data) {

                        Pembatalan::create([
                            'no_referensi' => 'BTL-'
                                . now()->format('Ymd')
                                . '-'
                                . strtoupper(Str::random(4)),

                            'transaksi_type' => BarangMasuk::class,

                            'transaksi_id' => $record->id,

                            'alasan' => $data['alasan'],

                            'tanggal' => now(),

                            'user_id' => Auth::id(),
                        ]);

                        $record->update([
                            'status' => 'dibatalkan',
                        ]);

                        Notification::make()
                            ->title('Barang masuk berhasil dibatalkan')
                            ->success()
                            ->send();
                    }),
            ])

            ->toolbarActions([
                BulkActionGroup::make([]),
            ]);
    }
}