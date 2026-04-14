<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('description')
                    ->label('Descripción')
                    ->placeholder('Café cortado y dos medialunas.')
                    ->required(),
                TextInput::make('amount')
                    ->label('Monto')
                    ->prefix('$')
                    ->placeholder('5000')
                    ->required()
                    ->numeric(),
                DatePicker::make('entry_date')
                    ->label('Fecha')
                    ->default(today())
                    ->required(),
                Select::make('category_id')
                    ->label('Categoría')
                    ->relationship('category', 'name')
                    ->placeholder('Sin categoría'),
                Textarea::make('notes')
                    ->placeholder('Merienda en la cafetería de la facultad.')
                    ->label('Notas')
                    ->columnSpanFull(),
            ]);
    }
}
