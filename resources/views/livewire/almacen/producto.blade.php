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
                        <div class="col-md-3">
                            <label class="form-label">Tipo producto</label>
                            <x-select :datas="$tipo" wire:model="idTipo" wire:change='updateFil'/>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Unidad Medida</label>
                            <x-select :datas="$unidadMedida" wire:model="idUnidadMedida" wire:change='updateFil'/>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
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
                        {{ $productos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal :modalTitulo="$modalTitle" guardar="store">
        <x-form-input type="text" label="Código" model="producto.codigo" wire:model="producto.codigo" />
        <x-form-input type="text" label="Nombre" model="producto.descripcion" wire:model="producto.descripcion" />
        <x-form-input type="text" label="Marca" model="producto.marca" wire:model="producto.marca" />
        <x-form-select label="Tipo" :datas="$tipo" model="producto.idTipoProducto" wire:model="producto.idTipoProducto" />
        <fieldset {{ !empty($producto->id) ? 'disabled' : '' }}>
            <x-form-select label="Unidad Medida" :datas="$unidadMedida" model="producto.idUnidadMedida" wire:model="producto.idUnidadMedida" />
        </fieldset>
        <x-form-input type="number" step='0.5' label="Precio" model="producto.precio" wire:model="producto.precio" />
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
</script>
@endpush