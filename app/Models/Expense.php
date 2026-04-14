<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['description', 'amount', 'entry_date', 'category_id', 'notes'])]
class Expense extends Model
{
    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'datetime',
    ];
    // Relación: El expense pertenece a una categoría
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relación: El expense pertenece a un usuario (Admin)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
