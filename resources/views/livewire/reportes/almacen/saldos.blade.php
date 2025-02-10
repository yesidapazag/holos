<x-modal :modalTitulo="$modalTitle" :modalId="$modalId" tipo="modal-lg modal-dialog-scrollable">
    <div class="input-group">
        <x-select id="almacen_id" :datas="$almacenes" wire:model="idAlmacen" />
        <button class="btn btn-outline-primary waves-effect" wire:click="showSaldos" type="button" wire:loading.attr="disabled">
            <span wire:loading wire:target="showSaldos" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Mostrar
        </button>
    </div>
    <div class="form-check form-check-inline mt-1">
        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" wire:model="saldosCero">
        <label class="form-check-label" for="inlineCheckbox1">Solo saldos mayores a cero</label>
    </div>
    <div class="row">
        <div class="table-responsive mt-2">
            @if (!empty($idAlmacen))
                <h5 class="text-success">{{ $almacenes[$idAlmacen] }}</h5>
            @endif
            <table class="table table-sm table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Producto</th>
                        <th>Und. Med.</th>
                        <th>Precio</th>
                        <th class="text-center">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($saldos) > 0)
                        @foreach ($saldos as $saldo)
                            <tr>
                                <td>{{ $saldo->producto->codigo }}</td>
                                <td>{{ $saldo->producto->descripcion }}</td>
                                <td>{{ $saldo->producto->unidadMedida->abreviatura }}</td>
                                <td class="text-end">{{ number_format($saldo->producto->precio, 2) }}</td>
                                <td class="text-end">{{ $saldo->cantidad }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5">No hay datos para mostrar</td>
                        </tr>
                    @endif
                </tbody>

            </table>
        </div>
    </div>
    @slot('modalFooter')
    @endslot
</x-modal>
