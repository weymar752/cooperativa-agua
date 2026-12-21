<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lecturas', function (Blueprint $table) {
            $table->increments('id_lectura');
            $table->unsignedInteger('id_medidor');
            $table->unsignedInteger('id_usuario');
            $table->date('fecha_lectura');
            $table->decimal('valor_m3', 8, 2);
            $table->string('observacion');

            $table->foreign('id_medidor')->references('id_medidor')->on('medidores');
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lecturas');
    }
};
