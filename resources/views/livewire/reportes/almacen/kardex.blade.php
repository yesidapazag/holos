<x-modal :modalTitulo="$modalTitle" :modalId="$modalId" tipo="modal-lg modal-dialog-scrollable">
    <div class="row">
        <div class="col-sm-6">
            <div class="input-group input-group-sm" x-data="select2" wire:ignore>
                <select class="form-select form-select-sm select2-procedure" id="sProducto" 
                    x-init="initializeSelect2($el)"
                >
                    <option></option>
                </select>
            </div>    
        </div>
        <div class="col-sm-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text rounded-0"><b>Almacen</b></span>
                <x-select id="idAlmacen" :datas="$almacenes"  wire:model="idAlmacen" class="rounded-0"/>
            </div>    
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text rounded-0"><b>Desde</b></span>
                <input type="date" class="form-control form-control-sm" wire:model="fromDate">
                <input type="time" class="form-control form-control-sm rounded-0" wire:model="fromTime">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text rounded-0"><b>Hasta</b></span>
                <input type="date" class="form-control form-control-sm" wire:model="toDate">
                <input type="time" class="form-control form-control-sm rounded-0" wire:model="toTime">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-4 mt-1">
            <button class="btn btn-outline-primary btn-sm" wire:click="generateReport" wire:loading.attr="disabled">
                <span wire:loading wire:target="generateReport" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Generar reporte
            </button>
        </div>
    </div>
    <div class="row mt-1">
        <div class="table-responsive" style="min-height: 300px">
            <table class="table table-striped table-sm table-bordered table-hover" style="font-size: 10px">
                <thead class="table-dark">
                    <tr>
                        <th>FECHA</th>
                        <th>N° REGISTRO</th>
                        <th>INGRESO</th>
                        <th>SALIDA</th>
                        <th>SALDO</th>
                        <th>TIPO</th>
                        <th>CONCEPTO</th>
                        <th>ORIGEN/DESTINO</th>
                    </tr>
                </thead>
                <tbody>
                    @if (!empty($totales) > 0)
                    <tr>
                        <td></td>
                        <td><< Saldos >></td>
                        <td>{{ $totales->totalIngresos }}</td>
                        <td>{{ $totales->totalSalidas }}</td>
                        <td>{{ ($totales->totalIngresos - $totales->totalSalidas) }}</td>
                    </tr>
                    @endif
                    @if (count($movimientos) > 0)
                        @foreach ($movimientos as $item)
                            <tr>
                                <td>{{ $item['fecha'] }}</td>
                                <td>{{ $item['nroRegistro'] }}</td>
                                <td>{{ $item['ingreso'] }}</td>
                                <td>{{ $item['salida'] }}</td>
                                <td>{{ $item['saldo'] }}</td>
                                <td>{{ $item['tipoMov'] }}</td>
                                <td>{{ $item['tipo'] }}</td>
                                <td>{{ $item['origenDestino'] }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="8">No se encontraron registros</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    @slot('modalFooter')
    @endslot
</x-modal>
@push('scripts')
<script>
    document.addEventListener('alpine:initializing', () => {

        Alpine.data('select2', () => ({
            init(){
            },
            initializeSelect2(element){
                const alpineContext = this;
                $(element).select2({
                    placeholder: 'Buscar producto',
                    allowClear: false,
                    containerCssClass: 'rounded-0 form-select-0',
                    language: "es",
                    dropdownParent: $('#mdl-kardex .modal-body'),
                    //minimumInputLength: 4,
                    ajax: {
                        url: "{{ route('producto.search') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term,
                                p: params.page,
                                t: 'E'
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
                    @this.selectedProducto(data.id);
                })
            },
        }));
    })
    document.addEventListener('livewire:init', () => {
       Livewire.on('selectedProducto', (event) => {
            setTimeout(() => {
                let data = event[0];
                var newOption = new Option(data.text, data.id, true, true);
                $('#sProducto').append(newOption).trigger('change');
            }, 10);
       });

    })
</script>
    
@endpush
