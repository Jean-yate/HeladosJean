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
        Schema::create('usuario', function (Blueprint $table) {
            $table->integer('id_usPK', true);
            $table->string('nom_us', 50);
            $table->string('ape_us', 50);
            $table->string('corr_us', 50)->unique('corr_us');
            $table->string('contrasena_us', 100);
            $table->bigInteger('tel_us')->nullable();
            $table->integer('id_rolFK')->index('fk_usuario_rol');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
