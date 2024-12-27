<x-content-body :title='$pageTitle'>
    @if ($tickets->count() > 0)
        <x-slot name="buttons">
            <div class="btn-group">
                <button class="btn btn-relief-primary dropdown-toggle waves-effect waves-float waves-light" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                    Registrar Otm
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="">
                    @foreach ($tickets as $item)
                        {{-- <a class="dropdown-item" type="button"
                            href="#"
                            wire:click="$dispatchTo('otm.form-otm', 'show-modal', { tkt: {{ $item->id }} })"
                        >
                            {{ $item->strNumero() }}
                            {{ $item->equipo }}
                        </a> --}}
                        <a class="dropdown-item" type="button"
                            href="{{ route('otmactividad.registro', ['idOtm' => '','tkt' => $item->id ]) }}"
                        >
                            {{ $item->strNumero() }}
                            {{ $item->equipo }}
                        </a>
                    @endforeach
                </div>
            </div>
        </x-slot>
    @endif
    
    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label" for="basicInput">Buscar otm's</label>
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
                    @if (session()->has('message'))
                        <script>
                            // Mostrar un alert usando JavaScript
                            /* {{ session('status') }} */
                            setTimeout(() => {
                                Swal.fire({
                                    title: 'Registrado con exito',
                                    text: "{{ session('message') }}",
                                    icon: 'success'
                                });
                            }, 100);
                            
                        </script>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>FECHA</th>
                                    <th>NUMERO</th>
                                    <th>SERVICIO</th>
                                    <th>EQUIPO</th>
                                    <th>RESPONSABLE</th>
                                    <th>Estado OTM</th>
                                    <th>Nro TICKET</th>
                                    <th>Estado TICKET</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($otms->count() > 0)
                                    @foreach ($otms as $item)
                                    <tr>
                                        <td>{{ $item->fecha() }}</td>
                                        <td>{{ $item->strNumero() }}</td>
                                        <td>{{ $item->servicioAtiende->descripcion }}</td>
                                        <td>{{ $item->equipo->denominacion }}</td>
                                        <td>{{ $item->registra->nombreCompleto() }}</td>
                                        <td>
                                            @if ($item->esFinalizado == 1)
                                                <span class="badge rounded-pill badge-light-primary me-1">Finalizado</span>
                                            @else
                                                <span class="badge rounded-pill badge-light-secondary me-1">Pendiente</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->ticket->strNumero() }}</td>
                                        <td>
                                            @if (!is_null($item->idRecepciona))
                                                <span class="badge rounded-pill badge-light-primary me-1">Recepcionado</span>
                                            @else
                                                <span class="badge rounded-pill badge-light-secondary me-1">Pendiente</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                @if (auth()->user()->empleado->id == $item->idRegistra)
                                                    {{-- <button class="btn btn-relief-primary btn-sm" 
                                                        wire:click="$dispatchTo('otm.form-otm', 'show-modal', { id: {{ $item->id }} })"
                                                    > --}}
                                                    <a class="btn btn-relief-primary btn-sm"
                                                        href="{{ route('otmactividad.registro', ['idOtm' => $item->id ]) }}"
                                                    >
                                                        <x-icon icon="edit"/>
                                                    </a>
                                                    {{-- </button> --}}
                                                @endif
                                                <a  href="{{ route('otmactividad.otmpdf', ['idOtm' => $item->id]) }}" 
                                                    class="btn btn-relief-info btn-sm"
                                                    target="_blank"
                                                >
                                                    <x-icon icon="file-pdf"/>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7">No se encontraron datos para mostrar</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $otms->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewire('otm.form-otm')
</x-content-body>


@push('scripts')
<script>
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