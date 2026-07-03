<?php

namespace Database\Seeders;

use App\Models\ParametroRiesgo;
use Illuminate\Database\Seeder;

class ParametroRiesgoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['acad_2', 'emoc_2', 'soc_2', 'econ_2', 'fam_2', 'salud_2'] as $indicador) {
            ParametroRiesgo::updateOrCreate(
                ['indicador' => $indicador],
                [
                    'peso' => 1.00,
                    'umbral_bajo' => 7,
                    'umbral_medio' => 8,
                    'umbral_alto' => 14,
                ]
            );
        }
    }
}
