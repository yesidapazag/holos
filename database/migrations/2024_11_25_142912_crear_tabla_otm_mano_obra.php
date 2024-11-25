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
        Schema::create('otm_mano_obra', function (Blueprint $table) {
            $table->id();
           
            // Otros campos
            $table->unsignedInteger('idOtm'); // INTEGER UNSIGNED
            $table->unsignedBigInteger('idPersonal'); // BIGINT UNSIGNED
            $table->dateTime('feInicio')->nullable()->default(null); // CAMPO DATE
            $table->dateTime('feFinal')->nullable()->default(null); // CAMPO DATE
            $table->time('horas'); // CAMPO DECIMAL
            $table->decimal('costoHora', 10, 2); // CAMPO DECIMAL
            $table->decimal('total', 10, 2); // CAMPO DECIMAL
            $table->timestamps();

            $table->foreign('idOtm')->references('id')->on('otm_registro');
            $table->foreign('idPersonal')->references('id')->on('empleado');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otm_mano_obra');
    }
};
