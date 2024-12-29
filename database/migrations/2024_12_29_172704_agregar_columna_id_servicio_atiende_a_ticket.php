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
        Schema::table('otm_ticket', function (Blueprint $table) {
            $table->unsignedBigInteger('idServicioAtiende')->nullable()->default(null)->after('idPersonalAtiende');

            $table->foreign('idServicioAtiende')->references('id')->on('servicio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('otm_ticket', function (Blueprint $table) {
            $table->dropColumn('idServicioAtiende');
        });
    }
};
