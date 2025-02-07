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
        
        Schema::table('movimiento', function (Blueprint $table) {

            $table->unsignedBigInteger('idModifica')->after('idRegistra')->nullable()->default(null);
            $table->unsignedBigInteger('idAnula')->after('idModifica')->nullable()->default(null);
            $table->dropColumn('esActivo');
            $table->softDeletes();

            $table->foreign('idModifica')->references('id')->on('empleado');
            $table->foreign('idAnula')->references('id')->on('empleado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimiento', function (Blueprint $table) {
            $table->dropForeign(['idModifica']);  // 'idModifica' es el nombre de la columna en la clave foránea
            $table->dropForeign(['idAnula']); 

            $table->dropColumn('idModifica');
            $table->dropColumn('idAnula');
            $table->dropSoftDeletes();
            $table->boolean('esActivo');
        });
    }
};
