<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alertas_consumo', function (Blueprint $table) {
            $table->increments('id_alerta_consumo');
            $table->unsignedInteger('id_medidor');
            $table->unsignedInteger('id_lectura')->unique();
            $table->decimal('consumo_m3', 8, 2);
            $table->decimal('brecha_m3', 8, 2);
            $table->string('estado');
            $table->dateTime('fecha_generacion');

            $table->foreign('id_medidor')->references('id_medidor')->on('medidores');
            $table->foreign('id_lectura')->references('id_lectura')->on('lecturas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alertas_consumo');
    }
};
