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
            $table->text('observacion_rechaza')->nullable()->default(null)->after('fechaHoraRechaza');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rol_personal', function (Blueprint $table) {
            $table->dropColumn('observacion_rechaza');
        });
    }
};
