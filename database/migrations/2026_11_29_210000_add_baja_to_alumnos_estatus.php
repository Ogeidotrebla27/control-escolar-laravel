<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            // Cambiar enum para agregar 'Baja'
            $table->enum('estatus', ['Regular', 'Irregular', 'Baja'])->default('Regular')->change();
            
            // Campos para registrar motivo y fecha de baja
            $table->string('tipo_baja')->nullable()->after('estatus'); // voluntaria, traslado, defuncion, egreso, faltas_reglamento, otra
            $table->text('motivo_baja')->nullable()->after('tipo_baja');
            $table->date('fecha_baja')->nullable()->after('motivo_baja');
            $table->foreignId('baja_autorizado_por')->nullable()->constrained('users')->nullOnDelete()->after('fecha_baja');
        });
    }

    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropForeign(['baja_autorizado_por']);
            $table->dropColumn(['tipo_baja', 'motivo_baja', 'fecha_baja', 'baja_autorizado_por']);
            $table->enum('estatus', ['Regular', 'Irregular'])->default('Regular')->change();
        });
    }
};