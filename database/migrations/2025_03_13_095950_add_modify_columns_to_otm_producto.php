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
        Schema::table('otm_producto', function (Blueprint $table) {
            $table->decimal('total', 10, 4)->change();
            $table->decimal('precio', 10, 4)->change();
            $table->decimal('cantidad', 10, 4)->change();

            $table->decimal('cantidadReal', 10, 4)->nullable()->default(null)->after('total');
            $table->decimal('precioOriginal', 10, 4)->nullable()->default(null)->after('cantidadReal');
            $table->integer('idUnidadMedidaOriginal')->nullable()->default(null)->after('idUndMed');

            $table->foreign('idUnidadMedidaOriginal')->references('id')->on('unidad_medida');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('otm_producto', function (Blueprint $table) {
            $table->decimal('total', 10, 2)->change();
            $table->decimal('precio', 10, 2)->change();
            $table->decimal('cantidad', 10, 2)->change();

            $table->dropForeign(['idUnidadMedidaOriginal']);
            $table->dropColumn('idUnidadMedidaOriginal');
            $table->dropColumn('precioOriginal');
            $table->dropColumn('cantidadReal');
            
        });
    }
};
