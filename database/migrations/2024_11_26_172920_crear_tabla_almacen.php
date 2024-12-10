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
        Schema::dropIfExists('alamcen');
        Schema::create('almacen', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
            $table->boolean('esActivo')->nullable()->default(null);
            $table->boolean('saldos')->default(true);
            $table->foreignId('idServicio')->nullable(true)->references('id')->on('servicio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almacen');
    }
};
