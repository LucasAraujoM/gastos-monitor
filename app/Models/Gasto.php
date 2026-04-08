<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['description', 'amount', 'entry_date', 'category_id', 'notes'])]
class Gasto extends Model
{

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'datetime',
    ];
}
