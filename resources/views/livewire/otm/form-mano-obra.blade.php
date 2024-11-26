<div class="table-responsive" x-data="manoObra">
    <table class="table table-bordered table-hover table-sm">
        <thead>
            <tr>
                <th rowspan="2" class="col-sm-4">Encargado del mantenimiento</th>
                <th colspan="2">Hr/Hombre</th>
                <th rowspan="2">Valor Hr/Hombre</th>
                <th rowspan="2">Costo M.O.</th>
                <th rowspan="2"></th>
            </tr>
            <tr>
                <th>horas</th>
                <th>minutos</th>
            </tr>
        </thead>
        <tbody>
            <template x-if="empleados.length > 0">
                <tr x-for="(emp, index) in empleados">

                </tr>
            </template>
            <template x-if="empleados.length == 0">
                <tr>
                    <td colspan="6">No hay registros para mostrar</td>
                </tr>
            </template>
            @if (count($items) > 0)
                @foreach ($items as $index => $item)
                    <tr>
                        <td>
                            
                        </td>
                        <td>
                            <input type="number" min="0" class="form-control form-control-sm" wire:change='updateRow({{ $index }})' wire:model.blur='items.{{$index}}.horas'>
                        </td>
                        <td>
                            <select class="form-select form-select-sm" wire:model.blur='items.{{$index}}.minutos' wire:change='updateRow({{ $index }})'>
                                <option selected value="5">5</option>
                                <option value="10">10</option>
                                <option value="15">15</option>
                                <option value="20">20</option>
                                <option value="25">25</option>
                                <option value="30">30</option>
                                <option value="35">35</option>
                                <option value="40">40</option>
                                <option value="45">45</option>
                                <option value="50">50</option>
                                <option value="55">55</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" step="0.5" class="form-control form-control-sm" wire:model='items.{{$index}}.costoHora' wire:change='updateRow({{ $index }})'>
                        </td>
                        <td>
                            <input type="number" step="0.5" class="form-control form-control-sm" wire:model='items.{{$index}}.total'>
                        </td>
                    </tr>
                @endforeach
            @endif
        </tbody>
        
    </table>
    <button class="btn btn-relief-dark btn-sm" x-on:click='addItem'>
        <x-icon icon="plus" />
        agregar
    </button>
</div>
@push('scripts')
<script>
    document.addEventListener('alpine:initializing', () => {
        Alpine.data('manoObra', () => ({
            empleados: [],
            init(){
                console.log("mano obra");
            },
            addItem() {
                console.log(this.empleados.length);
            }
        }));
    })
</script>
@endpush