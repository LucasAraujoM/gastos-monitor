<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required(),
                \Filament\Forms\Components\ToggleButtons::make('icon')
                    ->label('Elige un Icono')
                    ->options([
                        'heroicon-o-shopping-bag' => 'Compras',
                        'heroicon-o-home' => 'Hogar',
                        'heroicon-o-banknotes' => 'Bancos',
                        'heroicon-o-heart' => 'Salud',
                        'heroicon-o-truck' => 'Transporte',
                        'heroicon-o-sparkles' => 'Entretenimiento',
                        'heroicon-o-academic-cap' => 'Educación',
                        'heroicon-o-tv' => 'Suscripciones',
                        'heroicon-o-wrench-screwdriver' => 'Repuestos',
                        'heroicon-o-bolt' => 'Energía',
                        'heroicon-o-wifi' => 'Internet',
                        'heroicon-o-scissors' => 'Cuidado',
                    ])
                    ->icons([
                        'heroicon-o-shopping-bag' => 'heroicon-o-shopping-bag',
                        'heroicon-o-home' => 'heroicon-o-home',
                        'heroicon-o-banknotes' => 'heroicon-o-banknotes',
                        'heroicon-o-heart' => 'heroicon-o-heart',
                        'heroicon-o-truck' => 'heroicon-o-truck',
                        'heroicon-o-sparkles' => 'heroicon-o-sparkles',
                        'heroicon-o-academic-cap' => 'heroicon-o-academic-cap',
                        'heroicon-o-tv' => 'heroicon-o-tv',
                        'heroicon-o-wrench-screwdriver' => 'heroicon-o-wrench-screwdriver',
                        'heroicon-o-bolt' => 'heroicon-o-bolt',
                        'heroicon-o-wifi' => 'heroicon-o-wifi',
                        'heroicon-o-scissors' => 'heroicon-o-scissors',
                    ])
                    ->colors([
                        'heroicon-o-shopping-bag' => 'info',
                        'heroicon-o-home' => 'success',
                        'heroicon-o-banknotes' => 'success',
                        'heroicon-o-heart' => 'danger',
                        'heroicon-o-truck' => 'warning',
                        'heroicon-o-sparkles' => 'primary',
                        'heroicon-o-academic-cap' => 'info',
                        'heroicon-o-tv' => 'primary',
                        'heroicon-o-wrench-screwdriver' => 'gray',
                        'heroicon-o-bolt' => 'warning',
                        'heroicon-o-wifi' => 'info',
                        'heroicon-o-scissors' => 'danger',
                    ])
                    ->gridDirection('row')
                    ->columns(['default' => 2, 'sm' => 3])
                    ->required(),
                \Filament\Forms\Components\Hidden::make('color')
                    ->default('primary')
                    ->dehydrateStateUsing(function ($state, Get $get) {
                        $icon = $get('icon');
                        $colors = [
                            'heroicon-o-shopping-bag' => 'info',
                            'heroicon-o-home' => 'success',
                            'heroicon-o-banknotes' => 'success',
                            'heroicon-o-heart' => 'danger',
                            'heroicon-o-truck' => 'warning',
                            'heroicon-o-sparkles' => 'primary',
                            'heroicon-o-academic-cap' => 'info',
                            'heroicon-o-tv' => 'primary',
                            'heroicon-o-wrench-screwdriver' => 'gray',
                            'heroicon-o-bolt' => 'warning',
                            'heroicon-o-wifi' => 'info',
                            'heroicon-o-scissors' => 'danger',
                        ];
                        return $colors[$icon] ?? 'primary';
                    }),
            ]);
    }
}
