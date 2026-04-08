<?php

namespace App\Filament\Pages;

use App\Models\Gasto;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('nuevoGasto')
                ->label('Gasto Rápido')
                ->icon('heroicon-m-bolt')
                ->color('success')
                ->form([
                    Forms\Components\TextInput::make('amount')
                        ->label('Monto')
                        ->numeric()
                        ->prefix('$')
                        ->required(),
                    Forms\Components\Select::make('category_id')
                        ->label('Categoría')
                        ->relationship('category', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\DatePicker::make('entry_date')
                        ->label('Fecha')
                        ->default(now())
                        ->required(),
                ])
                ->action(fn(array $data) => Gasto::create($data))
                ->successNotificationTitle('¡Gasto registrado!')
        ];
    }
}