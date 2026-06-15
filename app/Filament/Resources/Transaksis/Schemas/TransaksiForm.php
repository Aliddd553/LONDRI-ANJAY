<?php

namespace App\Filament\Resources\Transaksis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransaksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('id_pelanggan')
                    ->relationship('pelanggan', 'nama_pelanggan')
                    ->required(),

                Select::make('id_pegawai')
                    ->relationship('pegawai', 'nama_pegawai')
                    ->required(),

                DatePicker::make('tanggal_selesai'),

                Select::make('status_transaksi')
                    ->options([
                        'Proses' => 'Proses',
                        'Selesai' => 'Selesai',
                        'Diambil' => 'Diambil',
                        'Batal' => 'Batal',
                    ])
                    ->default('Proses'),

                TextInput::make('total_bayar')
                    ->numeric()
                    ->default(0),
            ]);
    }
}