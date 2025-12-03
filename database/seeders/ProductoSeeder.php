<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('producto')->insert([
            ['nom_prod' => 'Paleta Aloha Limón', 'pre_prod' => 2000, 'id_disFK' => 1, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Paleta Aloha Naranja', 'pre_prod' => 2000, 'id_disFK' => 1, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Helado Artesanal Mora', 'pre_prod' => 3200, 'id_disFK' => 1, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Helado Artesanal Tres Leches', 'pre_prod' => 3200, 'id_disFK' => 1, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Paleta Tosh Fresa', 'pre_prod' => 3200, 'id_disFK' => 1, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Paleta Tosh Piña', 'pre_prod' => 3200, 'id_disFK' => 1, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Paleta JET Vainilla Chocolate', 'pre_prod' => 4500, 'id_disFK' => 1, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Paleta Tosh Pasión', 'pre_prod' => 3700, 'id_disFK' => 1, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Cono Chococono', 'pre_prod' => 3200, 'id_disFK' => 1, 'id_tipoprodFK' => 2],
            ['nom_prod' => 'Vaso GOLD Vainilla Selecta 1L', 'pre_prod' => 38900, 'id_disFK' => 1, 'id_tipoprodFK' => 3],
            ['nom_prod' => 'Vaso GOLD Chocolate Fondue 1L', 'pre_prod' => 41900, 'id_disFK' => 1, 'id_tipoprodFK' => 3],
            ['nom_prod' => 'Vaso GOLD Macadamia Placer 1L', 'pre_prod' => 41900, 'id_disFK' => 1, 'id_tipoprodFK' => 3],
            ['nom_prod' => 'Tarro Vainilla 10L', 'pre_prod' => 84900, 'id_disFK' => 1, 'id_tipoprodFK' => 3],
            ['nom_prod' => 'Tarro Capuccino 10L', 'pre_prod' => 84900, 'id_disFK' => 1, 'id_tipoprodFK' => 3],
            ['nom_prod' => 'Tarro Brownie & Cookies 10L', 'pre_prod' => 84900, 'id_disFK' => 1, 'id_tipoprodFK' => 3],
            ['nom_prod' => 'Paleta BON BON BUM', 'pre_prod' => 2200, 'id_disFK' => 2, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Paleta SNAKE', 'pre_prod' => 2200, 'id_disFK' => 2, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Paleta Fruly Fresa', 'pre_prod' => 2000, 'id_disFK' => 2, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Paleta Fruly Limon', 'pre_prod' => 2000, 'id_disFK' => 2, 'id_tipoprodFK' => 1],
            ['nom_prod' => 'Cono Chocoramo', 'pre_prod' => 2500, 'id_disFK' => 2, 'id_tipoprodFK' => 2],
            ['nom_prod' => 'Cono Nucita', 'pre_prod' => 2500, 'id_disFK' => 2, 'id_tipoprodFK' => 2],
            ['nom_prod' => 'Cono Mega Chocomani', 'pre_prod' => 2500, 'id_disFK' => 2, 'id_tipoprodFK' => 2],
            ['nom_prod' => 'Galleta MUUU Vainilla', 'pre_prod' => 2200, 'id_disFK' => 2, 'id_tipoprodFK' => 4],
            ['nom_prod' => 'Galleta NUCITA ChocoVainilla', 'pre_prod' => 2200, 'id_disFK' => 2, 'id_tipoprodFK' => 4],
            ['nom_prod' => 'Galleta Colombina Cookies & Cream', 'pre_prod' => 2200, 'id_disFK' => 2, 'id_tipoprodFK' => 4],
            ['nom_prod' => 'Galleta Colombina Frutos Rojos', 'pre_prod' => 2200, 'id_disFK' => 2, 'id_tipoprodFK' => 4],
            ['nom_prod' => 'Tarro BON BON BUM 300g', 'pre_prod' => 17900, 'id_disFK' => 2, 'id_tipoprodFK' => 3],
            ['nom_prod' => 'Tarro Chocoramo 300g', 'pre_prod' => 17900, 'id_disFK' => 2, 'id_tipoprodFK' => 3],
            ['nom_prod' => 'Tarro COFFEE DELIGHT 300g', 'pre_prod' => 17900, 'id_disFK' => 2, 'id_tipoprodFK' => 3],
        ]);
    }
}
