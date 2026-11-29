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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('alumnos')->cascadeOnDelete();
            $table->foreignId('school_cycle_id')->constrained('school_cycles')->cascadeOnDelete();
            $table->foreignId('formative_field_id')->constrained('formative_fields')->cascadeOnDelete();
            $table->unsignedTinyInteger('period')->comment('Periodo de evaluación: 1, 2 o 3');
            $table->decimal('score', 3, 1)->comment('Calificación 5.0 a 10.0 con un decimal');
            $table->text('observations')->nullable()->comment('Observaciones pedagógicas del periodo');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->comment('Quién capturó/modificó');
            $table->softDeletes();
            $table->timestamps();
            
            // Índice único compuesto para evitar duplicados
            $table->unique(['student_id', 'school_cycle_id', 'formative_field_id', 'period'], 'grades_unique_composite');
            
            // Índices para consultas frecuentes
            $table->index(['school_cycle_id', 'period']);
            $table->index(['student_id', 'school_cycle_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
