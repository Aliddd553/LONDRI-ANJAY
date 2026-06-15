<?php

namespace App\Filament\Resources\Transaksis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class TransaksisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_transaksi')
                    ->label('ID'),

                TextColumn::make('pelanggan.nama_pelanggan')
                    ->label('Pelanggan'),

                TextColumn::make('pegawai.nama_pegawai')
                    ->label('Pegawai'),

                TextColumn::make('status_transaksi')
                    ->label('Status'),

                TextColumn::make('total_bayar')
                    ->label('Total Bayar')
                    ->money('IDR'),

                TextColumn::make('tanggal_terima')
                    ->label('Tanggal Terima')
                    ->dateTime('d M Y H:i'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}