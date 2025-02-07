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
        Schema::table('movimiento_detalle', function (Blueprint $table) {
            // Modificar la columna 'item' para hacerlo nullable y con valor por defecto nulo
            $table->integer('item')->nullable()->default(null)->change();
            $table->unsignedBigInteger('idTipoProducto')->nullable()->default(null)->change();
            $table->integer('idUnidadMedida')->nullable()->default(null)->change();

            // Agregar las relaciones o claves foráneas
            $table->foreign('idMovimiento')->references('id')->on('movimiento');
            $table->foreign('idProducto')->references('id')->on('producto');
            $table->foreign('idUnidadMedida')->references('id')->on('unidad_medida');
            $table->foreign('idTipoProducto')->references('id')->on('tipo_producto');

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimiento_detalle', function (Blueprint $table) {
            // Eliminar las claves foráneas
            $table->dropForeign(['idMovimiento']);
            $table->dropForeign(['idProducto']);
            $table->dropForeign(['idUnidadMedida']);
            $table->dropForeign(['idTipoProducto']);

            // Revertir las columnas 'idTipoProducto' y 'idUnidadMedida' a no nullable
            $table->unsignedBigInteger('idTipoProducto')->nullable(false)->change();
            $table->integer('idUnidadMedida')->nullable(false)->change();

            // Revertir la columna 'item' a no nullable
            $table->integer('item')->nullable(false)->change();
        });
    }
};
