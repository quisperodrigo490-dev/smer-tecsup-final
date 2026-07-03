<?php

namespace Database\Seeders;

use App\Models\Asignacion;
use App\Models\Estudiante;
use App\Models\Tutor;
use Illuminate\Database\Seeder;

class AsignacionSeeder extends Seeder
{
    public function run(): void
    {

        $tutores = Tutor::query()->orderBy('codigo')->get();
        $estudiantes = Estudiante::query()->orderBy('codigo')->get()->values();
        $estudianteIndex = 0;

        foreach ($tutores as $index => $tutor) {
            $limite = ($index === 1) ? 6 : 7;

            for ($j = 0; $j < $limite; $j++) {
                $estudiante = $estudiantes->get($estudianteIndex);

                if (! $estudiante) {
                    break 2;
                }

                Asignacion::updateOrCreate(
                    [
                        'tutor_id' => $tutor->id,
                        'estudiante_id' => $estudiante->id,
                    ],
                    [
                        'fecha_inicio' => now()->subDays(30 + $estudianteIndex)->format('Y-m-d'),
                    ]
                );

                $estudianteIndex++;
            }
        }
    }
}
