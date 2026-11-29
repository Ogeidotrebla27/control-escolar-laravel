<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('school_cycles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 20)->unique()->comment('Ej: 2024-2025');
            $table->date('fecha_inicio')->comment('Inicio del ciclo escolar');
            $table->date('fecha_fin')->comment('Fin del ciclo escolar');
            $table->boolean('activo')->default(false)->comment('Solo uno puede estar activo a la vez');
            $table->text('observaciones')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            $table->index('activo');
            $table->index(['fecha_inicio', 'fecha_fin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_cycles');
    }
};
