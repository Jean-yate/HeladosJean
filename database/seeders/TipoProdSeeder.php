<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoProd;

class TipoProdSeeder extends Seeder
{
    public function run()
    {
        TipoProd::insert([
            ['nom_tipoprod' => 'Paleta'],
            ['nom_tipoprod' => 'Cono'],
            ['nom_tipoprod' => 'Pote'],
            ['nom_tipoprod' => 'Tarro'],
            ['nom_tipoprod' => 'Galleta'],
        ]);
    }
}
