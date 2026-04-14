<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Expense;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    public function getSubheading(): ?string
    {
        $total = Expense::where('category_id', $this->record->id)->sum('amount');
        return "Llevas $" . number_format($total, 2) . " gastado en esta categoría.";
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->modalDescription(function () {
                    $count = Expense::where('category_id', $this->record->id)->count();
                    if ($count >= 1) {
                        return '¿Está seguro/a de eliminar esta categoría?
                        ' . $count . ' gastos quedarán sin categoría.';
                    }
                }),
        ];
    }
}
