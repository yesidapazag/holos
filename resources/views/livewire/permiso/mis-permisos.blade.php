<x-content-body :title='$tituloPagina'>
    <x-slot name="buttons">
        <button class="btn btn-relief-primary" id="btnPrintSalidas" wire:loading.attr='disabled'>
            <i class="fa-solid fa-print"></i>
            Imprimir mis salidas
        </button>
    </x-slot>

    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        {{-- <div class="col-md-3">
                            <label class="form-label" for="basicInput">Buscar usuario</label>
                            <input type="text" class="form-control form-control-sm" id="basicInput" placeholder="Buscar..." wire:model.live.debounce.500ms="search">
                        </div> --}}
                        <div class="col-sm-2">
                            <label class="form-label" for="filDate">Rango de fechas</label>
                            <input type="text" class="hidden" id="from" wire:model.live="startDate">
                            <input type="text" class="hidden" id="to" wire:model.live="endDate">
                            <div x-data="partAlpine($wire)">
                                <input type="text" id="filDate" class="form-control form-control-sm" name="daterange">
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label" for="selTipo">Tipos</label>
                            <x-select :datas="$tipos" id="selTipo" model="idTipo" wire:model.live="idTipo"/>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="selEstado">Estados</label>
                            <x-select :datas="$estados" id="selEstado" model="idTipo" wire:model.live="idEstado"/>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Autoriza</th>
                                    <th>Tipo</th>
                                    {{-- <th>Departamento</th>
                                    <th>Servicio</th> --}}
                                    <th>Estado</th>
                                    <th>Salida</th>
                                    <th>Retorno</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($permisos->count() > 0)
                                    @foreach ($permisos as $item)
                                        <tr>
                                            <td>{{ date('d/m/Y', strtotime($item->created_at)) }}</td>
                                            <td>{{ $item->autoriza?->nombreCompleto() }}</td>
                                            <td>{{ $item->tipo->descripcion }}</td>
                                            {{-- <td>{{ $item->empleado->departamento->descripcion }}</td>
                                            <td>{{ $item->empleado->servicio->descripcion }}</td> --}}
                                            <td>
                                                <span class="{{ $item->estado->class }}">{{ $item->estado->descripcion }}</span>
                                            </td>
                                            <td>
                                                {{ is_null($item->fechaHoraSalida) ? '--:--' : date('H:i', strtotime($item->fechaHoraSalida)) }}
                                            </td>
                                            <td>
                                                {{ is_null($item->fechaHoraRetorno) ? '--:--' : date('H:i', strtotime($item->fechaHoraRetorno)) }}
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
                        @if ($permisos->count() > 0)
                            {{ $permisos->links() }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-content-body>

@push('scripts')
<script>
    const estados = {
        1: 'pendiente',
        2: 'aprobar',
        3: 'rechazar',
        4: 'asignar salida',
        5: 'asignar retorno',
        6: 'anular'
    };
    
    function confirmar(id, estado) {
        Swal.fire({
            text: `¿Seguro que desea ${estados[estado]}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Si, continuar',
            cancelButtonText: 'Cancelar',
            customClass: {
                confirmButton: 'btn btn-primary',
                cancelButton: 'btn btn-outline-danger'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                @this.setEstado(id, estado);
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
                let start = moment();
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
    });
    $('#btnPrintSalidas').click(function(){
        let from = $('#from').val();
        let to = $('#to').val();
        let tipo = $('#selTipo').val();
        let estado = $('#selEstado').val();

        let ruta = @json(route('permiso.mis-permisos-pef')) + '?from=' + from + '&to=' + to + '&tipo=' + tipo + '&estado=' + estado;
        window.open(ruta, '_blank');
    })
</script>
@endpush