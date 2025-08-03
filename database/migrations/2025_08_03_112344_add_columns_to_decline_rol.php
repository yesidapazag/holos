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
        Schema::table('rol_personal', function (Blueprint $table) {
            $table->unsignedBigInteger('rechazaId')->nullable()->default(null)->after('fechaHoraRevisa');
            $table->dateTime('fechaHoraRechaza')->nullable()->default(null)->after('rechazaId');

            $table->foreign('rechazaId')->references('id')->on('empleado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rol_personal', function (Blueprint $table) {
            $table->dropForeign(['rechazaId']);
            $table->dropColumn('rechazaId');
            $table->dropColumn('fechaHoraRechaza');
        });
    }
};
