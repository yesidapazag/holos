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
        Schema::dropIfExists('producto');
        Schema::create('producto', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('descripcion');
            $table->string('marca');
            $table->integer('idUnidadMedida');
            $table->unsignedBigInteger('idTipoProducto');
            $table->decimal('precio', 10, 2);
            $table->timestamps();

            $table->foreign('idUnidadMedida')->references('id')->on('unidad_medida');
            $table->foreign('idTipoProducto')->references('id')->on('tipo_producto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto');
    }
};
