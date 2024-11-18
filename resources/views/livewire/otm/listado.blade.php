<x-content-body :title='$pageTitle'>
    @if ($tickets->count() > 0)
        <x-slot name="buttons">
            <div class="btn-group">
                <button class="btn btn-relief-primary dropdown-toggle waves-effect waves-float waves-light" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                    Registrar Otm
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="">
                    @foreach ($tickets as $item)
                        <a class="dropdown-item" href="www.google.com">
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
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>


</x-content-body>