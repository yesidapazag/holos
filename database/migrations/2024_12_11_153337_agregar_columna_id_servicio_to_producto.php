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
        Schema::table('producto', function (Blueprint $table) {
            $table->unsignedBigInteger('idServicio')->after('idTipoProducto')->nullable();
            $table->foreign('idServicio')->references('id')->on('servicio'); // Establecer la clave foránea
        });

        DB::statement("UPDATE producto SET idServicio = ELT(FLOOR(1 + (RAND() * 4)), 10, 28, 29, 30) WHERE 1");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('producto', function (Blueprint $table) {
            $table->dropForeign(['idServicio']); // Eliminar la clave foránea
            $table->dropColumn('idServicio'); // Eliminar la columna
        });
    }
};
