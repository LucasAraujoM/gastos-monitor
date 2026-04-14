<?php

namespace App\Filament\Widgets;

use App\Models\Expense;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $inicio12Meses = now()->subMonthsNoOverflow(11)->startOfMonth();
        $expenses = Expense::where('entry_date', '>=', $inicio12Meses)->get();
        
        $expenses->transform(function ($expense) {
            $expense->carbon_date = \Carbon\Carbon::parse($expense->entry_date);
            return $expense;
        });

        // --- CALCULOS PARA GASTOS DE HOY (7 dias) ---
        $inicio7Dias = today()->subDays(6);
        $expenses7Dias = $expenses->filter(fn($g) => $g->carbon_date->startOfDay()->gte($inicio7Dias));
        
        $expensesHoyTotal = $expenses7Dias->filter(fn($g) => $g->carbon_date->isSameDay(today()))->sum('amount');
        $expenses7DiasChart = collect(range(6, 0))->map(function ($daysAgo) use ($expenses7Dias) {
            $date = today()->subDays($daysAgo);
            return (float) $expenses7Dias->filter(fn($g) => $g->carbon_date->isSameDay($date))->sum('amount');
        })->toArray();

        // --- CALCULOS PARA GASTOS DEL MES ---
        $mesActual = now();
        $mesAnterior = now()->subMonthNoOverflow();
        $expensesMesActualRecords = $expenses->filter(fn($g) => $g->carbon_date->isSameMonth($mesActual));
        $expensesMesAnteriorRecords = $expenses->filter(fn($g) => $g->carbon_date->isSameMonth($mesAnterior));

        $expensesMesActualTotal = $expensesMesActualRecords->sum('amount');
        $expensesMesAnteriorTotal = $expensesMesAnteriorRecords->sum('amount');

        $expensesMesActualChart = collect(range(1, $mesActual->daysInMonth))->map(function ($day) use ($expensesMesActualRecords) {
            return (float) $expensesMesActualRecords->filter(fn($g) => $g->carbon_date->day === $day)->sum('amount');
        })->toArray();

        // --- CALCULOS PARA COMPARACION MENSUAL (Ultimos 12 Meses Trend) ---
        $expenses12MesesChart = collect(range(11, 0))->map(function ($monthsAgo) use ($expenses) {
            $date = now()->subMonthsNoOverflow($monthsAgo);
            return (float) $expenses->filter(fn($g) => $g->carbon_date->isSameMonth($date))->sum('amount');
        })->toArray();

        $diferencia = $expensesMesActualTotal - $expensesMesAnteriorTotal;
        $diferenciaFormat = '$' . number_format(abs($diferencia), 2);

        $descripcion = $diferencia > 0 ? "{$diferenciaFormat} más que el mes pasado" : "{$diferenciaFormat} menos que el mes pasado";
        $icono = $diferencia > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down';
        $color = $diferencia > 0 ? 'danger' : 'success';

        if ($diferencia == 0) {
            $descripcion = "Igual que el mes pasado";
            $icono = 'heroicon-m-minus';
            $color = 'gray';
        }

        return [
            Stat::make('Expenses de Hoy', '$' . number_format($expensesHoyTotal, 2))
                ->description('Lo que llevas gastado hoy')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart($expenses7DiasChart)
                ->color('danger'),

            Stat::make('Expenses del Mes', '$' . number_format($expensesMesActualTotal, 2))
                ->chart($expensesMesActualChart)
                ->color('warning'),

            Stat::make('Comparación mensual', ($diferencia > 0 ? '+' : '-') . $diferenciaFormat)
                ->description($descripcion)
                ->descriptionIcon($icono)
                ->chart($expenses12MesesChart)
                ->color($color),
        ];
    }
}
