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
        Schema::table('otm_registro', function (Blueprint $table) {
            $table->unsignedBigInteger('idMovimiento')->nullable()->default(null)->after('idTicket');

            $table->foreign('idMovimiento')->references('id')->on('movimiento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('otm_registro', function (Blueprint $table) {
            $table->dropForeign(['idMovimiento']);
            $table->dropColumn('idMovimiento');
        });
    }
};
