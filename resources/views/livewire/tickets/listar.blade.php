<x-content-body :title='$tituloPagina'>
    <x-slot name="buttons">
        <button 
            class="btn btn-relief-primary" 
            wire:click="showMdlTicket" 
        >    
            <i class="fa-solid fa-plus"></i>
            Registrar Ticket
        </button>
        
    </x-slot>
    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label" for="basicInput">Buscar tickets</label>
                            <input type="text" class="form-control form-control-sm" id="basicInput" placeholder="Buscar..." wire:model.live.debounce.500ms="search">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="selEstado">Estado</label>
                            <x-select :datas="$estadosTicket" wire:model.live="idEstadoTicket" id="selEstado"/>
                        </div>
                        <div class="col-sm-2">
                            <label class="form-label" for="filDate">Rango de fechas</label>
                            <div x-data="partAlpine($wire)">
                                <input type="text" id="filDate" class="form-control form-control-sm" name="daterange">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Numero</th>
                                    <th>Servicio</th>
                                    <th>Equipo</th>
                                    <th>Descripcion</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($tickets->count() > 0)
                                    @foreach ($tickets as $item)
                                        <tr>
                                            <td>{{ date('d/m/Y', strtotime($item->fechaCreacion)) }}</td>
                                            <td>{{ str_pad($item->numero, 6, '0', STR_PAD_LEFT) }}</td>
                                            <td>{{ $item->servicio->descripcion }}</td>
                                            <td>{{ $item->equipo }}</td>
                                            <td>{{ $item->detalleProblema }}</td>
                                            <td>
                                                <span class="{{ $item->estado->class }}">{{ $item->estado->descripcion }}</span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" 
                                                            class="btn btn-icon btn-flat-success waves-effect" 
                                                            title="Detalles"
                                                            wire:click="$dispatchTo('tickets.detalle-ticket', 'muestra-modal', { id: {{ $item->id }} })"
                                                    >
                                                        <x-icon icon="list"/>
                                                    </button>
                                                    @if ($crud['editar'])
                                                        @if (($item->idEstadoTicket == 2 || $item->idEstadoTicket == 3) && $user->empleado->id == $item->idPersonalAtiende)
                                                            <button type="button" 
                                                                    class="btn btn-icon btn-flat-danger waves-effect" 
                                                                    title="Transferir"
                                                                    wire:click="$dispatchTo('tickets.transferir', 'show-modal', { idTicket: {{ $item->id }} })"
                                                            >
                                                                <x-icon icon="right-left"/>
                                                            </button>
                                                        @endif
                                                        @if ($item->idEstadoTicket == 1)
                                                            @if ($item->idSolicita == $user->empleado->id)
                                                                <button type="button" 
                                                                        class="btn btn-icon btn-flat-primary waves-effect" 
                                                                        title="Asignar"
                                                                        wire:click="showMdlTicket({{ $item->id }})"
                                                                >
                                                                    <x-icon icon="edit"/>
                                                                </button>
                                                            @endif
                                                            @hasrole('Soporte Tecnico')
                                                                <button type="button" 
                                                                        class="btn btn-icon btn-flat-primary waves-effect" 
                                                                        title="Asignar"
                                                                        onclick="confirmarAsignar({{ $item->id }}, 2)"
                                                                >
                                                                    <x-icon icon="thumbtack"/>
                                                                </button>
                                                            @endhasrole
                                                            
                                                        @elseif ($item->idEstadoTicket == 2 && $item->idPersonalAtiende == $user->empleado->id)
                                                            
                                                            <button type="button" 
                                                                    class="btn btn-icon btn-flat-primary waves-effect" 
                                                                    title="ACT"
                                                                    onclick="confirmarTipo({{ $item->id }}, 'ACT')"
                                                            >
                                                                ACT
                                                            </button>
                                                            <button type="button" 
                                                                    class="btn btn-icon btn-flat-info waves-effect" 
                                                                    title="OTM"
                                                                    onclick="confirmarTipo({{ $item->id }}, 'OTM')"
                                                            >
                                                                OTM
                                                            </button>
                                                        
                                                        
                                                        @elseif ($item->idEstadoTicket == 4 && $item->idServicio == $user->empleado->servicioId)
                                                            <button type="button" 
                                                                    class="btn btn-icon btn-flat-success waves-effect" 
                                                                    title="Recepcionar"
                                                                    onclick="confirmarRecepcionar({{ $item->id }})"
                                                            >
                                                                <x-icon icon="thumbs-up"/>
                                                            </button>
                                                        @endif
                                                        

                                                        @if (($item->idEstadoTicket == 3 && in_array($user->empleado->servicioId, $serviciosOtm)) || 
                                                                auth()->user()->hasRole('Administrador'))
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-dark readonly"
                                                            >
                                                                {{ $item->tipoAtencion }}
                                                            </button>
                                                        @endif
                                                    @endif
                                                    @if ($crud['eliminar'] && 
                                                        $item->idSolicita == $user->empleado->id && 
                                                        in_array($item->idEstadoTicket, [1,2,3]))

                                                        <button type="button" 
                                                            class="btn btn-icon btn-flat-dark waves-effect" 
                                                            title="Anular"
                                                            onclick="confirmarAnular({{ $item->id }})"
                                                        >
                                                            <x-icon icon="ban"/>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach    
                                @else
                                    <tr>
                                        <td colspan="7">No se encontraron datos</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        @if ($tickets->count() > 0)
                            {{ $tickets->links() }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewire('tickets.detalle-ticket')
    @livewire('tickets.transferir')

    <x-modal :modalTitulo="$mdlTitle" :modalId="$mdlId" guardar="store">
        {{-- <x-form-select 
            :datas="$servicios" 
            label='Servicio' 
            model="ticket.idServicio" 
            wire:model='ticket.idServicio'
            lcol="3"/> --}}

        <x-form-input 
            label='Equipo' 
            model="ticket.equipo" 
            wire:model='ticket.equipo' 
            lcol="3"/>

        <x-form-input 
            label='Anexo' 
            model="ticket.anexo" 
            wire:model='ticket.anexo' 
            lcol="3"/>

        <x-form-text-area 
            label='Descripción del problema presentado' 
            model="ticket.detalleProblema" 
            wire:model='ticket.detalleProblema' 
            lcol="3"/>
    </x-modal>
</x-content-body>

@push('scripts')
    <script>
        function confirmarAnular(id) {
            Swal.fire({
                title: 'Anular ticket',
                text: '¿Está seguro de anular este ticket?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Si',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.setEstado(id, 5);
                }
            });
        }
        function confirmarRecepcionar(id) {
            Swal.fire({
                title: 'Recepcionar ticket',
                text: '¿Está seguro de recepcionar este ticket?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Si',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.setEstado(id, 6);
                }
            });
        }

        function confirmarAsignar(id, estado) {
            Swal.fire({
                title: 'Asignar ticket',
                text: '¿Está seguro de asignar este ticket?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Si',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.setEstado(id, estado);
                }
            });
        }

        function confirmarTipo(id, tipo) {
            Swal.fire({
                title: 'Tipo de ticket ACT/OTM',
                text: `¿Está seguro de asignar el tipo ${tipo} a este ticket?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Si',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.setTipo(id, tipo);
                }
            });
        }

        document.addEventListener('alpine:initializing', () => {
        
            Alpine.data('partAlpine', (wire) => ({
                isLoading       : false,
                startDate       : '',
                endDate         : '',
                medicId         : '',
                medicName       : '',
                consultingRooms : [],
                init(){
                    this.initDaterangePicker()
                },
                initDaterangePicker(){
                    const alpineContext = this;

                    let start = moment().subtract(6, 'days');
                    let end = moment();

                    function cb(start, end) {
                        alpineContext.startDate = start.format('YYYY-MM-DD')
                        alpineContext.endDate = end.format('YYYY-MM-DD')
                        wire.dispatch('update-range', [alpineContext.startDate, alpineContext.endDate]);
                    }
                    $("input[name='daterange']").daterangepicker({
                        startDate: start,
                        endDate: end,
                        locale: {
                            "format": "DD/MM/YYYY",
                            "separator": " - ",
                            "applyLabel": "Aplicar",
                            "cancelLabel": "Cancelar",
                            "fromLabel": "Desde",
                            "toLabel": "Hasta",
                            "customRangeLabel": "Personalizado",
                            "daysOfWeek": [
                                "Do",
                                "Lu",
                                "Ma",
                                "Mi",
                                "Ju",
                                "Vi",
                                "Sa"
                            ],
                            "monthNames": [
                                "Enero",
                                "Febrero",
                                "Marzo",
                                "Abril",
                                "Mayo",
                                "Junio",
                                "Julio",
                                "Agusto",
                                "Septiembre",
                                "Octubre",
                                "Noviembre",
                                "Diciembre"
                            ],
                            "firstDay": 1
                        },
                        autoApply: true,
                        opens: 'right',
                        ranges: {
                            'Hoy': [moment(), moment()],
                            'Ayer': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                            'Últimos 7 Días': [moment().subtract(6, 'days'), moment()],
                            'Últimos 30 Días': [moment().subtract(29, 'days'), moment()],
                            'Este Mes': [moment().startOf('month'), moment().endOf('month')],
                            'Último Mes': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                            /* 'Este Año': [moment().startOf('year'), moment().endOf('year')], */
                        },
                        "alwaysShowCalendars": true
                    }, cb);

                    cb(start, end);
                },
            }))
        })
    </script>
@endpush