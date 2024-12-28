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
        Schema::create('sistema', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
            $table->unsignedBigInteger('idServicio');
            $table->timestamps();

            $table->foreign('idServicio')->references('id')->on('servicio');
        });

        Schema::table('equipo', function (Blueprint $table) {
            $table->unsignedBigInteger('idSistema')->nullable()->default(null)->after('idServicio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipo', function (Blueprint $table) {
            $table->dropColumn('idSistema');
        });

        Schema::dropIfExists('sistema');
    }
};
