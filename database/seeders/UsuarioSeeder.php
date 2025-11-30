<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run()
    {
        Usuario::insert([
            [
                'nom_us' => 'Carlos', 
                'ape_us' => 'Ramirez', 
                'corr_us' => 'carlos@gmail.com', 
                'contrasena_us' => Hash::make('admin123'), 
                'tel_us' => 3115558899, 
                'id_rolFK' => 1
            ],
            [
                'nom_us' => 'Juliana', 
                'ape_us' => 'Diaz', 
                'corr_us' => 'juliana@gmail.com', 
                'contrasena_us' => Hash::make('empleado123'), 
                'tel_us' => 3207788991, 
                'id_rolFK' => 2
            ],
            [
                'nom_us' => 'Sofia', 
                'ape_us' => 'Londoño', 
                'corr_us' => 'sofia@gmail.com', 
                'contrasena_us' => Hash::make('cliente123'), 
                'tel_us' => 3025566778, 
                'id_rolFK' => 3
            ],
            [
                'nom_us' => 'Mateo', 
                'ape_us' => 'Vargas', 
                'corr_us' => 'mateo@gmail.com', 
                'contrasena_us' => Hash::make('cliente123'), 
                'tel_us' => 3019988776, 
                'id_rolFK' => 3
            ],
            [
                'nom_us' => 'Erika', 
                'ape_us' => 'Mendoza', 
                'corr_us' => 'erika@gmail.com', 
                'contrasena_us' => Hash::make('empleado123'), 
                'tel_us' => 3123344556, 
                'id_rolFK' => 2
            ],
        ]);
    }
}
