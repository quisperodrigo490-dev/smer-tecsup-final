<?php

namespace Database\Seeders;

use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Seeder;

class TutorSeeder extends Seeder
{
    public function run(): void
    {
        $tutores = [
            ['email' => 'carlos.mendoza@tecsup.edu.pe', 'codigo' => 'TUT001', 'especialidad' => 'Psicologia Educativa'],
            ['email' => 'maria.lopez@tecsup.edu.pe', 'codigo' => 'TUT002', 'especialidad' => 'Consejeria Estudiantil'],
            ['email' => 'juan.perez@tecsup.edu.pe', 'codigo' => 'TUT003', 'especialidad' => 'Bienestar Estudiantil'],
        ];

        foreach ($tutores as $tutor) {
            $user = User::where('email', $tutor['email'])->firstOrFail();

            Tutor::updateOrCreate(
                ['codigo' => $tutor['codigo']],
                [
                    'user_id' => $user->id,
                    'especialidad' => $tutor['especialidad'],
                ]
            );
        }
    }
}
