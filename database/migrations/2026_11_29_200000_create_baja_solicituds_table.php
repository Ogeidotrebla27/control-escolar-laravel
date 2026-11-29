<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('baja_solicituds', function (Blueprint $table) {
            $table->id();
            
            // Alumno relacionado
            $table->foreignId('alumno_id')->constrained('alumnos')->onDelete('cascade');
            
            // Solicitante (polimórfico: User o Tutor)
            $table->unsignedBigInteger('solicitante_id');
            $table->string('solicitante_type'); // App\Models\User, App\Models\Tutor
            
            // Datos de la baja
            $table->enum('tipo_baja', ['voluntaria', 'traslado', 'definitiva', 'otra'])->default('voluntaria');
            $table->text('motivo');
            $table->date('fecha_solicitada')->default(now());
            $table->date('fecha_efectiva');
            
            // Estado del workflow
            $table->enum('estado', [
                'pendiente', 
                'en_revision', 
                'aprobada', 
                'rechazada', 
                'ejecutada', 
                'cancelada'
            ])->default('pendiente');
            
            // Autorización
            $table->foreignId('autorizado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_autorizacion')->nullable();
            $table->text('observaciones_autorizador')->nullable();
            
            // Folio único por año-mes
            $table->string('folio')->unique();
            
            // Archivo adjunto
            $table->string('archivo_adjunto')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index(['alumno_id', 'estado']);
            $table->index(['solicitante_id', 'solicitante_type']);
            $table->index(['estado', 'created_at']);
            $table->index('folio');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('baja_solicituds');
    }
};