<?php

namespace App\Filament\Widgets;

use App\Models\Gasto;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Gastos de Hoy', '$' . number_format(Gasto::whereDate('entry_date', today())->sum('amount'), 2))
                ->description('Lo que llevas gastado hoy')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('danger'),

            Stat::make('Gastos del Mes', '$' . number_format(Gasto::whereMonth('entry_date', now()->month)->sum('amount'), 2))
                ->chart([7, 2, 10, 3, 15, 4, 17]) // Gráfico decorativo de tendencia
                ->color('warning'),
        ];
    }
}
