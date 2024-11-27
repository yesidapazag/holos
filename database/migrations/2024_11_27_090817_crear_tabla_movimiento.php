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
        Schema::create('movimiento', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('numero');
            $table->date('fecha');
            $table->string('nroRegistro');
            $table->string('proveedorRuc');
            $table->string('proveedorDesc');
            $table->unsignedBigInteger('idTipoMovimiento');
            $table->enum('tipoMov', ['E','S']);
            $table->unsignedBigInteger('idAlmacenOrigen')->nullable();
            $table->unsignedBigInteger('idAlmacenDestino')->nullable();
            $table->boolean('esActivo');
            $table->text('observaciones');
            $table->decimal('total',10,2);
            $table->unsignedBigInteger('idOtm');
            $table->unsignedBigInteger('idRegistra');
            $table->timestamps();

            $table->foreign('idTipoMovimiento')->references('id')->on('tipo_movimiento');
            $table->foreign('idAlmacenOrigen')->references('id')->on('almacen');
            $table->foreign('idAlmacenDestino')->references('id')->on('almacen');
            $table->foreign('idOtm')->references('id')->on('otm_registro');
            $table->foreign('idRegistra')->references('id')->on('empleado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimiento');
    }
};
