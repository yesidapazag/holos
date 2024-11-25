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
        Schema::dropIfExists('otm_registro');
        Schema::dropIfExists('otm_prioridad');
        Schema::dropIfExists('otm_modalidad_atencion');
        Schema::dropIfExists('otm_tipo_mantenimiento');
        Schema::dropIfExists('otm_estado_equipo');

        Schema::create('otm_prioridad', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
        });
        Schema::create('otm_modalidad_atencion', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
        });
        Schema::create('otm_tipo_mantenimiento', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
        });
        Schema::create('otm_estado_equipo', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
        });
        Schema::create('otm_registro', function (Blueprint $table) {
            $table->id();
            $table->integer('numero');
            $table->date('fecha');
            $table->unsignedBigInteger('idSolicita');
            $table->unsignedBigInteger('idServSolicita');
            $table->datetime('fechaSolicita');
            $table->unsignedBigInteger('idRegistra');
            $table->unsignedBigInteger('idServAtiende');
            $table->unsignedBigInteger('idRecepciona')->nullable()->default(null);
            $table->datetime('fechaRecepciona')->nullable()->default(null);
            $table->string('ubicFisica');
            $table->unsignedBigInteger('idEquipo');
            $table->text('descripcionProblema');
            $table->string('diagTecnico');
            $table->unsignedBigInteger('idPrioridad');
            $table->unsignedBigInteger('idTipoMantenimiento');
            $table->unsignedBigInteger('idModalidadAtencion');
            $table->unsignedBigInteger('idEstadoInicial');
            $table->unsignedBigInteger('idEstadoFinal');
            $table->datetime('fechaInicio');
            $table->datetime('fechaFin');
            $table->string('garantia')->default('');
            $table->text('recomendaciones')->default('');;
            $table->double('costoManoObra', 7, 2);
            $table->double('costoMateriales', 7, 2);
            $table->double('costoOtros', 7, 2);
            $table->double('costoTotal', 7, 2);
            $table->string('detalleOtrosCostos')->default('');
            $table->string('observaciones')->default('');
            $table->unsignedBigInteger('idRevision')->nullable()->default(null);
            $table->dateTime('fechaRevision')->nullable()->default(null);
            $table->unsignedBigInteger('idJefeMto')->nullable()->default(null);
            $table->dateTime('fechaJefeMto')->nullable()->default(null);
            $table->unsignedBigInteger('idJefeArea')->nullable()->default(null);
            $table->dateTime('fechaJefeArea')->nullable()->default(null);
            $table->boolean('esFinalizado');
            $table->unsignedBigInteger('idTicket');
            

            $table->timestamps();

            $table->foreign('idSolicita')->references('id')->on('empleado');
            $table->foreign('idServSolicita')->references('id')->on('servicio');
            $table->foreign('idRegistra')->references('id')->on('empleado');
            $table->foreign('idServAtiende')->references('id')->on('servicio');
            $table->foreign('idRecepciona')->references('id')->on('empleado');
            $table->foreign('idEquipo')->references('id')->on('equipo');
            $table->foreign('idPrioridad')->references('id')->on('otm_prioridad');
            $table->foreign('idTipoMantenimiento')->references('id')->on('otm_tipo_mantenimiento');
            $table->foreign('idModalidadAtencion')->references('id')->on('otm_modalidad_atencion');
            $table->foreign('idEstadoInicial')->references('id')->on('otm_estado_equipo');
            $table->foreign('idEstadoFinal')->references('id')->on('otm_estado_equipo');
            $table->foreign('idRevision')->references('id')->on('empleado');
            $table->foreign('idJefeMto')->references('id')->on('empleado');
            $table->foreign('idJefeArea')->references('id')->on('empleado');
            $table->foreign('idTicket')->references('id')->on('otm_ticket');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otm_registro');
        Schema::dropIfExists('otm_prioridad');
        Schema::dropIfExists('otm_modalidad_atencion');
        Schema::dropIfExists('otm_tipo_mantenimiento');
        Schema::dropIfExists('otm_estado_equipo');
    }
};
