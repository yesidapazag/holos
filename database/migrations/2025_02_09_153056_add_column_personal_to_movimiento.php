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
            $table->unsignedBigInteger('idEmpleado')->after('idAnula')->nullable()->default(null);

            $table->foreign('idEmpleado')->references('id')->on('empleado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimiento', function (Blueprint $table) {
            $table->dropForeign(['idEmpleado']); 
            $table->dropColumn('idEmpleado');
        });
    }
};
