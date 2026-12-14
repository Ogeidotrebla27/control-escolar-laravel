<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\FormativeField;
use App\Models\Grade;
use App\Models\SchoolCycle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KardexSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_MX');

        // 1. Ciclo escolar activo
        $ciclo = SchoolCycle::activo()->first();

        if (!$ciclo) {
            $ciclo = SchoolCycle::create([
                'nombre' => '2025-2026',
                'fecha_inicio' => '2025-08-25',
                'fecha_fin' => '2026-07-10',
                'activo' => true,
                'observaciones' => 'Ciclo escolar por defecto generado por seeder',
            ]);
            $this->command->info("📅 Ciclo escolar creado: {$ciclo->nombre}");
        } else {
            $this->command->info("📅 Usando ciclo escolar activo: {$ciclo->nombre}");
        }

        // 2. Campos formativos raíz (NEM - Primaria)
        $campos = FormativeField::activos()->raices()->ordenados()->get();

        if ($campos->isEmpty()) {
            $this->command->error('❌ No hay campos formativos activos. Ejecuta primero FormativeFieldSeeder.');
            return;
        }

        $this->command->info("📚 Campos formativos encontrados: {$campos->count()}");

        // 3. Usuario que capturará las calificaciones
        $usuario = User::first();

        if (!$usuario) {
            $usuario = User::factory()->create([
                'name' => 'Admin Sistema',
                'email' => 'admin@escuela.com',
            ]);
            $this->command->info("👤 Usuario creado: {$usuario->name} (ID: {$usuario->id})");
        } else {
            $this->command->info("👤 Usando usuario: {$usuario->name} (ID: {$usuario->id})");
        }
        // 4. Alumnos activos (no de baja)
        $alumnos = Alumno::noBajas()->orderBy('grado')->orderBy('grupo')->orderBy('apellidos')->get();

        if ($alumnos->isEmpty()) {
            $this->command->warn('⚠️  No hay alumnos activos. Creando alumnos de muestra...');
            $alumnos = $this->crearAlumnosMuestra($faker, $usuario->id);
        }

        $this->command->info("👨‍🎓 Alumnos a calificar: {$alumnos->count()}");

        // 5. Generar calificaciones
        $periodos = [1, 2, 3];
        $creadas = 0;
        $duplicadas = 0;

        DB::transaction(function () use ($alumnos, $campos, $periodos, $ciclo, $usuario, $faker, &$creadas, &$duplicadas) {
            foreach ($alumnos as $alumno) {
                foreach ($campos as $campo) {
                    foreach ($periodos as $periodo) {
                        $existe = Grade::where('student_id', $alumno->id)
                            ->where('school_cycle_id', $ciclo->id)
                            ->where('formative_field_id', $campo->id)
                            ->where('period', $periodo)
                            ->exists();

                        if ($existe) {
                            $duplicadas++;
                            continue;
                        }

                        $score = round(mt_rand(60, 100) / 10, 1);

                        Grade::create([
                            'student_id' => $alumno->id,
                            'school_cycle_id' => $ciclo->id,
                            'formative_field_id' => $campo->id,
                            'period' => $periodo,
                            'score' => $score,
                            'observations' => $faker->optional(0.3)->sentence(),
                            'user_id' => $usuario->id,
                        ]);

                        $creadas++;
                    }
                }
            }
        });

        $this->command->info("✅ Calificaciones creadas: {$creadas}");
        if ($duplicadas > 0) {
            $this->command->warn("⚠️  Calificaciones ya existentes (omitidas): {$duplicadas}");
        }
        $this->command->info('🎉 Seeder de Kardex completado.');
    }
    private function crearAlumnosMuestra($faker, int $userId)
    {
        $grados = ['1', '2', '3', '4', '5', '6'];
        $grupos = ['A', 'B', 'C'];
        $estatuses = ['Regular', 'Regular', 'Regular', 'Irregular'];

        $alumnos = collect();

        $matricula = 1;
        foreach ($grados as $grado) {
            foreach ($grupos as $grupo) {
                for ($i = 0; $i < 3; $i++) {
                    $estatus = $faker->randomElement($estatuses);

                    $alumno = Alumno::create([
                        'nombre' => $faker->firstName,
                        'apellidos' => $faker->lastName . ' ' . $faker->lastName,
                        'curp' => strtoupper($faker->bothify('????######??????##')),
                        'matricula' => str_pad($matricula++, 6, '0', STR_PAD_LEFT),
                        'fecha_nacimiento' => $faker->date('Y-m-d', '2015-01-01'),
                        'lugar_nacimiento' => $faker->city,
                        'sexo' => $faker->randomElement(['H', 'M']),
                        'nacionalidad' => 'Mexicana',
                        'grado' => $grado,
                        'grupo' => $grupo,
                        'turno' => 'Matutino',
                        'fecha_inscripcion' => '2025-08-25',
                        'tipo_inscripcion' => 'Nuevo ingreso',
                        'estatus' => $estatus,
                        'estatus_documentos' => 'Completo',
                        'user_id' => $userId,
                    ]);

                    $alumnos->push($alumno);
                }
            }
        }

        $this->command->info("👨‍🎓 Alumnos de muestra creados: {$alumnos->count()}");

        return $alumnos;
    }
}