<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('producto', function (Blueprint $table) {
            $table->foreign(['id_disFK'], 'fk_producto_distribuidor')->references(['id_disPK'])->on('distribuidor')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['id_tipoprodFK'], 'fk_producto_tipoprod')->references(['id_tipoprodPK'])->on('tipo_prod')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('producto', function (Blueprint $table) {
            $table->dropForeign('fk_producto_distribuidor');
            $table->dropForeign('fk_producto_tipoprod');
        });
    }
};
