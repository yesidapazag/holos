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
                        {{-- <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Codigo</th>
                                    <th>Descripción</th>
                                    <th>Marca</th>
                                    <th>Tipo</th>
                                    <th>U.M.</th>
                                    <th>Precio</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($productos->count())
                                    @foreach ($productos as $item)
                                        <tr>
                                            <td>{{ $item->codigo }}</td>
                                            <td>{{ $item->descripcion }}</td>
                                            <td>{{ $item->marca }}</td>
                                            <td>{{ $item->tipo?->descripcion }}</td>
                                            <td>{{ $item->unidadMedida?->descripcion }}</td>
                                            <td>{{ $item->precio }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    @if ($crud['editar'])
                                                        <button type="button" 
                                                            class="btn btn-icon btn-flat-primary btn-sm waves-effect" 
                                                            title="Editar"
                                                            wire:click='showModal({{ $item->id }})'
                                                        >
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </button>
                                                    @endif
                                                    @if ($crud['eliminar'])
                                                        <button type="button" 
                                                            class="btn btn-icon btn-flat-danger btn-sm waves-effect" 
                                                            title="Eliminar"
                                                            onclick="confirmar({{ $item->id }})"
                                                        >
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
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
                        {{ $productos->links() }} --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal :modalTitulo="$modalTitle" tipo="modal-lg" guardar="store">
        <div class="row mb-1">
            <div class="col-sm-3">
                <x-form-input type="text" label="Numero" model="movimiento.numero" wire:model="movimiento.numero" lcol="0"/>
            </div>
            <div class="col-sm-3">
                <x-form-input type="date" label="Fecha" model="movimiento.fecha" wire:model="movimiento.fecha" lcol="0"/>
            </div>
            <div class="col-sm-3">

            </div>
            <div class="col-sm-3">

            </div>
        </div>
        <div class="row mb-1">
            <div class="col-sm-4">
                <x-form-select label="Tipo movimiento" 
                    :datas="$tiposMovimiento" 
                    model="movimiento.idTipoMovimiento" 
                    wire:model.live="movimiento.idTipoMovimiento" 
                    lcol="0"
                />
            </div>
            <div class="col-sm-4">
                <fieldset @disabled($toggleOrigen)>
                    <x-form-select label="Origen" 
                        :datas="$origenes" 
                        model="movimiento.idAlmacenOrigen" 
                        wire:model="movimiento.idAlmacenOrigen" 
                        lcol="0"
                    />
                </fieldset>
            </div>
            <div class="col-sm-4">
                <fieldset @disabled($toggleDestino)>
                    <x-form-select label="Destino" 
                        :datas="$destinos" 
                        model="movimiento.idAlmacenDestino" 
                        wire:model="movimiento.idAlmacenDestino" 
                        lcol="0"
                    />
                </fieldset>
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
                                <th>TIPO</th>
                                <th>U.M.</th>
                                <th>CANTIDAD</th>
                                <th>PRECIO</th>
                                <th>TOTAL</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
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
                                        <td>{{ $item['tipo'] }}</td>
                                        <td>{{ $item['unidadMedida'] }}</td>
                                        <td>{{ $item['cantidad'] }}</td>
                                        <td>{{ $item['precio'] }}</td>
                                        <td>{{ $item['total'] }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-flat-danger">
                                                <x-icon icon="trash"/>
                                            </button>
                                        </td>
                                    </tr>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button class="btn btn-sm btn-relief-success" wire:click="addItem">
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
            text: '¿Seguro que desea eliminar el producto?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Si, eliminar',
            cancelButtonText: 'Cancelar'

        }).then((result) => {
            if (result.isConfirmed) {
                @this.eliminar(id);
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
                //containerCssClass: 'rounded-0',
                language: "es",
                dropdownParent: $('#modal-1 .modal-body'),
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('producto.search') }}",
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
                            `<span><b> ${data.text} </b></br>` +
                            '<b>Marca</b>: ' + data.marca + '</br>'+
                            '<b>Und Med</b>:  ' + data.unidadMedida + '</br>'+
                            '<b>Tipo</b>:  ' + data.tipo + '</br>'+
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