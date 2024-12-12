<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        DB::statement('ALTER TABLE otm_producto MODIFY idUndMed INT');

        Schema::table('otm_producto', function (Blueprint $table) {
            $table->foreign('idOtm')->references('id')->on('otm_registro');
            $table->foreign('idProducto')->references('id')->on('producto');
            $table->foreign('idTipoProducto')->references('id')->on('tipo_producto');
            $table->foreign('idUndMed')->references('id')->on('unidad_medida');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE otm_producto MODIFY idUndMed BIGINT UNSIGNED');

        Schema::table('otm_producto', function (Blueprint $table) {
            $table->dropForeign(['idOtm']); // Eliminar la clave foránea
            $table->dropForeign(['idProducto']); // Eliminar la clave foránea
            $table->dropForeign(['idTipoProducto']); // Eliminar la clave foránea
            $table->dropForeign(['idUndMed']); // Eliminar la clave foránea
        });
    }
};
