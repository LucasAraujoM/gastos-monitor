<?php

namespace App\Filament\Pages;

use App\Models\Expense;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard';
    protected function getHeaderActions(): array
    {
        return [
            Action::make('nuevoGasto')
                ->model(Expense::class)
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
                        ->preload(),
                    Forms\Components\DatePicker::make('entry_date')
                        ->label('Fecha')
                        ->default(now())
                        ->required(),
                ])
                ->action(fn(array $data) => Expense::create($data))
                ->successNotificationTitle('¡Gasto registrado!')
        ];
    }
}