<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distribuidor;

class DistribuidorSeeder extends Seeder
{
    public function run()
    {
        Distribuidor::insert([
            ['nom_dis' => 'CremHelado'],
            ['nom_dis' => 'Colombina'],
        ]);
    }
}
