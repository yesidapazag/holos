<x-modal :modalTitulo="$modalTitle" :modalId="$modalId" tipo="modal-xl">
    
    <ul class="nav nav-tabs nav-justified" id="myTab2" role="tablist" wire:ignore style="border-bottom: 3px solid #7367f0;">
        <li class="nav-item">
            <a class="nav-link active" id="tab-general" data-bs-toggle="tab" href="#general" role="tab" 
                aria-controls="general" aria-selected="true">
                General
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-mano-obra" data-bs-toggle="tab" href="#mano-obra" role="tab" 
                aria-controls="mano-obra" aria-selected="false">
                Mano de obra
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-trabajo-realizado" data-bs-toggle="tab" href="#trabajo-realizado" role="tab" 
                aria-controls="trabajo-realizado" aria-selected="false">
                Trabajo realizado
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-repuestos-materiales" data-bs-toggle="tab" href="#repuestos-materiales" role="tab" 
                aria-controls="repuestos-materiales" aria-selected="false">
                Repuestos y materiales
            </a>
        </li>
    </ul>
    <div class="tab-content pt-1">
        <div class="tab-pane active" id="general" role="tabpanel" aria-labelledby="tab-general" wire:ignore.self>
            <div class="row">
                {{-- <div class="col-sm-4">
                    <table class="table table-sm table-bordered">
                        <tbody>
                            <tr class="text-center table-info">
                                <th colspan="2">Ticket Asignado</th>
                            </tr>
                            <tr>
                                <th>Fecha / Hora</th>
                                <td>{{ fechaHora($ticket->fechaCreacion) }}</td>
                            </tr>
                            <tr>
                                <th>Solicita</th>
                                <td>{{ $ticket->personalSolicita?->nombreCompleto() }}</td>
                            </tr>
                            <tr>
                                <th>Equipo</th>
                                <td>{{ $ticket->equipo }}</td>
                            </tr>
                            <tr>
                                <th>Descripción del problema</th>
                                <td>{{ $ticket->detalleProblema }}</td>
                            </tr>
                            <tr>
                                <th>Anexo</th>
                                <td>{{ $ticket->anexo }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div> --}}
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="row mb-1">
                                <div class="col-sm-6">
                                    <label class="form-label" for="iNumero">Número</label>
                                    <input type="text" readonly class="form-control form-control-sm" id="iNumero" value="{{ str_pad($otm->numero, 6, '0', STR_PAD_LEFT) }}">
                                </div>
                                <div class="col-sm-6">
                                    <x-form-input label="Fecha" lcol="0" type="date" model="otm.fecha" wire:model="otm.fecha" />
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-6">
                                    <x-form-select label="Estado Inicial"
                                        :datas="$estadosEquipo"
                                        lcol="0"
                                        model="otm.idEstadoInicial"
                                        wire:model="otm.idEstadoInicial"
                                    />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="iNumero">Ubicacion Física</label>
                                    <input type="number" class="form-control form-control-sm" id="iNumero">
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-12">
                                    <label class="form-label" for="iNumero">Equipo</label>
                                    <select class='form-select form-select-sm'>
                                        <option value="">- seleccione -</option>
                                        <option value="1">Computadora HP Series 1f334</option>
                                        <option value="2">Sensor de humo</option>
                                        <option value="3">Alarma contra incendios</option>
                                    </select>
                                </div>
                                
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-12">
                                    <label class="form-label" for="iNumero">Descripción del problema</label>
                                    <textarea class="form-control form-control-sm" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="row mb-1">
                                <div class="col-sm-6">
                                    <label class="form-label" for="iNumero">Fecha Solicitud</label>
                                    <input type='datetime-local' class="form-control form-control-sm" id="iNumero">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="iNumero">Fecha Recepción</label>
                                    <input type='datetime-local' class="form-control form-control-sm" id="iNumero">
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-4">
                                    <label class="form-label" for="iNumero">Prioridad</label>
                                    <x-select model="otm.idPrioridad" :datas="$estadosEquipo" />
                                </div>
                                <div class="col-sm-4">
                                    <label class="form-label" for="iNumero">Tipo de mantenimiento</label>
                                    <x-select model="otm.idPrioridad" :datas="$tiposEstadoMantenimiento" />
                                </div>
                                <div class="col-sm-4">
                                    <label class="form-label" for="iNumero">Modalidad de atención</label>
                                    <x-select model="otm.idPrioridad" :datas="$tiposModalidadAtencion" />
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-6">
                                    <label class="form-label" for="iNumero">Fecha Inicio</label>
                                    <input type="datetime-local" class="form-control form-control-sm" id="iNumero">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="iNumero">Fecha Termino</label>
                                    <input type="datetime-local" class="form-control form-control-sm" id="iNumero">
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-12">
                                    <label class="form-label" for="iNumero">Recomendaciones de uso y mantenimiento</label>
                                    <textarea class="form-control form-control-sm" rows="4"></textarea>
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-6">
                                    <label class="form-label" for="iNumero">Estado Final</label>
                                    <x-select model="otm.idEstadoFinal" :datas="$estadosEquipo" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="iNumero">Partida a afectar</label>
                                    <input type="number" class="form-control form-control-sm" id="iNumero">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="tab-pane" id="mano-obra" role="tabpanel" aria-labelledby="tab-mano-obra" wire:ignore.self>
            @livewire('otm.form-mano-obra')
        </div>
        <div class="tab-pane" id="trabajo-realizado" role="tabpanel" aria-labelledby="tab-trabajo-realizado" wire:ignore.self>
            @livewire('otm.form-trabajo-realizado')
        </div>
        <div class="tab-pane" id="repuestos-materiales" role="tabpanel" aria-labelledby="tab-repuestos-materiales" wire:ignore.self>
            @livewire('otm.form-repuestos-materiales')
        </div>
    </div>


    
</x-modal>