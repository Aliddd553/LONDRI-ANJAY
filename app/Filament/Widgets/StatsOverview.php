<?php

namespace App\Filament\Widgets;

use App\Models\Pelanggan;
use App\Models\Pegawai;
use App\Models\Layanan;
use App\Models\Transaksi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make('Pelanggan', Pelanggan::count())
                ->description('Total Pelanggan')
                ->color('primary'),

            Stat::make('Pegawai', Pegawai::count())
                ->description('Total Pegawai')
                ->color('success'),

            Stat::make('Layanan', Layanan::count())
                ->description('Jenis Layanan')
                ->color('warning'),

            Stat::make(
                'Pendapatan',
                'Rp '.number_format(
                    Transaksi::sum('total_bayar'),
                    0,
                    ',',
                    '.'
                )
            )
            ->description('Total Pendapatan')
            ->color('danger'),

        ];
    }
}