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
        Schema::table('equipo', function (Blueprint $table) {
            $table->string('ubicFisica')->nullable()->default(null)->after('codPatrimonial');
            $table->unsignedBigInteger('idUps')->nullable()->default(null)->after('ubicFisica');
            $table->integer('idTipoEquipo')->nullable()->change();

            $table->foreign('idUps')->references('id')->on('ups');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipo', function (Blueprint $table) {
            $table->dropColumn('idUps');
            $table->dropColumn('ubicFisica');
            $table->integer('idTipoEquipo')->nullable(false)->change();
        });
    }
};
