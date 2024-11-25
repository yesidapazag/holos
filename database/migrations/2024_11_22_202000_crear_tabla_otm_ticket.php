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
            $table->id(); // `id` auto incrementable
            $table->unsignedBigInteger('numero')->nullable(); // `numero` puede ser nulo
            $table->unsignedBigInteger('idSolicita'); // `idSolicita` es bigint unsigned
            $table->unsignedBigInteger('idServicio'); // `idServicio` es bigint unsigned
            $table->unsignedBigInteger('idPersonalAtiende')->nullable(); // `idPersonalAtiende` es bigint unsigned y puede ser nulo
            $table->integer('idEstadoTicket'); // `idEstadoTicket` es un integer
            $table->unsignedBigInteger('idRecepciona')->nullable(); // `idRecepciona` es bigint unsigned y puede ser nulo
            $table->dateTime('fechaCreacion'); // `fechaCreacion` es datetime
            $table->dateTime('fechaAsignado')->nullable(); // `fechaAsignado` puede ser nulo
            $table->dateTime('fechaFinalizado')->nullable(); // `fechaFinalizado` puede ser nulo
            $table->string('equipo', 200); // `equipo` es un varchar(200)
            $table->text('detalleProblema'); // `detalleProblema` es text
            $table->string('ubicacion', 200)->nullable(); // `ubicacion` es varchar(200) y puede ser nulo
            $table->enum('tipoAtencion', ['OTM', 'ACT'])->nullable(); // `tipoAtencion` es un enum
            $table->string('observacion', 250)->nullable(); // `observacion` es varchar(250) y puede ser nulo
            $table->string('anexo', 15)->nullable(); // `anexo` es varchar(15) y puede ser nulo
            $table->dateTime('fechaValida')->nullable(); // `fechaValida` es datetime y puede ser nulo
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
