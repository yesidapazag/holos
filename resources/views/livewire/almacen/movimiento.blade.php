<x-content-body :title='$pageTitle'>
    @if ($crud['crear'])
        <x-slot name="buttons">
            <button class="btn btn-relief-primary" wire:click='showModal'>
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
                        {{-- <div class="col-md-3">
                            <label class="form-label" for="inpSearch">Buscar Producto</label>
                            <input type="text" class="form-control form-control-sm" id="inpSearch" placeholder="Buscar..." 
                                wire:model.live.debounce.500ms="search"
                                >
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tipo producto</label>
                            <x-select :datas="$tipo" wire:model="idTipo" wire:change='updateFil'/>
                        </div> --}}
                        <div class="col-sm-2">
                            <label class="form-label" for="filDate">Rango de fechas</label>
                            <div x-data="partAlpine($wire)">
                                <input type="text" id="filDate" class="form-control form-control-sm" name="daterange">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Almacen</label>
                            <x-select :datas="$type == 'E' ? $destinos : $origenes" wire:model.live="filAlmacenId"/>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Numero</th>
                                    @if ($type == 'S')
                                        <th>Origen</th>
                                    @else
                                        <th>Destino</th>
                                    @endif
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($movimientos->count())
                                    @foreach ($movimientos as $item)
                                        <tr @class(['text-decoration-line-through text-danger' => !is_null($item->deleted_at)])>
                                            <td>{{ date('d/m/Y', strtotime($item->fecha)) }}</td>
                                            <td>{{ $item->getNumberStr() }}</td>
                                            @if ($type == 'S')
                                                <td>{{ $item->origen?->descripcion }}</td>
                                            @else
                                                <td>{{ $item->destino?->descripcion }}</td>    
                                            @endif
                                            <td class="text-end">{{ $item->total }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <a
                                                        href="{{ route('almacen.movimiento.pdf', ['idMovimiento' => $item->id]) }}"
                                                        target="_blank"
                                                        class="btn btn-flat-info btn-sm waves-effect" 
                                                        title="Pdf"
                                                    >
                                                        <x-icon icon="file-pdf"/>
                                                    </a>
                                                    @if (is_null($item->deleted_at) && is_null($item->idOtm))
                                                        @if ($crud['editar'])
                                                            @if ($item->tipoMov == 'S' || ($item->tipoMov == 'E' && $item->count_exist == 0))
                                                                <button type="button" 
                                                                    class="btn btn-flat-primary btn-sm waves-effect"
                                                                    style="padding-top: 3px; padding-bottom: 3px;"
                                                                    title="Editar"
                                                                    wire:click='showModal({{ $item->id }})'
                                                                >
                                                                    <x-icon icon="edit"/>
                                                                </button>
                                                            @endif
                                                        @endif
                                                        @if ($crud['eliminar'])
                                                            @if ($item->tipoMov == 'S' || ($item->tipoMov == 'E' && $item->count_exist == 0))
                                                                <button type="button" 
                                                                    class="btn btn-flat-danger btn-sm waves-effect" 
                                                                    title="Eliminar"
                                                                    onclick="confirmar({{ $item->id }})"
                                                                >
                                                                    <x-icon icon="ban"/>
                                                                </button>
                                                            @endif
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5">
                                            No se encontraron registros
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $movimientos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal :modalTitulo="$modalTitle" tipo="modal-lg" guardar="store">
        <div class="row mb-1">
            <div class="col-sm-4">
                <fieldset @disabled(!is_null($movimiento->id))>
                    <x-form-select label="Tipo movimiento" 
                        :datas="$tiposMovimiento" 
                        model="movimiento.idTipoMovimiento" 
                        wire:model.live="movimiento.idTipoMovimiento"
                        lcol="0"
                    />
                </fieldset>
            </div>
            <div class="col-sm-4">
                <label class="col-form-label pb-0 pt-0 ">Numero</label>
                <input type="text" value="{{ $movimiento->getNumberStr() }}" class="form-control form-control-sm text-end" disabled>
            </div>
            <div class="col-sm-4">
                <x-form-input type="date" label="Fecha" model="movimiento.fecha" wire:model="movimiento.fecha" lcol="0" disabled/>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-sm-4">
                <fieldset @disabled($toggleOrigen)>
                    <x-form-select label="Origen" 
                        :datas="$origenes" 
                        model="movimiento.idAlmacenOrigen" 
                        wire:model="movimiento.idAlmacenOrigen" 
                        wire:change="changeAlmacenOrigen"
                        lcol="0"
                    />
                </fieldset>
            </div>
            <div class="col-sm-4">
                <fieldset @disabled($toggleDestino)>
                    <x-form-select label="Destino" 
                        :datas="$destinos" 
                        model="movimiento.idAlmacenDestino" 
                        wire:model.live="movimiento.idAlmacenDestino" 
                        lcol="0"
                    />
                </fieldset>
            </div>
            <div class="col-sm-4">
                <fieldset {{ $movimiento->idTipoMovimiento != 2 ? 'hidden' : '' }}>
                <label class="col-form-label pb-0 pt-0 " for="sEmpleado">Personal</label>
                <div x-data="select2" wire:ignore>
                    <select class="form-select form-select-sm select2-procedure" id="sEmpleado" 
                        x-init="initializeSelect2($el)"
                    >
                        <option></option>
                    </select>
                </div>
                <x-input-error for='movimiento.idEmpleado'/>
                </fieldset>
            </div>
        </div>
        <div class="row mb-1">
            <div class="col-sm-12">
                <x-form-input type="text" label="Observaciones" model="movimiento.observaciones" wire:model="movimiento.observaciones" lcol="0"/>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <div class="alert-body">
                            @foreach ($errors->get('*') as $key => $messages)
                                @if (Str::startsWith($key, 'detalles'))
                                    @foreach ($messages as $message)
                                        <span>{{ $message }}</span></br>
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>PRODUCTO</th>
                                {{-- <th>MARCA</th> --}}
                                {{-- <th>TIPO</th> --}}
                                {{-- <th style="width: 80px">U.M.</th> --}}
                                <th style="width: 80px">CANTIDAD</th>
                                <th style="width: 80px">PRECIO</th>
                                <th style="width: 70px">TOTAL</th>
                                <th style="width: 20px"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($detalles) == 0)
                                <tr>
                                    <td colspan="5">
                                        No se encontraron registros
                                    </td>
                                </tr>    
                            @endif
                            @foreach ($detalles as $index => $item)
                                <tr>
                                    <tr>
                                        <td>
                                            <div wire:ignore>
                                                <select class="form-select form-select-sm select2-procedure" 
                                                    wire:model.blur='detalles.{{$index}}.idProducto' 
                                                    id="selProd{{$index}}"
                                                >
                                                    <option></option>
                                                </select>
                                            </div>
                                        </td>
                                        {{-- <td>{{ $item['marca'] }}</td> --}}
                                        {{-- <td>{{ $item['tipo'] }}</td> --}}
                                        {{-- <td>{{ $item['unidadMedida'] }}</td> --}}
                                        <td>
                                            <input type="number" 
                                                class="form-control form-control-sm text-end rounded-0" 
                                                wire:model='detalles.{{$index}}.cantidad' 
                                                wire:change='updateRowProd({{ $index }})' 
                                                @disabled(empty($detalles[$index]['idProducto']))
                                            />
                                        </td>
                                        <td>
                                            <input type="number" 
                                                step=".5" 
                                                class="form-control form-control-sm text-end rounded-0" 
                                                wire:model='detalles.{{$index}}.precio' 
                                                wire:change='updateRowProd({{ $index }})' 
                                                @disabled(empty($detalles[$index]['idProducto']))
                                            />
                                        </td>
                                        <td class="text-end">{{ $item['total'] }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-flat-danger p-0" wire:click='removeItem({{ $index }})'>
                                                <x-icon icon="trash"/>
                                            </button>
                                        </td>
                                    </tr>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @php
                    $disabledAddButton = true;
                    if(($movimiento->tipoMov == 'E' && !empty($movimiento->idAlmacenDestino)) ||
                        ($movimiento->tipoMov == 'S' && !empty($movimiento->idAlmacenOrigen))
                    ){
                        $disabledAddButton = false;
                    }
                @endphp
                <button class="btn btn-sm btn-relief-success" 
                    wire:click="addItem" 
                    @disabled($disabledAddButton)
                >
                    <x-icon icon="plus"/>
                    Agregar item
                </button>
            </div>
        </div>
        
        {{-- <x-form-input type="text" label="Nombre" model="producto.descripcion" wire:model="producto.descripcion" /> --}}
        {{-- <x-form-input type="text" label="Marca" model="producto.marca" wire:model="producto.marca" />
        <x-form-select label="Tipo" :datas="$tipo" model="producto.idTipoProducto" wire:model="producto.idTipoProducto" />
        <x-form-select label="Unidad Medida" :datas="$unidadMedida" model="producto.idUnidadMedida" wire:model="producto.idUnidadMedida" />
        <x-form-input type="number" step='0.5' label="Precio" model="producto.precio" wire:model="producto.precio" /> --}}
    </x-modal>
</x-content-body>

@push('scripts')
<script>
    function confirmar(id = "") {
        Swal.fire({
            text: '¿Seguro que desea anular el movimiento?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Si, eliminar',
            cancelButtonText: 'Cancelar'

        }).then((result) => {
            if (result.isConfirmed) {
                @this.delete(id);
            }
        });
    }
    document.addEventListener('livewire:init', () => {
       Livewire.on('initSelect2itemsProducto', (event) => {
            setTimeout(() => {
                initSelect2Prod(event[0]);
            }, 10);
       });
       Livewire.on('selectedEmpleado', (event) => {
            setTimeout(() => {
                let data = event[0];
                var newOption = new Option(data.text, data.id, true, true);
                $('#sEmpleado').append(newOption).trigger('change');
            }, 10);
       });

    })
    function initSelect2Prod(datas){
        for(let i = 0; i < datas.length; i++){
            let selectItem = $('#selProd' + i);
            selectItem.select2({
                placeholder: 'Buscar producto',
                allowClear: false,
                containerCssClass: 'rounded-0 form-select-0',
                language: "es",
                dropdownParent: $('#modal-1 .modal-body'),
                ajax: {
                    url: "{{ route('producto.search') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term,
                            p: params.page,
                            t: @this.type,
                            a: @this.movimiento.idAlmacenOrigen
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
                    /* var $state = $(
                            `<span><b> ${data.text} </b></br>` +
                            `<b>Marca</b>: ${data.marca}</br>`+
                            `<b>Und Med</b>: ${data.unidadMedida}</br>`+
                            (data.saldo != null ? `<b>Saldo</b>: ${data.saldo}</br>` : '') +
                            '</span>'
                        ); */
                    var $state = $(
                        `<span><b> ${data.text} </b>` +(data.saldo != null ? ` - <b>Saldo:</b> ${data.saldo}` : '') +
                        '</span>'
                    );
                    return $state;
                },
            }).on("select2:select", function (e) {
                const data = e.params.data;
                @this.selectedProducto(data, i);
            });

            
            if(datas[i].idProducto != null && datas[i].idProducto != ''){
                var newOption = new Option('('+datas[i].codigo+') '+datas[i].nombre, datas[i].idProducto, true, true);
                selectItem.append(newOption).trigger('change');
            }
            if(datas[i].id != null){
                selectItem.prop('disabled', true);
            }
        }
    }
    document.addEventListener('alpine:initializing', () => {

        Alpine.data('select2', () => ({
            init(){
            },
            initializeSelect2(element){
                const alpineContext = this;
                $(element).select2({
                    placeholder: 'Buscar equipo',
                    allowClear: false,
                    containerCssClass: 'rounded-0 form-select-0',
                    language: "es",
                    dropdownParent: $('#modal-1 .modal-body'),
                    //minimumInputLength: 4,
                    ajax: {
                        url: "{{ route('empleado.search') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term,
                                p: params.page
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
                }).on("select2:select", function (e) {
                    const data = e.params.data
                    @this.selectedEmpleado(data.id);
                })
            },
        }));
        
        Alpine.data('partAlpine', (wire) => ({
            isLoading       : false,
            startDate       : '',
            endDate         : '',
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
    })
</script>
@endpush