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
        Schema::create('otm_producto', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idOtm');
            $table->unsignedBigInteger('idProducto');
            $table->unsignedBigInteger('idTipoProcto');
            $table->unsignedBigInteger('idUndMed');
            $table->string('marca');
            $table->decimal('cantidad',10,2);
            $table->decimal('precio',10,2);
            $table->decimal('total',10,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otm_producto');
    }
};
