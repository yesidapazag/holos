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
                        <div class="col-md-3">
                            <label class="form-label" for="inpSearch">Buscar Producto</label>
                            <input type="text" class="form-control form-control-sm" id="inpSearch" placeholder="Buscar..." 
                                wire:model.live.debounce.500ms="search"
                                >
                        </div>
                        {{-- <div class="col-md-3">
                            <label class="form-label">Tipo producto</label>
                            <x-select :datas="$tipo" wire:model="idTipo" wire:change='updateFil'/>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Unidad Medida</label>
                            <x-select :datas="$unidadMedida" wire:model="idUnidadMedida" wire:change='updateFil'/>
                        </div> --}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Codigo Producto</th>
                                    <th>Producto</th>
                                    <th>Unidad Origen</th>
                                    <th>Unidad Destino</th>
                                    <th>Factor</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($conversiones->count())
                                    @foreach ($conversiones as $item)
                                        <tr>
                                            <td>{{ $item->producto->codigo }}</td>
                                            <td>{{ $item->producto->descripcion }}</td>
                                            <td>{{ $item->unidadOrigen->nombreCompleto() }}</td>
                                            <td>{{ $item->unidadDestino->nombreCompleto() }}</td>
                                            <td>{{ format_decimales($item->factor) }}</td>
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
                                        <td colspan="6">
                                            No se encontraron registros
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $conversiones->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal :modalTitulo="$modalTitle" guardar="store">
        <div class="row mb-1">
            <label class="col-form-label pb-0 pt-0 col-sm-4 col-form-label" for="sProducto">Producto</label>
            <div class="col-sm-8">
                <div x-data="select2" wire:ignore>
                    <select class="form-select form-select-sm select2-procedure" id="sProducto" 
                        x-init="initializeSelect2($el)"
                    >
                        <option></option>
                    </select>
                </div>
                <x-input-error for='conversion.idProducto'/>
            </div>
        </div>
        <x-form-select label="Unidad Origen" :datas="$unidadesMedida" model="conversion.idUnidadOrigen" wire:model="conversion.idUnidadOrigen" />
        
        <x-form-select label="Unidad Destino" :datas="$unidadesMedida" model="conversion.idUnidadDestino" wire:model="conversion.idUnidadDestino" disabled/>
        <x-form-input type="number" step='0.5' label="Factor de conversión" model="conversion.factor" wire:model="conversion.factor" />
        <small class="text-info">* el factor de conversion es una multiplicación para llegar de la unidad origen a la unidad destino</small>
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
    document.addEventListener('alpine:initializing', () => {
        
        Alpine.data('select2', () => ({
            init(){
            },
            initializeSelect2(element){
                const alpineContext = this;
                $(element).select2({
                    placeholder: 'Buscar producto',
                    allowClear: false,
                    //containerCssClass: 'rounded-0',
                    language: "es",
                    dropdownParent: $('#modal-1 .modal-body'),
                    //minimumInputLength: 4,
                    ajax: {
                        url: "{{ route('producto.search') }}",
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
                    @this.selectedProducto(data);
                })
            },
        }));
    })
    document.addEventListener('livewire:init', () => {
        Livewire.on('selectedEquipo', (event) => {
            setTimeout(() => {
                let data = event[0];
                var newOption = new Option(`(${data.codigo}) ${data.descripcion}`, data.id, true, true);
                $('#sProducto').append(newOption).trigger('change');
            }, 10);
       });
    })
</script>
@endpush