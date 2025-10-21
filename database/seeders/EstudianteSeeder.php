<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Estudiante; // ← Importante: incluir el modelo

class EstudianteSeeder extends Seeder
{
    public function run()
    {
        Estudiante::create([
            'nombre' => 'Juan Pérez',
            'email' => 'juan@example.com'
        ]);

        Estudiante::create([
            'nombre' => 'María López',
            'email' => 'maria@example.com'
        ]);
    }
}