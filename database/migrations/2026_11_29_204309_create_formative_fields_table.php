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
        Schema::create('formative_fields', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 20)->unique()->comment('Clave única: LENG, CIEN, ETNA, HUCO');
            $table->string('nombre', 100)->comment('Nombre completo del campo formativo');
            $table->text('descripcion')->nullable()->comment('Descripción pedagógica del campo');
            $table->unsignedTinyInteger('orden')->default(0)->comment('Orden de visualización');
            $table->boolean('activo')->default(true);
            // Para escalabilidad a Secundaria: sub-disciplinas/materias
            $table->foreignId('parent_id')->nullable()->constrained('formative_fields')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
            
            $table->index(['activo', 'orden']);
            $table->index('parent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formative_fields');
    }
};
