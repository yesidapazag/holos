<x-content-body :title='$tituloPagina'>
    @if ($crud['crear'])
        <x-slot name="buttons">
            <button class="btn btn-relief-primary" wire:click='muestraModal'>
                <i class="fa-solid fa-plus"></i>
                Registrar
            </button>
        </x-slot>
    @endif
    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-3">
                            <input type="text" class="form-control form-control-sm" id="basicInput" 
                                placeholder="Buscar nombres" wire:model.live.debounce.500ms="search"
                            >
                        </div>
                        <div class="col-md-2">
                            <select class="form-select form-select-sm" id="selectAnio" wire:model.live="filAnio">
                                <option value="">- año -</option>
                                @foreach ($anios as $key => $name)
                                <option value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select form-select-sm" id="selectMes" wire:model.live="filMes">
                                <option value="">- mes -</option>
                                @foreach ($meses as $key => $name)
                                <option value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select form-select-sm" id="selectMes" wire:model.live="filEstado">
                                <option value="">- estado -</option>
                                @foreach ($estados as $key => $name)
                                <option value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Fecha Registro</th>
                                    <th>Año/Mes</th>
                                    <th>Departamento</th>
                                    <th>Nombres</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($solicitudes->count() > 0)
                                    @foreach ($solicitudes as $item)
                                        <tr>
                                            <td>{{ date('d/m/Y H:i', strtotime($item->created_at)) }}</td>
                                            <td>{{ $item->anio.' '.$meses[$item->mes] }}</td>
                                            <td>{{ $item->departamento->descripcion }}</td>
                                            <td>{{ $item->empleado->nombreCompleto() }}</td>
                                            <td>
                                                @if (!is_null($item->estadoId))
                                                    <span class="{{ $item->estado->class }}">{{ $item->estado->descripcion }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" 
                                                        class="btn btn-icon btn-flat-dark waves-effect btn-sm" 
                                                        title="Detalle"
                                                        wire:click="muestraModalDetalle({{ $item->id }})"
                                                    >
                                                        <i class="fa-solid fa-search"></i>
                                                    </button>
                                                    {{-- si esta pendiente, se puede editar o eliminar por el que registro la solicitud --}}
                                                    @if (auth()->user()->empleado->id == $item->empleadoId && $item->estadoId == 1)
                                                            @if ($crud['editar'])
                                                                <button type="button" 
                                                                    class="btn btn-icon btn-flat-primary waves-effect btn-sm" 
                                                                    title="Editar"
                                                                    wire:click="muestraModal({{ $item->id }})"
                                                                >
                                                                    <i class="fa-solid fa-edit"></i>
                                                                </button>
                                                            @endif
                                                            @if ($crud['eliminar'])
                                                                <button type="button" 
                                                                    class="btn btn-icon btn-flat-danger waves-effect btn-sm" 
                                                                    title="Anular"
                                                                    onclick="confirmar({{ $item->id }},8)"
                                                                >
                                                                    <i class="fa-solid fa-ban"></i>
                                                                </button>
                                                            @endif
                                                    @endif

                                                    @if ($crud['editar'])
                                                        {{-- pendiente: administrador y jefe departamento --}}
                                                        @if ($item->estadoId == 1 && auth()->user()->hasAnyRole(['Jefe departamento', 'Administrador']))
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-primary waves-effect btn-sm" 
                                                                title="Aprobar"
                                                                onclick="confirmar({{ $item->id }}, 2)"
                                                            >
                                                                <i class="fa-solid fa-check"></i> Aprobar
                                                            </button>
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-danger waves-effect btn-sm" 
                                                                title="Rechazar"
                                                                wire:click="openConfirmModal({{ $item->id }}, 5)"
                                                            >
                                                                <i class="fa-solid fa-xmark"></i> Rechazar
                                                            </button>
                                                        @endif
                                                        {{-- aprobado jefe: rrhh y administrador --}}
                                                        @if ($item->estadoId == 2 && auth()->user()->hasAnyRole(['Recursos Humanos', 'Administrador']))
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-primary waves-effect btn-sm" 
                                                                title="Aprobar"
                                                                onclick="confirmar({{ $item->id }}, 3)"
                                                            >
                                                                <i class="fa-solid fa-check"></i> Aprobar
                                                            </button>
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-danger waves-effect btn-sm" 
                                                                title="Rechazar"
                                                                wire:click="openConfirmModal({{ $item->id }}, 6)"
                                                            >
                                                                <i class="fa-solid fa-xmark"></i> Rechazar
                                                            </button>
                                                        @endif
                                                        {{-- aprobado jefe: rrhh y administrador --}}
                                                        @if ($item->estadoId == 3 && auth()->user()->hasAnyRole(['Direccion', 'Administrador']))
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-primary waves-effect btn-sm" 
                                                                title="Aprobar"
                                                                onclick="confirmar({{ $item->id }}, 4)"
                                                            >
                                                                <i class="fa-solid fa-check"></i> Aprobar
                                                            </button>
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-danger waves-effect btn-sm" 
                                                                title="Rechazar"
                                                                wire:click="openConfirmModal({{ $item->id }}, 7)"
                                                            >
                                                                <i class="fa-solid fa-xmark"></i> Rechazar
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
                        {{ $solicitudes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal :modalTitulo="$tituloModal" tipo="modal-lg">
        <div class="row">
            <div class="alert alert-info" role="alert">
                <div class="alert-body">
                    <ul class="mb-0">
                        <li>
                            <small>La <b>cantidad maxima de papeletas</b> por mes es de <b>{{ $limiteRegistrosPorMes }}</b>, Registros actuales: {{ $registros }}</small><br/>
                        </li>
                        @if ($turnosMT > 0)
                            <li>
                                <small>La <b>cantidad maxima de turnos MT y/o GD</b> por mes es de <b>{{ $this->limiteTurnoMTGD }}</b>, Turnos MT y/o GD actuales: {{ $turnosMT }}</small><br/>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
                
            <div class="col-sm-5">
                <x-form-select 
                    lcol='3'
                    :datas="$anios" 
                    label='Año' 
                    model="variacion.anio" 
                    wire:model.live='variacion.anio'
                    wire:change='changeYearMonth'/>

                <x-form-select 
                    lcol='3'
                    :datas="$meses" 
                    label='Mes' 
                    model="variacion.mes" 
                    wire:model.live='variacion.mes'
                    wire:change='changeYearMonth'/>

                <x-form-select 
                    lcol='3'
                    :datas="$tipos" 
                    label='Tipo' 
                    model="variacion.tipoId" 
                    wire:model.live='variacion.tipoId'/>
                    
                <x-form-text-area 
                    lcol='3'
                    rows='4'
                    label='Justificante' 
                    model="variacion.justificante" 
                    wire:model='variacion.justificante'/> 
            </div>
            <div class="col-sm-7">
                
                <table class="mb-1">
                    <tr>
                        <td><label class="form-label" for="sFecha">Fecha</label></td>
                        <td><label class="form-label" for="sActual">Turno actual</label></td>
                        <td><label class="form-label" for="sDebe">Turno cambio</label></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            <input type="date" class="form-control form-control-sm" id="sFecha" 
                                wire:model.blur='detaFecha' 
                                wire:change='changeDate' 
                                min="{{ $minDate->toDateString() }}"
                                max="{{ $maxDate->toDateString() }}"
                            >
                        </td>
                        <td>
                            <x-select :datas="$turnos" id="sActual" wire:model.blur="turnoActualId" disabled/>
                        </td>
                        <td>
                            <x-select :datas="$turnos" id="sDebe" wire:model.live="turnoCambioId" />
                        </td>
                        <td>
                            <button class="btn btn-relief-success btn-sm" wire:click='agregaDetalleItem'>
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </td>
                    </tr>
                </table>
                <div class="table-responsive">
                    <x-input-error for='detalle'/>
                    @foreach ($errors->messages() as $field => $messages)
                        @foreach ($messages as $message)
                            @if (str_contains($field, 'turnoActualId') || str_contains($field, 'turnoCambioId') || str_contains($field, 'fechaVariacion'))
                                <small class="text-danger">{{ $message }}</small><br>
                            @endif
                        @endforeach
                    @endforeach
                    <table class="table table-striped table-bordered table-hover table-sm mb-0">
                        <thead>
                            <tr>
                                <th></th>
                                <th>FECHA</th>
                                <th>FIGURA EN ROL</th>
                                <th>DEBERIA FIGURAR</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($detalle) > 0)
                                @foreach ($detalle as $i => $det)
                                    <tr>
                                        <td>{{ $i+1 }}</td>
                                        <td>{{ date('d/m/Y', strtotime($det['fechaVariacion'])) }}</td>
                                        <td>{{ $det['turnoActual'] }}</td>
                                        <td>{{ $det['turnoCambio'] }}</td>
                                        <td>
                                            <button wire:click='eliminaItemDetalle({{ $i }})' class="btn btn-relief-danger btn-sm" style="padding: 0.286rem 0.5rem;">
                                                X
                                            </button>
                                        </td>
                                    </tr>    
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4">No hay datos registrados</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @slot('modalFooter')
            @if (
                    (empty($variacion->id) && $registros < $limiteRegistrosPorMes) || 
                    (!empty($variacion->id) && ($registros-1) < $limiteRegistrosPorMes)
                )
                <button class="btn btn-relief-primary waves-effect" type="button" wire:click="guardar" wire:loading.attr="disabled">
                    <span wire:loading wire:target="guardar" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <x-icon icon="floppy-disk"/> 
                    <span class="ml-25 align-middle">Guardar</span>
                </button>
            @endif
        @endslot
    </x-modal>
    <x-modal modalTitulo="Detalles de solicitud" :modalId="$modalDetalleId">

        <div class="table-responsive">
            <table class="table table-responsive table-sm">
                <tr>
                    <th>Solicita</th>
                    <td>{{ $detalleVariacion->empleado?->nombreCompleto() }}</td>
                </tr>
                <tr>
                    <th>Departamento</th>
                    <td>{{ $detalleVariacion->departamento?->descripcion }}</td>
                </tr>
                <tr>
                    <th>Servicio</th>
                    <td>{{ $detalleVariacion->servicio?->descripcion }}</td>
                </tr>
                <tr>
                    <th>Fecha Solicitud</th>
                    <td>{{ date('d/m/Y H:i', strtotime($detalleVariacion->created_at)) }}</td>
                </tr>
                <tr>
                    <th>Variación</th>
                    <td>
                        @if ($detalleVariacion->detalle->count() > 0)
                            @foreach ($detalleVariacion->detalle as $item)
                                {{ date('d/m/Y', strtotime($item->fechaVariacion)) }}
                                <span class="text-danger">{{ $item->turnoActual->abrev }}</span>
                                <x-icon icon="arrow-right"/>
                                <span class="text-primary">{{ $item->turnoCambio->abrev }}</span>
                                <br>
                            @endforeach
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Justificante</th>
                    <td>
                        @if (!is_null($detalleVariacion->tipo))
                            <b>({{ $detalleVariacion->tipo?->descripcion }})</b><br>
                        @endif
                        {{ $detalleVariacion->justificante }}
                    </td>
                </tr>
                @if (!empty($detalleVariacion->observacion))
                    <tr>
                        <th>Observación</th>
                        <td>
                            {{ $detalleVariacion->observacion }}
                        </td>
                    </tr>
                @endif
            </table>
        </div>
        @slot('modalFooter')
        @endslot
    </x-modal>

    <x-modal :modalTitulo="$modalConfirmTitle" :modalId="$modalConfirmId" guardar="storeEstado">
        <x-form-text-area 
            lcol=''
            rows='4'
            label='' 
            model="observacion" 
            wire:model='observacion'/>

    </x-modal>
    
</x-content-body>

@push('scripts')
<script>
    const estados = {
        1: 'pendiente',
        2: 'aprobar como jefe',
        3: 'aprobar como RRHH',
        4: 'aprobar como Dirección',
        5: 'rechazar como jefe',
        6: 'rechazar como RRHH',
        7: 'rechazar como Dirección',
        8: 'anular'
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

</script>
@endpush