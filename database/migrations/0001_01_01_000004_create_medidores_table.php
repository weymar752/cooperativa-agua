<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medidores', function (Blueprint $table) {
            $table->increments('id_medidor');
            $table->unsignedInteger('id_usuario');
            $table->string('codigo');
            $table->string('domicilio');
            $table->decimal('limite_m3', 8, 2)->nullable();
            $table->string('estado');

            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medidores');
    }
};
