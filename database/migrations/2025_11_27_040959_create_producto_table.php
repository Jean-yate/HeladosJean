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
        Schema::create('producto', function (Blueprint $table) {
            $table->integer('id_prodPK', true);
            $table->string('nom_prod', 50);
            $table->integer('pre_prod');
            $table->integer('id_disFK')->index('fk_producto_distribuidor');
            $table->integer('id_tipoprodFK')->index('fk_producto_tipoprod');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto');
    }
};
