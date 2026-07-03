<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('nombre', 'admin')->firstOrFail();
        $tutorRole = Role::where('nombre', 'tutor')->firstOrFail();
        $estudianteRole = Role::where('nombre', 'estudiante')->firstOrFail();

        User::updateOrCreate(['email' => 'admin@smer.com'], [
            'name' => 'Administrador SMER',
            'password' => Hash::make('admin123'),
            'rol_id' => $adminRole->id,
            'estado' => true,
        ]);

        $tutores = [
            ['name' => 'Carlos Mendoza', 'email' => 'carlos.mendoza@tecsup.edu.pe'],
            ['name' => 'Maria Lopez', 'email' => 'maria.lopez@tecsup.edu.pe'],
            ['name' => 'Juan Perez', 'email' => 'juan.perez@tecsup.edu.pe'],
        ];

        foreach ($tutores as $tutor) {
            User::updateOrCreate(['email' => $tutor['email']], [
                'name' => $tutor['name'],
                'password' => Hash::make('tutor123'),
                'rol_id' => $tutorRole->id,
                'estado' => true,
            ]);
        }

        $estudiantes = [
            'Ana Torres', 'Luis Garcia', 'Carmen Ruiz', 'Pedro Sanchez', 'Sofia Ramirez',
            'Diego Fernandez', 'Valeria Ortiz', 'Andres Castro', 'Gabriela Vargas', 'Fernando Silva',
            'Isabella Rios', 'Mateo Delgado', 'Camila Herrera', 'Santiago Morales', 'Luciana Vega',
            'Sebastian Medina', 'Daniela Campos', 'Emilio Guerrero', 'Renata Flores', 'Adrian Rivas',
        ];

        foreach ($estudiantes as $nombre) {
            $email = strtolower(str_replace(' ', '.', $nombre)).'@tecsup.edu.pe';

            User::updateOrCreate(['email' => $email], [
                'name' => $nombre,
                'password' => Hash::make('estudiante123'),
                'rol_id' => $estudianteRole->id,
                'estado' => true,
            ]);
        }

        User::updateOrCreate(
            ['email' => 'yeferson.quispe@tecsup.edu.pe'],
            [
                'name' => 'Yeferson Quispe',
                'password' => Hash::make('admin123'),
                'rol_id' => $adminRole->id,
                'estado' => true,
            ]
        );
    }
}
