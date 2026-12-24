<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('escaneos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->nullable()->constrained('alumnos')->onDelete('cascade');
            $table->foreignId('personal_id')->nullable()->constrained('personals')->onDelete('cascade');
            $table->enum('tipo_evento', ['entrada', 'salida', 'biblioteca', 'control'])->default('entrada');
            $table->string('token_valido')->nullable();
            $table->string('ip_origen')->nullable();
            $table->string('dispositivo')->nullable();
            $table->timestamps();

            $table->index('alumno_id');
            $table->index('personal_id');
            $table->index('created_at');
            $table->index('tipo_evento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escaneos');
    }
};
