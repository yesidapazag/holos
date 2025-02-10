<x-content-body :title='$pageTitle'>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <x-icon icon="list-check" style="font-size: 40px; margin-bottom: 10px;"/>
                    <h5 class="card-title">Kardex</h5>
                    <button type="button" 
                        class="btn btn-relief-primary waves-effect waves-float waves-light" 
                        wire:click="$dispatchTo('reportes.almacen.kardex', 'showKardex')"
                    >
                        Mostrar
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <x-icon icon="boxes-stacked" style="font-size: 40px; margin-bottom: 10px;"/>
                    <h5 class="card-title">Saldos</h5>
                    <button type="button" 
                        class="btn btn-relief-primary waves-effect waves-float waves-light" 
                        wire:click="$dispatchTo('reportes.almacen.saldos', 'showSaldos')"
                    >
                        Mostrar
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-4">

        </div>

    </div>
    @livewire('reportes.almacen.saldos')
    @livewire('reportes.almacen.kardex')
</x-content-body>
