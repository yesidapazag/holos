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
        Schema::dropIfExists('conversion');
        Schema::create('conversion', function (Blueprint $table) {
            $table->id();
            $table->integer('idUnidadOrigen');
            $table->integer('idUnidadDestino');
            $table->decimal('factor',10,5);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversion');
    }
};
