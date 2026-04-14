<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Expense;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                IconColumn::make('icon')
                    ->icon(function ($record) {
                        return $record->icon;
                    })
                    ->color(function ($record) {
                        return $record->color;
                    })
                    ->label('Icono'),
                TextColumn::make('Expenses')
                    ->prefix('$')
                    ->state(function ($record) {
                        return Expense::where('category_id', $record->id)->sum('amount');
                    })
                    ->color('danger')
                    ->label('Total Gastos')
            ])
            ->filters([
                //
            ]);
    }
}
