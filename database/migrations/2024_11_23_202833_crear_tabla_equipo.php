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
        Schema::create('equipo', function (Blueprint $table) {
            $table->id();
            $table->string('denominacion');
            $table->string('marca');
            $table->string('modelo');
            $table->string('serie');
            $table->string('codPatrimonial');
            $table->integer('idAmbiente')->nullable()->default(null);
            $table->unsignedBigInteger('idServicio')->nullable()->default(null);
            $table->boolean('esProyecto')->default(true);
            $table->integer('idTipoEquipo');
            $table->timestamps();

            $table->foreign('idAmbiente')->references('id')->on('ambientes');
            $table->foreign('idServicio')->references('id')->on('servicio');
            $table->foreign('idTipoEquipo')->references('id')->on('tipo_equipos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipo');
    }
};
