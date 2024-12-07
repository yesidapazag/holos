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
        Schema::create('movimiento_detalle', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idMovimiento');
            $table->unsignedBigInteger('idProducto');
            $table->unsignedBigInteger('idUnidadMedida');
            $table->unsignedBigInteger('idTipoProducto');
            $table->string('marca');
            $table->integer('cantidad');
            $table->decimal('precio',10,2);
            $table->decimal('total',10,2);
            $table->integer('item');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimiento_detalle');
    }
};
