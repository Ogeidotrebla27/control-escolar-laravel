<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fotos', function (Blueprint $table) {
            $table->id();
            $table->morphs('fotografiable'); // fotografiable_type, fotografiable_id
            $table->string('ruta'); // ruta relativa en storage/app/public/fotos/
            $table->string('nombre_original')->nullable();
            $table->integer('tamaño_kb')->nullable(); // peso en KB
            $table->integer('ancho')->nullable();
            $table->integer('alto')->nullable();
            $table->timestamps();

            $table->unique(['fotografiable_type', 'fotografiable_id'], 'unique_foto_por_entidad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fotos');
    }
};