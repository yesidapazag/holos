<x-content-body :title='$pageTitle'>
    @if ($crud['crear'])
        <x-slot name="buttons">
            <div class="btn-group">
                <button type="button" class="btn btn-relief-primary waves-effec" wire:click='showModal'>
                    <i class="fa-solid fa-plus"></i>
                    Registrar Actividad
                </button>
                @if ($tickets->count() > 0)
                    <button type="button" class="btn btn-relief-primary dropdown-toggle dropdown-toggle-split waves-effect" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                        <x-icon icon="angle-down"/>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" style="">
                        @foreach ($tickets as $item)
                            <a class="dropdown-item" href="#" wire:click="showModalTicket({{ $item->id }})">
                                {{ str_pad($item->numero, 6, '0', STR_PAD_LEFT) }}
                                {{ $item->equipo }}
                            </a>    
                        @endforeach
                    </div>
                @endif
            </div>
        </x-slot>
    @endif

    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label" for="basicInput">Buscar Ticket</label>
                            <input type="text" class="form-control form-control-sm" id="basicInput" placeholder="Buscar..." wire:model.live.debounce.500ms="search">
                        </div>
                        <div class="col-sm-2">
                            <label class="form-label" for="filDate">Rango de fechas</label>
                            <div x-data="partAlpine($wire)">
                                <input type="text" id="filDate" class="form-control form-control-sm" name="daterange">
                            </div>
                        </div>
                        @if($esAdmin)
                        <div class="col-md-3">
                            <label class="form-label" for="selServicio">Servicio</label>
                            <x-select :datas="$servicios" wire:model.live="filServicioId" id="selServicio"/>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Ticket</th>
                                    <th>Fecha</th>
                                    <th>Servicio</th>
                                    <th>Nombres</th>
                                    <th>Actividad</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($actividades->count() > 0)
                                    @foreach ($actividades as $item)
                                        <tr>
                                            <td>{{ $item->ticket?->strNumero() }}</td>
                                            <td>{{ $item->inicio() }}</td>
                                            <td>{{ $item->servicio->descripcion }}</td>
                                            <td>{{ $item->personal->nombreCompleto() }}</td>
                                            <td>{{ Str::limit($item->detalleActividad, 50)  }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    @if ($item->idRegistra == $empleado->id && is_null($item->idRecepciona))
                                                        @if ($crud['editar'])
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-primary waves-effect" 
                                                                title="Editar"
                                                                wire:click='showModal({{ $item->id }})'
                                                            >
                                                                <x-icon icon="pen-to-square"/>
                                                            </button>
                                                        @endif
                                                        @if ($crud['eliminar'])
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-danger waves-effect" 
                                                                title="Eliminar"
                                                                onclick="confirmarAnular({{ $item->id }})"
                                                            >
                                                                <x-icon icon="trash"/>
                                                            </button>
                                                        @endif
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
                        {{ $actividades->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal :modalTitulo="$modalTitle" {{-- tipo="modal-xl" --}}>
        @if (!is_null($ticket->id))
            <table class='table table-sm table-bordered'>
                <tbody>
                    <tr class="table-success text-center">
                        <th colspan="4">Detalle de ticket asignado</th>
                    </tr>
                    <tr class="table-success">
                        <th>Nro Ticket</th>
                        <td>{{ str_pad($ticket->numero, 6, '0', STR_PAD_LEFT) }}</td>
                        <th>Equipo</th>
                        <td>{{ $ticket->equipo }}</td>
                    </tr>
                    <tr class="table-success">
                        <th>Problema</th>
                        <td colspan="3">{{ $ticket->detalleProblema }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
        <x-form-input 
            lcol='3'
            type='datetime-local'
            label='Fecha Inicio' 
            model="actividad.inicio" 
            wire:model.live='actividad.inicio'/>

        <x-form-input 
            lcol='3'
            type='datetime-local'
            label='Fecha Fin' 
            model="actividad.fin" 
            wire:model='actividad.fin'/>
        
        <x-form-text-area 
            label='Detalle' 
            model="actividad.detalleActividad" 
            wire:model='actividad.detalleActividad' 
            lcol="3"/>

        {{-- <div class="form-check form-check-inline mt-1">
            <input class="form-check-input" type="checkbox" id="inlineCheckbox1" wire:model.live="actividad.esFinalizado">
            <label class="form-check-label" for="inlineCheckbox1">Actividad Finalizada</label>
        </div> --}}

    </x-modal>
</x-content-body>

@push('scripts')
    <script>
        function confirmarAnular(id) {
            Swal.fire({
                title: 'Eliminar Actividad',
                text: '¿Está seguro de eliminar esta actividad?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Si',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.deleteAct(id);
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