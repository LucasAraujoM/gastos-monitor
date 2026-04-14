<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Categoria::create([
            'name' => 'Sin Categoria',
            'slug' => 'sin_categoria',
            'icon' => 'heroicon-o-tag'
        ]);
    }
}
