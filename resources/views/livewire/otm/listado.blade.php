<x-content-body :title='$pageTitle'>
    @if ($tickets->count() > 0)
        <x-slot name="buttons">
            <div class="btn-group">
                <button class="btn btn-relief-primary dropdown-toggle waves-effect waves-float waves-light" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                    Registrar Otm
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="">
                    @foreach ($tickets as $item)
                        <a class="dropdown-item" type="button"
                            href="#"
                            wire:click="$dispatchTo('otm.form-otm', 'show-modal', { tkt: {{ $item->id }} })"
                        >
                            {{ $item->strNumero() }}
                            {{ $item->equipo }}
                        </a>    
                    @endforeach
                </div>
            </div>
        </x-slot>
    @endif
    
    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    {{-- <div class="row">
                        <div class="col-md-3">
                            <label class="form-label" for="basicInput">Buscar tickets</label>
                            <input type="text" class="form-control form-control-sm" id="basicInput" placeholder="Buscar..." wire:model.live.debounce.500ms="search">
                        </div>
                    </div> --}}
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>FECHA</th>
                                    <th>NUMERO</th>
                                    <th>EQUIPO</th>
                                    <th>AREA</th>
                                    <th>RESPONSABLE</th>
                                    <th>Estado OTM</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="7">No se encontraron datos para mostrar</td>
                                </tr>
                            </tbody>
                        </table>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewire('otm.form-otm')
</x-content-body>