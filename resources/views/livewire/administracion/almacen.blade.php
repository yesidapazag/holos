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
                            <label class="form-label" for="inpSearch">Buscar Almacen</label>
                            <input type="text" class="form-control form-control-sm" id="inpSearch" placeholder="Buscar..." 
                                wire:model.live.debounce.500ms="search"
                                >
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Descripción</th>
                                    {{-- <th>Servicio</th> --}}
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($almacenes->count())
                                    @foreach ($almacenes as $item)
                                        <tr @class(['text-danger' => (!$item->esActivo)])>
                                            <td>{{ $item->descripcion }}</td>
                                            {{-- <td>{{ $item->servicio?->descripcion }}</td> --}}
                                            <td>
                                                @if ($item->esActivo == 1)
                                                    <span class="badge rounded-pill badge-light-success me-1">Activo</span>    
                                                @else
                                                    <span class="badge rounded-pill badge-light-dark me-1">Inactivo</span>
                                                @endif
                                                
                                            </td>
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
                                        <td colspan="2">
                                            No se encontraron registros
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $almacenes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal :modalTitulo="$modalTitle" guardar="store">

        <x-form-input type="text" label="Nombre" model="almacen.descripcion" wire:model="almacen.descripcion" />
        {{-- <x-form-select label="Servicio" :datas="$servicios" model="almacen.idServicio" wire:model="almacen.idServicio" /> --}}

        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" id="inlineCheckbox1" wire:model.live="almacen.esActivo">
            <label class="form-check-label" for="inlineCheckbox1">Almacen activo</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" id="inlineCheckbox2" wire:model.live="almacen.saldos">
            <label class="form-check-label" for="inlineCheckbox2">Controla Stock</label>
        </div>
    </x-modal>
</x-content-body>

@push('scripts')
<script>
    function confirmar(id = "") {
        Swal.fire({
            text: '¿Seguro que desea eliminar el almacen?',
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