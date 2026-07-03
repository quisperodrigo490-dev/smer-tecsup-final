<?php

namespace Database\Seeders;

use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Database\Seeder;

class EstudianteSeeder extends Seeder
{
    public function run(): void
    {
        $carreras = [
            'Diseno y Desarrollo de Software',
            'Administracion de Redes y Comunicaciones',
            'Big Data y Ciencia de Datos',
            'Marketing Digital Analitico',
            'Gestion de Seguridad y Salud en el Trabajo',
            'Mecatronica y Gestion Automotriz',
            'Electricidad Industrial',
            'Tecnologia Mecanica Electrica',
            'Produccion y Gestion Industrial',
            'Diseno Industrial',
        ];

        $nombres = [
            'Ana Torres', 'Luis Garcia', 'Carmen Ruiz', 'Pedro Sanchez', 'Sofia Ramirez',
            'Diego Fernandez', 'Valeria Ortiz', 'Andres Castro', 'Gabriela Vargas', 'Fernando Silva',
            'Isabella Rios', 'Mateo Delgado', 'Camila Herrera', 'Santiago Morales', 'Luciana Vega',
            'Sebastian Medina', 'Daniela Campos', 'Emilio Guerrero', 'Renata Flores', 'Adrian Rivas',
        ];

        foreach ($nombres as $index => $nombre) {
            $email = strtolower(str_replace(' ', '.', $nombre)).'@tecsup.edu.pe';
            $user = User::where('email', $email)->firstOrFail();
            $codigo = 'EST' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);

            Estudiante::updateOrCreate(
                ['codigo' => $codigo],
                [
                    'user_id' => $user->id,
                    'carrera' => $carreras[$index % count($carreras)],
                    'ciclo' => (string) (($index % 6) + 1),
                    'grupo' => ['A', 'B', 'C', 'D'][$index % 4],
                    'edad' => 17 + ($index % 8),
                    'estado' => true,
                ]
            );
        }
    }
}
