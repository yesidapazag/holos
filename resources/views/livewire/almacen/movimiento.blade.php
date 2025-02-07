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
                    {{-- <div class="row">
                        <div class="col-md-3">
                            <label class="form-label" for="inpSearch">Buscar Producto</label>
                            <input type="text" class="form-control form-control-sm" id="inpSearch" placeholder="Buscar..." 
                                wire:model.live.debounce.500ms="search"
                                >
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tipo producto</label>
                            <x-select :datas="$tipo" wire:model="idTipo" wire:change='updateFil'/>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Unidad Medida</label>
                            <x-select :datas="$unidadMedida" wire:model="idUnidadMedida" wire:change='updateFil'/>
                        </div>
                    </div> --}}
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
                                            <td>{{ $item->fecha }}</td>
                                            <td>{{ $item->getNumberStr() }}</td>
                                            @if ($type == 'S')
                                                <td>{{ $item->origen?->descripcion }}</td>
                                            @else
                                                <td>{{ $item->destino?->descripcion }}</td>    
                                            @endif
                                            <td>{{ $item->total }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    @if (is_null($item->deleted_at))
                                                        @if ($crud['editar'])
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-primary btn-sm waves-effect"
                                                                style="padding-top: 3px; padding-bottom: 3px;"
                                                                title="Editar"
                                                                wire:click='showModal({{ $item->id }})'
                                                            >
                                                                <x-icon icon="edit"/>
                                                            </button>
                                                        @endif
                                                        @if ($crud['eliminar'])
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-danger btn-sm waves-effect pt-0 pb-0" 
                                                                title="Eliminar"
                                                                onclick="confirmar({{ $item->id }})"
                                                            >
                                                                <x-icon icon="ban"/>
                                                            </button>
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
            <div class="col-sm-3">
                <label class="col-form-label pb-0 pt-0 ">Numero</label>
                <input type="text" value="{{ $movimiento->getNumberStr() }}" class="form-control form-control-sm text-end" disabled>
            </div>
            <div class="col-sm-3">
                <x-form-input type="date" label="Fecha" model="movimiento.fecha" wire:model="movimiento.fecha" lcol="0" disabled/>
            </div>
            <div class="col-sm-3">

            </div>
            <div class="col-sm-3">

            </div>
        </div>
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
        </div>
        <div class="row mb-1">
            <div class="col-sm-12">
                <x-form-input type="text" label="Observaciones" model="movimiento.observaciones" wire:model="movimiento.observaciones" lcol="0"/>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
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
</script>
@endpush