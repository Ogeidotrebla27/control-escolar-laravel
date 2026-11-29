<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personals', function (Blueprint $table) {
            $table->id();
            
            // Usuario del sistema (para login)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            
            // Datos personales
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('curp', 18)->unique();
            $table->string('rfc', 13)->unique();
            
            // Datos laborales
            $table->string('funcion'); // Director, Docente, Docente de especialidad, Administrativo, Servicios generales
            $table->string('clave_presupuestal')->nullable();
            $table->enum('sostenimiento', ['Federal', 'Estatal', 'Municipal', 'Particular'])->default('Federal');
            $table->date('fecha_ingreso_servicio')->nullable();
            $table->date('fecha_ingreso_zona')->nullable();
            $table->date('fecha_ingreso_escuela')->nullable();
            
            // Campos adicionales sugeridos
            $table->enum('estatus', ['Activo', 'Baja', 'Licencia', 'Comisión', 'Jubilado'])->default('Activo');
            $table->enum('tipo_plaza', ['Base', 'Interino', 'Contrato', 'Honorarios', 'Supernumerario'])->default('Base');
            $table->enum('turno', ['Matutino', 'Vespertino', 'Ambos'])->default('Matutino');
            
            $table->text('observaciones')->nullable();
            
            // Auditoría
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index(['estatus', 'funcion']);
            $table->index('curp');
            $table->index('rfc');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personals');
    }
};
