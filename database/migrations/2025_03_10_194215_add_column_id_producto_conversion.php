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
        Schema::table('conversion', function (Blueprint $table) {
            $table->unsignedBigInteger('idProducto')->after('id');

            $table->unique(['idProducto', 'idUnidadOrigen', 'idUnidadDestino']);

            $table->foreign('idProducto')->references('id')->on('producto');
            $table->foreign('idUnidadOrigen')->references('id')->on('unidad_medida');
            $table->foreign('idUnidadDestino')->references('id')->on('unidad_medida');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversion', function (Blueprint $table) {
            $table->dropForeign(['idProducto']);
            $table->dropForeign(['idUnidadOrigen']);
            $table->dropForeign(['idUnidadDestino']);

            $table->dropUnique(['idProducto', 'idUnidadOrigen', 'idUnidadDestino']);
            $table->dropColumn('idProducto');
        });
    }
};
