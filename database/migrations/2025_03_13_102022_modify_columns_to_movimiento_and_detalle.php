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
        Schema::table('movimiento', function (Blueprint $table) {
            $table->decimal('total', 10, 4)->change();
        });
        Schema::table('movimiento_detalle', function (Blueprint $table) {
            $table->decimal('cantidad', 10, 4)->change();
            $table->decimal('precio', 10, 4)->change();
            $table->decimal('total', 10, 4)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimiento', function (Blueprint $table) {
            $table->decimal('total', 10, 2)->change();
        });
        Schema::table('movimiento_detalle', function (Blueprint $table) {
            $table->integer('cantidad')->change();
            $table->decimal('precio', 10, 2)->change();
            $table->decimal('total', 10, 2)->change();
        });
    }
};
