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
                            <label class="form-label" for="basicInput">Buscar ups</label>
                            <input type="text" class="form-control form-control-sm" id="basicInput" placeholder="Buscar..." wire:model.live.debounce.500ms="search">
                        </div>
                        @if ($user->hasRole('Administrador'))
                            <div class="col-md-3">
                                <label class="form-label" for="basicInput">Servicio</label>
                                <x-select :datas="$servicios" wire:model.live="idServicio"/>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Servicio</th>
                                    <th>Sistema</th>
                                    <th>Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sistemas as $item)
                                    <tr>
                                        <td>{{ $item->servicio->descripcion }}</td>
                                        <td>{{ $item->descripcion }}</td>
                                        <td>
                                            <div class="btn-group">
                                                @if ($crud['editar'])
                                                    <button type="button" 
                                                        class="btn btn-icon btn-flat-success waves-effect" 
                                                        title="Editar"
                                                        wire:click='muestraModal({{ $item->id }})'
                                                    >
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                @endif
                                                @if ($crud['eliminar'])
                                                    <button type="button" 
                                                        class="btn btn-icon btn-flat-danger waves-effect" 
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
                            </tbody>
                        </table>
                        {{ $sistemas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal :modalTitulo="$tituloModal">
        <x-form-input label='Descripción' model="sistema.descripcion" wire:model='sistema.descripcion'/>
        @if ($user->hasRole('Administrador'))
            <x-form-select :datas="$servicios" label='Servicio' model="sistema.idServicio" wire:model='sistema.idServicio'/>
        @endif
    </x-modal>

</x-content-body>

@push('scripts')
<script>
    function confirmar(id = "") {
        Swal.fire({
            title: 'Eliminar',
            text: '¿Seguro que desea eliminar?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Si, eliminar',
            cancelButtonText: 'Cancelar',
            customClass: {
                confirmButton: 'btn btn-primary',
                cancelButton: 'btn btn-outline-danger ml-1'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                @this.eliminar(id);
            }
        });
    }
</script>
@endpush