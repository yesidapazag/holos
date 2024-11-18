<x-content-body :title='$pageTitle'>
    @if ($crud['crear'])
        <x-slot name="buttons">
            <div class="btn-group">
                <button type="button" class="btn btn-relief-primary waves-effec" wire:click='showModal'>
                    <i class="fa-solid fa-plus"></i>
                    Registrar Actividad
                </button>
                @if ($tickets->count() > 0)
                    <button type="button" class="btn btn-relief-primary dropdown-toggle dropdown-toggle-split waves-effect" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                        <x-icon icon="angle-down"/>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" style="">
                        @foreach ($tickets as $item)
                            <a class="dropdown-item" href="#" wire:click="showModalTicket({{ $item->id }})">
                                {{ str_pad($item->numero, 6, '0', STR_PAD_LEFT) }}
                                {{ $item->equipo }}
                            </a>    
                        @endforeach
                    </div>
                @endif
            </div>
        </x-slot>
        {{-- @if ($tickets->count() > 0)
            <x-slot name="buttons">
                <div class="btn-group dropstart">
                    <button type="button" class="btn btn-relief-primary dropdown-toggle waves-effect" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-plus"></i>
                        Registrar actividad
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" style="">
                        @foreach ($tickets as $item)
                            <a class="dropdown-item" href="#" wire:click="showModalTicket({{ $item->id }})">
                                {{ str_pad($item->numero, 6, '0', STR_PAD_LEFT) }}
                                {{ $item->equipo }}
                            </a>    
                        @endforeach
                    </div>
                </div>
            </x-slot>
        @else
            <x-slot name="buttons">
                <button class="btn btn-relief-primary" wire:click='showModal'>
                    <i class="fa-solid fa-plus"></i>
                    Registrar
                </button>
            </x-slot>
        @endif --}}
    @endif

    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Inicio</th>
                                    <th>Fin</th>
                                    <th>Ticket</th>
                                    <th>Nombres</th>
                                    <th>Detalle</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($actividades->count() > 0)
                                    @foreach ($actividades as $item)
                                        <tr>
                                            <td>{{ $item->inicio() }}</td>
                                            <td>{{ $item->fin() }}</td>
                                            <td>{{ $item->ticket?->strNumero() }}</td>
                                            <td>{{ $item->personal->nombreCompleto() }}</td>
                                            <td>{{ $item->detalleActividad }}</td>
                                            
                                            <td>
                                                <div class="btn-group">
                                                    @if ($item->idRegistra == $user->id && is_null($item->idRecepciona))
                                                        @if ($crud['editar'])
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-primary waves-effect" 
                                                                title="Editar"
                                                                wire:click='showModal({{ $item->id }})'
                                                            >
                                                                <x-icon icon="pen-to-square"/>
                                                            </button>
                                                        @endif
                                                        @if ($crud['eliminar'])
                                                            <button type="button" 
                                                                class="btn btn-icon btn-flat-danger waves-effect" 
                                                                title="Eliminar"
                                                                onclick="confirmarAnular({{ $item->id }})"
                                                            >
                                                                <x-icon icon="trash"/>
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
                        {{ $actividades->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal :modalTitulo="$modalTitle" {{-- tipo="modal-xl" --}}>
        @if (!is_null($ticket->id))
            <table class='table table-sm table-bordered'>
                <tbody>
                    <tr class="table-success text-center">
                        <th colspan="4">Detalle de ticket asignado</th>
                    </tr>
                    <tr class="table-success">
                        <th>Nro Ticket</th>
                        <td>{{ str_pad($ticket->numero, 6, '0', STR_PAD_LEFT) }}</td>
                        <th>Equipo</th>
                        <td>{{ $ticket->equipo }}</td>
                    </tr>
                    <tr class="table-success">
                        <th>Problema</th>
                        <td colspan="3">{{ $ticket->detalleProblema }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
        <x-form-input 
            lcol='3'
            type='datetime-local'
            label='Fecha Inicio' 
            model="actividad.inicio" 
            wire:model.live='actividad.inicio'/>

        <x-form-input 
            lcol='3'
            type='datetime-local'
            label='Fecha Fin' 
            model="actividad.fin" 
            wire:model='actividad.fin'/>
        
        <x-form-text-area 
            label='Detalle' 
            model="actividad.detalleActividad" 
            wire:model='actividad.detalleActividad' 
            lcol="3"/>

        {{-- <div class="form-check form-check-inline mt-1">
            <input class="form-check-input" type="checkbox" id="inlineCheckbox1" wire:model.live="actividad.esFinalizado">
            <label class="form-check-label" for="inlineCheckbox1">Actividad Finalizada</label>
        </div> --}}

    </x-modal>
</x-content-body>

@push('scripts')
    <script>
        function confirmarAnular(id) {
            Swal.fire({
                title: 'Eliminar Actividad',
                text: '¿Está seguro de eliminar esta actividad?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Si',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.deleteAct(id);
                }
            });
        }

    </script>
@endpush