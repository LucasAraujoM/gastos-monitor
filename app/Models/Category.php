<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Str;

#[Fillable(['name', 'icon', 'color'])]
class Category extends Model
{
    // Relación: Una categoría tiene muchos expenses
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    // Opcional: Generar el slug automáticamente al crearla
    protected static function booted()
    {
        static::creating(fn($category) => $category->slug = Str::slug($category->name));
    }
}
