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
                            <label class="form-label" for="basicInput">Buscar Equipo</label>
                            <input type="text" class="form-control form-control-sm" id="basicInput" placeholder="Buscar..." wire:model.live.debounce.500ms="search">
                        </div>
                        @if($esAdmin || $esJefeDepartamento)
                        <div class="col-md-3">
                            <label class="form-label">Servicio</label>
                            <x-select :datas="$servicios" wire:model.live="filServicioId"/>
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
                                    <th>Equipo</th>
                                    <th>Marca</th>
                                    {{-- <th>Modelo</th> --}}
                                    <th>Serie</th>
                                    {{-- <th>Ubicación</th> --}}
                                    <th>Codigo Patrimonial</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($equipos->count() > 0)
                                    @foreach ($equipos as $item)
                                        <tr>
                                            <td>{{ $item->servicio?->descripcion }}</td>
                                            <td>{{ $item->denominacion }}</td>
                                            <td>{{ $item->marca }}</td>
                                            {{-- <td>{{ $item->modelo }}</td> --}}
                                            <td>{{ $item->serie }}</td>
                                            {{-- <td>{{ $item->ubicFisica }}</td> --}}
                                            <td>{{ $item->codPatrimonial }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    @if ($crud['editar'])
                                                        <button type="button" 
                                                            class="btn btn-icon btn-flat-success waves-effect" 
                                                            title="Editar"
                                                            wire:click='showModal({{ $item->id }})'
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
                                @else
                                    <tr>
                                        <td colspan="6">No se encontraron datos</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $equipos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal :modalTitulo="$modaltitle" guardar="store">
        <x-form-input type="text" label="Nombre" model="equipo.denominacion" wire:model="equipo.denominacion" />
        <x-form-input type="text" label="Marca" model="equipo.marca" wire:model="equipo.marca" />
        <x-form-input type="text" label="Modelo" model="equipo.modelo" wire:model="equipo.modelo" />
        <x-form-input type="text" label="Serie" model="equipo.serie" wire:model="equipo.serie" />
        <x-form-input type="text" label="Cod. Patrimonial" model="equipo.codPatrimonial" wire:model="equipo.codPatrimonial" />
        <x-form-input type="text" label="Ubicación" model="equipo.ubicFisica" wire:model="equipo.ubicFisica" />
        <x-form-select label="UPS" :datas="$ups" model="equipo.idUps" wire:model="equipo.idUps" />

        @if ($esAdmin)
            <x-form-select label="Servicio" :datas="$servicios" model="equipo.idServicio" wire:model.live="equipo.idServicio" />
        @endif
        <x-form-select label="Sistema (OTM)" :datas="$sistemas" model="equipo.idSistema" wire:model="equipo.idSistema" />

        {{-- <x-form-select label="Tipo Equipo" :datas="$tiposEquipo" model="equipo.idTipoEquipo" wire:model="equipo.idTipoEquipo" />
        <x-form-select label="Ambiente" :datas="$ambientes" model="equipo.idAmbiente" wire:model="equipo.idAmbiente" />
        <x-form-select label="Sector" :datas="$sectores" model="equipo.idSector" wire:model="equipo.idSector" /> --}}
        
        <x-form-select label="Piso" :datas="$pisos" model="equipo.idPiso" wire:model="equipo.idPiso" />
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" id="inlineCheckbox1" wire:model.live="equipo.esActivo">
            <label class="form-check-label" for="inlineCheckbox1">Equipo Activo</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" id="inlineCheckbox2" wire:model.live="equipo.esProyecto">
            <label class="form-check-label" for="inlineCheckbox2">Equipo de Proyecto</label>
        </div>
    </x-modal>
</x-content-body>

@push('scripts')
<script>
    /* window.addEventListener('delayServicioId', event => {
        @this.set('empleado.servicioId', '');
        setTimeout(() => {
            @this.set('empleado.servicioId', event.detail.servicioId);
        }, 100);
    }) */
    function confirmar(id = "") {
        Swal.fire({
            text: '¿Seguro que desea eliminar?',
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