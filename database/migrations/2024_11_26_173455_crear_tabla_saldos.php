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
        Schema::dropIfExists('saldo');
        Schema::create('saldo', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idAlmacen');
            $table->unsignedBigInteger('idProducto');
            $table->integer('idUnidadMedida');
            $table->unsignedBigInteger('idTipoProducto');
            $table->string('marca');
            $table->decimal('precio',10,2);
            $table->integer('cantidad');
            $table->timestamps();

            $table->foreign('idAlmacen')->references('id')->on('almacen');
            $table->foreign('idProducto')->references('id')->on('producto');
            $table->foreign('idUnidadMedida')->references('id')->on('unidad_medida');
            $table->foreign('idTipoProducto')->references('id')->on('tipo_producto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saldo');
    }
};
