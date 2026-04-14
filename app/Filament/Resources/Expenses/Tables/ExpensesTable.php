<?php

namespace App\Filament\Resources\Expenses\Tables;

use Filament\Forms\Components\DatePicker;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Str;

class ExpensesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('entry_date', 'desc')
            ->defaultPaginationPageOption('all')
            ->columns([
                TextColumn::make('entry_date')
                    ->label('Fecha')
                    ->date('d/m/y')
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Concepto')
                    ->searchable()
                    ->weight(FontWeight::Bold)
                    ->description(fn($record) => Str::limit($record->notes, 10, '...'), position: 'below')
                    ->limit(40),
                TextColumn::make('amount')
                    ->label('Monto')
                    ->numeric(
                        decimalPlaces: 2,
                        decimalSeparator: ',',
                        thousandsSeparator: '.',
                    )
                    ->prefix('$ ')
                    ->alignment(Alignment::End)
                    ->sortable()
                    ->color('danger')
                    ->weight(FontWeight::Bold),

                IconColumn::make('category.icon')
                    ->label('Cat.')
                    ->default('heroicon-m-question-mark-circle')
                    ->icon(fn(?string $state): ?string => $state)
                    ->color(fn($record) => $record->category?->color ?? 'gray')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Filtrar por Categoría')
                    ->relationship('category', 'name')
                    ->multiple()
                    ->preload(),

                Filter::make('entry_date')
                    ->form([
                        DatePicker::make('created_from')->label('Desde'),
                        DatePicker::make('created_until')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('entry_date', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('entry_date', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_from'] ?? null) {
                            $indicators['created_from'] = 'Desde: ' . Carbon::parse($data['created_from'])->format('d/m/Y');
                        }
                        if ($data['created_until'] ?? null) {
                            $indicators['created_until'] = 'Hasta: ' . Carbon::parse($data['created_until'])->format('d/m/Y');
                        }
                        return $indicators;
                    })
            ]);
    }
}
