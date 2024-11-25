<x-modal :modalTitulo="$modalTitle" :modalId="$modalId" tipo="modal-xl" guardar="store">
    @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <div class="alert-body">
                                        @foreach ($errors->all() as $error)
                                            <span>{{ $error }}</span></br>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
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
                                
                                <div class="col-sm-12">
                                    <label class="form-label" for="iUbicFisica">Ubicacion Física</label>
                                    <input type="text" class="form-control form-control-sm" id="iUbicFisica" value="{{ $otm->ubicFisica }}" @readonly(true)>
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-12">
                                    <label class="form-label" for="sEquipo">Equipo</label>
                                    <div x-data="select2" wire:ignore>
                                        <select class="form-select form-select-sm select2-procedure" id="sEquipo" 
                                            x-init="initializeSelect2($el)"
                                        >
                                            <option></option>
                                        </select>
                                        {{-- <div x-show="isInvalid" class="text-danger">
                                            Este campo es obligatorio.
                                        </div> --}}
                                    </div>
                                    <x-input-error for='otm.idEquipo'/>
                                </div>
                            </div>
                            
                            
                            <div class="row mb-1">
                                <div class="col-sm-12">
                                    <x-form-text-area label="Descripción del problema"
                                        lcol="0"
                                        rows="4"
                                        model="otm.descripcionProblema"
                                        wire:model="otm.descripcionProblema"
                                    />
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-12">
                                    <x-form-text-area label="Diagnóstico técnico"
                                        lcol="0"
                                        rows="4"
                                        model="otm.diagTecnico"
                                        wire:model="otm.diagTecnico"
                                    />
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="row mb-1">
                                <div class="col-sm-6">
                                    {{-- <x-form-input 
                                        lcol='0'
                                        type='datetime-local'
                                        label='Fecha Solicitud' 
                                        model="otm.fechaSolicita" 
                                        wire:model='otm.fechaSolicita'/> --}}

                                    <label class="form-label" for="fFechaSolicitud">Fecha Solicitud</label>
                                    <input type='datetime-local' value="{{ $otm->fechaSolicita }}" class="form-control form-control-sm" id="fFechaSolicitud" disabled>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="fFechaRecepcion">Fecha Recepción</label>
                                    <input type='datetime-local' class="form-control form-control-sm" id="fFechaRecepcion" disabled>
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-4">
                                    <x-form-select label="Modalidad atención" 
                                        lcol="0"
                                        :datas="$tiposModalidadAtencion"
                                        model="otm.idModalidadAtencion"
                                        wire:model="otm.idModalidadAtencion"
                                        />
                                </div>
                                <div class="col-sm-4">
                                    <x-form-select label="Prioridad" 
                                        lcol="0"
                                        :datas="$tiposPrioridad"
                                        model="otm.idPrioridad"
                                        wire:model="otm.idPrioridad"
                                        />
                                </div>
                                <div class="col-sm-4">
                                    <x-form-select label="Tipo mantenimiento" 
                                        lcol="0"
                                        :datas="$tiposEstadoMantenimiento"
                                        model="otm.idTipoMantenimiento"
                                        wire:model="otm.idTipoMantenimiento"
                                        />
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-6">
                                    <x-form-input 
                                        lcol='0'
                                        type='datetime-local'
                                        label='Fecha Inicio' 
                                        model="otm.fechaInicio" 
                                        wire:model='otm.fechaInicio'/>
                                </div>
                                <div class="col-sm-6">
                                    <x-form-input 
                                        lcol='0'
                                        type='datetime-local'
                                        label='Fecha Termino' 
                                        model="otm.fechaFin" 
                                        wire:model='otm.fechaFin'/>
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
                                    <x-form-select label="Estado Final"
                                        :datas="$estadosEquipo"
                                        lcol="0"
                                        model="otm.idEstadoFinal"
                                        wire:model="otm.idEstadoFinal"
                                    />
                                </div>
                                {{-- <div class="col-sm-6">
                                    <label class="form-label" for="iNumero">Partida a afectar</label>
                                    <input type="number" class="form-control form-control-sm" id="iNumero">
                                </div> --}}
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-6">
                                    <x-form-input label="Garantía del servicio" lcol="0" type="text" model="otm.garantia" wire:model="otm.garantia" />
                                </div>
                                <div class="col-sm-6">
                                    <x-form-input label="Costo del servicio" lcol="0" type="number" model="otm.costoTotal" wire:model="otm.costoTotal" readonly />
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-12">
                                    <x-form-text-area label="Recomendaciones de uso y mantenimiento"
                                        lcol="0"
                                        rows="4"
                                        model="otm.recomendaciones"
                                        wire:model="otm.recomendaciones"
                                    />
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

@push('scripts')
<script>
    document.addEventListener('alpine:initializing', () => {
        
        Alpine.data('select2', () => ({
            
            init(){
                
            },
            //isInvalid: @entangle('errors.otm.idEquipo'),
            initializeSelect2(element){
                const alpineContext = this;
                $(element).select2({
                    placeholder: 'Buscar equipo',
                    allowClear: false,
                    //containerCssClass: 'rounded-0',
                    language: "es",
                    dropdownParent: $('#mdl-otm .modal-body'),
                    //minimumInputLength: 4,
                    ajax: {
                        url: "{{ route('equipo.buscar') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term,
                                p: params.page,
                                s: @this.otm.idServAtiende
                            };
                        },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            return {
                                results: data.items,
                                pagination: {
                                    more: (params.page * 30) < data.total_count
                                }
                            };
                        },
                        cache: true
                    },
                    escapeMarkup: function (markup) {
                        return markup;
                    },
                    templateResult: function(data){
                        if (!data.id) { return data.text; }

                        var $state = $(
                                '<span>'+
                                data.denominacion + '</br>'+
                                '<b>Marca</b>:  ' + data.marca + '</br>'+
                                '<b>Modelo</b>:  ' + data.modelo + '</br>'+
                                '<b>Serie</b>:  ' + data.serie + '</br>'+
                                '<b>Codigo patrimonial</b>:  ' + data.codPatrimonial + '</br>'+
                                '<b>Ambiente</b>:  ' + data.ambiente + '</br>'+
                                '<b>Tipo Equipo</b>:  ' + data.tipoEquipo + '</br>'+
                                '</span>'
                            );
                        return $state;
                    }
                }).on("select2:select", function (e) {
                    const data = e.params.data
                    @this.selectedEquipo(data.id, data.ambiente);
                })
            },
        }));
        Livewire.on('validationUpdated', (isInvalid) => {
            console.log("entra aqui?");
            if (isInvalid) {
                $('#sEquipo').addClass('is-invalid');
                $('#sEquipo').removeClass('is-valid');
            } else {
                $('#sEquipo').removeClass('is-invalid');
                $('#sEquipo').addClass('is-valid');
            }

            // Re-inicializar select2 para actualizar el estilo
            $('#sEquipo').trigger('change');
        });
    })
</script>
@endpush

    