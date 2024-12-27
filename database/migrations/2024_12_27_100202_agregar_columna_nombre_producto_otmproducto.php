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
            // Agregar un nuevo campo 'nuevo_campo' de tipo VARCHAR con valor nulo por defecto
            $table->string('productoNombre')->nullable()->default(null)->after('idProducto');
            // Modificar un campo existente 'campo_existente' para que acepte valores nulos
            $table->unsignedBigInteger('idProducto')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('otm_producto', function (Blueprint $table) {
            // Agregar un nuevo campo 'nuevo_campo' de tipo VARCHAR con valor nulo por defecto
            $table->dropColumn('productoNombre');
            // Modificar un campo existente 'campo_existente' para que acepte valores nulos
            $table->unsignedBigInteger('idProducto')->nullable(false)->change();
        });
    }
};
