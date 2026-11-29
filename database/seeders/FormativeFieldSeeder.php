<?php

namespace Database\Seeders;

use App\Models\FormativeField;
use Illuminate\Database\Seeder;

class FormativeFieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Los 4 Campos Formativos de la Nueva Escuela Mexicana (NEM) - Primaria
        $campos = [
            [
                'clave' => 'LENG',
                'nombre' => 'Lenguajes',
                'descripcion' => 'Desarrollo del pensamiento y el lenguaje, lectura, escritura, expresión oral y artística, lenguas indígenas y extranjeras.',
                'orden' => 1,
                'activo' => true,
                'parent_id' => null,
            ],
            [
                'clave' => 'CIEN',
                'nombre' => 'Saberes y Pensamiento Científico',
                'descripcion' => 'Matemáticas, ciencias naturales, tecnología, pensamiento computacional, resolución de problemas y razonamiento lógico-matemático.',
                'orden' => 2,
                'activo' => true,
                'parent_id' => null,
            ],
            [
                'clave' => 'ETNA',
                'nombre' => 'Ética, Naturaleza y Sociedades',
                'descripcion' => 'Formación cívica y ética, historia, geografía, conciencia ambiental, interculturalidad, derechos humanos y participación social.',
                'orden' => 3,
                'activo' => true,
                'parent_id' => null,
            ],
            [
                'clave' => 'HUCO',
                'nombre' => 'De lo Humano y lo Comunitario',
                'descripcion' => 'Educación física, educación socioemocional, arte, cultura, vida saludable, convivencia, identidad y pertenencia comunitaria.',
                'orden' => 4,
                'activo' => true,
                'parent_id' => null,
            ],
        ];

        foreach ($campos as $campo) {
            FormativeField::updateOrCreate(
                ['clave' => $campo['clave']],
                $campo
            );
        }

        $this->command->info('✅ 4 Campos Formativos NEM creados/actualizados correctamente.');
    }
}
