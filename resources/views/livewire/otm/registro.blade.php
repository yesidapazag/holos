<x-content-body :title='$title'>
    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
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
                        <li class="nav-item">
                            <a class="nav-link" id="tab-adicionales" data-bs-toggle="tab" href="#adicionales" role="tab" 
                                aria-controls="adicionales" aria-selected="false">
                                Adicionales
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
                                                    <label class="col-form-label" for="iNumero">Número</label>
                                                    <input type="text" readonly class="form-control form-control-sm" id="iNumero" value="{{ str_pad($otm->numero, 6, '0', STR_PAD_LEFT) }}">
                                                </div>
                                                <div class="col-sm-6">
                                                    <x-form-input label="Fecha" lcol="0" type="date" model="otm.fecha" wire:model="otm.fecha" />
                                                </div>
                                            </div>
                                            <div class="row mb-1">
                                                
                                                <div class="col-sm-12">
                                                    <label class="col-form-label" for="iUbicFisica">Ubicacion Física</label>
                                                    <input type="text" class="form-control form-control-sm" id="iUbicFisica" value="{{ $otm->ubicFisica }}" @readonly(true)>
                                                </div>
                                            </div>
                                            <div class="row mb-1">
                                                <div class="col-sm-12">
                                                    <label class="col-form-label" for="sEquipo">Equipo</label>
                                                    <div x-data="select2" wire:ignore>
                                                        <select class="form-select form-select-sm select2-procedure" id="sEquipo" 
                                                            x-init="initializeSelect2($el)"
                                                        >
                                                            <option></option>
                                                        </select>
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
                                                    <label class="col-form-label" for="fFechaSolicitud">Fecha Solicitud</label>
                                                    <input type='datetime-local' value="{{ $otm->fechaSolicita }}" class="form-control form-control-sm" id="fFechaSolicitud" disabled>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label class="col-form-label" for="fFechaRecepcion">Fecha Recepción</label>
                                                    <input type='datetime-local' value="{{ $otm->fechaRecepciona }}" class="form-control form-control-sm" id="fFechaRecepcion" disabled>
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
                                                    <label class="col-form-label" for="iNumero">Partida a afectar</label>
                                                    <input type="number" class="form-control form-control-sm" id="iNumero">
                                                </div> --}}
                                            </div>
                                            <div class="row mb-1">
                                                <div class="col-sm-6">
                                                    <x-form-input label="Garantía del servicio" lcol="0" type="text" model="otm.garantia" wire:model="otm.garantia" />
                                                </div>
                                                <div class="col-sm-6">
                                                    <x-form-input 
                                                        label="Costo del servicio" 
                                                        class="text-end" 
                                                        lcol="0" 
                                                        type="number" 
                                                        model="otm.costoTotal" 
                                                        wire:model="otm.costoTotal" 
                                                        readonly />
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
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th rowspan="2"></th>
                                            <th rowspan="2" class="col-sm-4">Encargado del mantenimiento</th>
                                            <th colspan="2">Hr/Hombre</th>
                                            <th rowspan="2">Valor Hr/Hombre</th>
                                            <th rowspan="2">Costo M.O.</th>
                                            <th style="width: 30px" rowspan="2"></th>
                                        </tr>
                                        <tr>
                                            <th>horas</th>
                                            <th>minutos</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($itemsManoObra) > 0)
                                            @foreach ($itemsManoObra as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        <div wire:ignore>
                                                            <select class="form-select form-select-sm select2-procedure" wire:model.blur='itemsManoObra.{{$index}}.idPersonal' id="sel{{$index}}">
                                                                <option></option>
                                                                @foreach ($empleados as $emp)
                                                                    <option value="{{ $emp['id'] }}">{{ $emp['text'] }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="number" min="0" class="form-control form-control-sm text-end" 
                                                            wire:change='updateRowMo({{ $index }})' 
                                                            wire:model='itemsManoObra.{{$index}}.horas'
                                                            @disabled(empty($itemsManoObra[$index]['idPersonal']))
                                                            >
                                                    </td>
                                                    <td>
                                                        <select class="form-select form-select-sm" 
                                                            wire:model='itemsManoObra.{{$index}}.minutos' 
                                                            wire:change='updateRowMo({{ $index }})'
                                                            @disabled(empty($itemsManoObra[$index]['idPersonal']))
                                                        >
                                                            <option value="0">0</option>
                                                            <option value="5">5</option>
                                                            <option value="10">10</option>
                                                            <option value="15">15</option>
                                                            <option value="20">20</option>
                                                            <option value="25">25</option>
                                                            <option value="30">30</option>
                                                            <option value="35">35</option>
                                                            <option value="40">40</option>
                                                            <option value="45">45</option>
                                                            <option value="50">50</option>
                                                            <option value="55">55</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.5" class="form-control form-control-sm text-end" wire:model='itemsManoObra.{{$index}}.costoHora' 
                                                        wire:change='updateRowMo({{ $index }})' disabled>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.5" class="form-control form-control-sm text-end" wire:model='itemsManoObra.{{$index}}.total' disabled>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-icon btn-flat-danger btn-sm" wire:click='deleteItemManoObra({{ $index }})'>
                                                            <x-icon icon="trash"/>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5">No se encontraron datos</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <th class="text-end" colspan="5">Total S/</th>
                                            <th class="text-end">{{ price($otm->costoManoObra, 4) }}</th>
                                        </tr>
                                    </tbody>
                                </table>
                                <button  class="btn btn-relief-dark btn-sm mb-1" wire:click='addItemManoObra'>
                                    <x-icon icon="plus" />
                                    agregar
                                </button>
                            </div>
                        </div>
                        <div class="tab-pane" id="trabajo-realizado" role="tabpanel" aria-labelledby="tab-trabajo-realizado" wire:ignore.self>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th style="width: 30px"></th>
                                            <th>DESCRIPCION DEL TRABAJO REALIZADO</th>
                                            <th style="width: 30px"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($itemsTrabajo) > 0)
                                            @foreach ($itemsTrabajo as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        <input type="text" class="form-control form-control-sm" wire:model='itemsTrabajo.{{$index}}.descripcion'
                                                            placeholder="Descripcion del trabajo realizado">
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-icon btn-flat-danger btn-sm" wire:click='deleteItemTrabajo({{ $index }})'>
                                                            <x-icon icon="trash"/>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="2">no se encontraron datos para mostrar</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                <button  class="btn btn-relief-dark btn-sm mb-1" wire:click='addItemTrabajo'>
                                    <x-icon icon="plus" />
                                    agregar
                                </button>
                            </div>
                        </div>
                        <div class="tab-pane" id="repuestos-materiales" role="tabpanel" aria-labelledby="tab-repuestos-materiales" wire:ignore.self>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th style="width: 500px">DESCRIPCION DEL BIEN</th>
                                            <th>TIPO</th>
                                            {{-- <th>MARCA</th> --}}
                                            <th>U.M.</th>
                                            <th style="width: 100px">CANT</th>
                                            <th style="width: 100px">C/U. S/</th>
                                            <th style="width: 150px">COSTO PARCIAL</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($itemsProducto) > 0)
                                            @foreach ($itemsProducto as $index => $item)
                                                <tr>
                                                    <td>{{ ($index + 1) }}</td>
                                                    <td>
                                                        <div wire:ignore>
                                                            <select class="form-select form-select-sm select2-procedure" 
                                                                wire:model.blur='itemsProducto.{{$index}}.idProducto' 
                                                                id="selProd{{$index}}"
                                                            >
                                                                <option></option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                    {{-- <td>
                                                        <input type="text" min="0" class="form-control form-control-sm"
                                                            wire:model='itemsProducto.{{$index}}.productoNombre'
                                                        />
                                                    </td> --}}
                                                    <td>
                                                        <select class="form-select form-select-sm" 
                                                            wire:model.blur='itemsProducto.{{$index}}.idTipoProducto'
                                                            @disabled(empty($itemsProducto[$index]['idProducto']))
                                                            disabled
                                                        >
                                                            <option>- seleccione -</option>
                                                            @foreach ($tiposProducto as $idt => $tipo)
                                                                <option value="{{ $idt }}">{{ $tipo }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    {{-- <td>
                                                        <input type="text" min="0" class="form-control form-control-sm"
                                                            wire:model='itemsProducto.{{$index}}.marca'
                                                            @disabled(empty($itemsProducto[$index]['idProducto']))
                                                            disabled
                                                        />
                                                    </td> --}}
                                                    <td>
                                                        <select class="form-select form-select-sm" 
                                                            wire:model.live='itemsProducto.{{$index}}.idUndMed'
                                                            wire:change='updateRowProd({{ $index }})'
                                                            {{-- @disabled(empty($itemsProducto[$index]['idProducto'])) --}}
                                                            disabled
                                                        >
                                                            <option value="">- seleccione -</option>
                                                            @foreach ($unidadMedida as $idx => $und)
                                                                <option 
                                                                    class="{{ (!in_array($idx, $itemsProducto[$index]['tiposUnidad'])? 'hidden' : '') }}" 
                                                                    {{ (!in_array($idx, $itemsProducto[$index]['tiposUnidad'])? 'disabled' : '') }}
                                                                    value="{{ $idx }}">{{ $und }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="number" min="0" class="form-control form-control-sm text-end" 
                                                            wire:change='updateRowProd({{ $index }})'
                                                            wire:model='itemsProducto.{{$index}}.cantidad'
                                                            @disabled(empty($itemsProducto[$index]['idProducto']) || empty($itemsProducto[$index]['idUndMed']))
                                                        />
                                                    </td>
                                                    <td>
                                                        <input type="text" min="0" class="form-control form-control-sm text-end" 
                                                            wire:change='updateRowProd({{ $index }})' 
                                                            wire:model='itemsProducto.{{$index}}.precio'
                                                            value='{{ price($itemsProducto[$index]['precio'],4) }}'
                                                            disabled
                                                            >
                                                    </td>
                                                    <td>
                                                        <input type="text" min="0" class="form-control form-control-sm text-end" 
                                                            value='{{ price($itemsProducto[$index]['total'],4) }}'
                                                            disabled
                                                        />
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-icon btn-flat-danger btn-sm" wire:click='deleteItemProducto({{ $index }})'>
                                                            <x-icon icon="trash"/>
                                                        </button>
                                                    </td>
                                                </tr>

                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="8">No se encontraron datos para mostrar</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <th class="text-end" colspan="7">Total S/</th>
                                            <th class="text-end">{{ price($otm->costoMateriales,4) }}</th>
                                        </tr>
                                    </tbody>
                                </table>
                                <button  class="btn btn-relief-dark btn-sm mb-1" wire:click='addItemProducto'>
                                    <x-icon icon="plus" />
                                    agregar
                                </button>
                            </div>
                        </div>
                        <div class="tab-pane" id="adicionales" role="tabpanel" aria-labelledby="tab-adicionales" wire:ignore.self>
                            <div class="row">
                                <div class="col-sm-4">
                                    <x-form-text-area label="Otros gastoss (detallar)"
                                        lcol="0"
                                        rows="4"
                                        model="otm.detalleOtrosCostos"
                                        wire:model="otm.detalleOtrosCostos"
                                    />
                                                        
                                </div>
                                <div class="col-sm-2">
                                    <x-form-input label="Monto otros gastos" 
                                        lcol="0" 
                                        class="text-end"
                                        type="number" 
                                        model="otm.costoOtros" 
                                        wire:model="otm.costoOtros" 
                                        wire:change="updateTotal"
                                    />
                                </div>
                                <div class="col-sm-4">
                                    <x-form-text-area label="Observaciones"
                                        lcol="0"
                                        rows="4"
                                        model="otm.observaciones"
                                        wire:model="otm.observaciones"
                                    />
                                                        
                                </div>
                                <div class="col-sm-2 pt-1">
                                    <div class="form-check form-check-inline mt-2">
                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" wire:model="otm.esFinalizado">
                                        <label class="form-check-label" for="inlineCheckbox1">Trabajo terminado</label>
                                    </div>          
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 text-end">
                            <button class="btn btn-relief-primary" wire:click='store'>
                                <span wire:loading wire:target="store" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <x-icon icon='save'/>
                                Guardar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-content-body>
@push('scripts')
<script>
    document.addEventListener('alpine:initializing', () => {
        
        Alpine.data('select2', () => ({
            init(){
            },
            initializeSelect2(element){
                const alpineContext = this;
                $(element).select2({
                    placeholder: 'Buscar equipo',
                    allowClear: false,
                    //containerCssClass: 'rounded-0',
                    language: "es",
                    //dropdownParent: $('#mdl-otm .modal-body'),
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
                                `<span>${data.denominacion}</br>`+
                                `<b>Marca</b>: ${data.marca}</br>`+
                                `<b>Modelo</b>: ${data.modelo}</br>`+
                                `<b>Serie</b>: ${data.serie}</br>`+
                                `<b>Codigo patrimonial</b>: ${data.codPatrimonial}</br>`+
                                `<b>Ubicación</b>: ${data.ubicacion}</br>`+
                                /* '<b>Tipo Equipo</b>:  ' + data.tipoEquipo + '</br>'+ */
                                `</span>`
                            );
                        return $state;
                    }
                }).on("select2:select", function (e) {
                    const data = e.params.data
                    @this.selectedEquipo(data.id, data.ubicacion);
                })
            },
        }));
    })
    document.addEventListener('livewire:init', () => {
        Livewire.on('initSelect2itemsManoObra', (event) => {
            setTimeout(() => {
                for (let i = 0; i < event[0]; i++) {
                    initSelect2(i);
                }
            }, 10);
       });

       Livewire.on('initSelect2itemsProducto', (event) => {
            setTimeout(() => {
                initSelect2Prod(event[0]);
            }, 10);
       });

       Livewire.on('selectedEquipo', (event) => {
            setTimeout(() => {
                let data = event[0];
                var newOption = new Option(data.codPatrimonial+' | '+data.denominacion, data.id, true, true);
                $('#sEquipo').append(newOption).trigger('change');
            }, 10);
       });

    })

    
    function initSelect2(index){
        $('#sel' + index).select2({
            placeholder: 'Buscar personal',
            allowClear: false,
            //containerCssClass: 'rounded-0',
            language: "es",
            //dropdownParent: $('#mdl-otm .modal-body'),
            //minimumInputLength: 4,
            escapeMarkup: function (markup) {
                return markup;
            },
        }).on("select2:select", function (e) {
            const data = e.params.data
            @this.selectedEmpleado(data.id, index);
        })
    }

    function initSelect2Prod(datas){
        for(let i = 0; i < datas.length; i++){
            let selectItem = $('#selProd' + i);
            selectItem.select2({
                placeholder: 'Buscar producto',
                allowClear: false,
                //containerCssClass: 'rounded-0',
                language: "es",
                //dropdownParent: $('#mdl-otm .modal-body'),
                minimumInputLength: 0,
                ajax: {
                    url: "{{ route('producto.buscar') }}",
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
                templateResult: function(data){
                    if (!data.id) { return data.text; }
                    
                    var $state = $(
                            /* `<table class="table table-bordered table-sm mb-0">
                                <tr>
                                    <th colspan="2">${data.text}</th>
                                </tr>
                                <tr>
                                    <td><b>Tipo:</b> ${data.tipo}</td>
                                    <td><b>Marca:</b> ${data.marca}</td>
                                </tr>
                                <tr>
                                    <td><b>Und. Med.:</b> ${data.unidadMedida}</td>
                                    <td><b>Saldo:</b> ${data.saldo}</td>
                                </tr>
                            </table>`+ */
                            `<span><b> ${data.text} </b></br>` +
                            '<b>Marca</b>: ' + data.marca + '</br>'+
                            '<b>Tipo</b>:  ' + data.tipo + '</br>'+
                            '<b>Und Med</b>:  ' + data.unidadMedida + '</br>'+
                            `<b>Saldo</b>: ${data.saldo}</br>`+
                            '</span>'
                        );
                    return $state;
                },
            }).on("select2:select", function (e) {
                const data = e.params.data;
                @this.selectedProducto(data, i);
            });

            
            if(datas[i].idProducto != null){
                var newOption = new Option('('+datas[i].codigo+') '+datas[i].nombre, datas[i].idProducto, true, true);
                selectItem.append(newOption).trigger('change');
            }
        }
    }
</script>
@endpush

    