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
        Schema::dropIfExists('otm_trabajo_realizado');
        Schema::create('otm_trabajo_realizado', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idOtm');
            $table->text('descripcion');
            $table->timestamps();

            $table->foreign('idOtm')->references('id')->on('otm_registro');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otm_trabajo_realizado');
    }
};
