<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ejemplo: "Comida"
            $table->string('slug')->unique();
            $table->string('icon')->nullable(); // Para mostrar en Filament (ej: 'heroicon-o-shopping-cart')
            $table->string('color')->nullable(); // Para los badges y gráficos (ej: '#f59e0b')
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
