<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    public function run()
    {
        Rol::insert([
            ['nom_rol' => 'admin'],
            ['nom_rol' => 'empleado'],
            ['nom_rol' => 'cliente'],
        ]);
    }
}
