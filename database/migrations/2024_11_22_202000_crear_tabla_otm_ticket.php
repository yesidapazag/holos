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
        Schema::create('otm_ticket', function (Blueprint $table) {
            $table->id(); 
            $table->unsignedBigInteger('numero')->nullable();
            $table->unsignedBigInteger('idSolicita'); 
            $table->unsignedBigInteger('idServicio'); 
            $table->unsignedBigInteger('idPersonalAtiende')->nullable(); 
            $table->integer('idEstadoTicket'); 
            $table->unsignedBigInteger('idRecepciona')->nullable(); 
            $table->dateTime('fechaCreacion'); 
            $table->dateTime('fechaAsignado')->nullable(); 
            $table->dateTime('fechaFinalizado')->nullable(); 
            $table->string('equipo', 200); 
            $table->text('detalleProblema'); 
            $table->string('ubicacion', 200)->nullable(); 
            $table->enum('tipoAtencion', ['OTM', 'ACT'])->nullable(); 
            $table->string('observacion', 250)->nullable(); 
            $table->string('anexo', 15)->nullable(); 
            $table->dateTime('fechaValida')->nullable(); 
            $table->timestamps();

            // Definición de las claves foráneas (foreign keys)
            $table->foreign('idServicio')->references('id')->on('servicio');
            $table->foreign('idEstadoTicket')->references('id')->on('otm_ticket_estados');
            $table->foreign('idSolicita')->references('id')->on('empleado');
            $table->foreign('idPersonalAtiende')->references('id')->on('empleado');
            $table->foreign('idRecepciona')->references('id')->on('empleado');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otm_ticket');
    }
};