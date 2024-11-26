<div class="table-responsive">
    <table class="table table-bordered table-hover table-sm">
        <thead>
            <tr>
                <th rowspan="2" class="col-sm-4">Encargado del mantenimiento</th>
                <th colspan="2">Hr/Hombre</th>
                <th rowspan="2">Valor Hr/Hombre</th>
                <th rowspan="2">Costo M.O.</th>
                <th style="width: 30px" rowspan="2"></th>
            </tr>
            <tr>
                <th>horas</th>
                <th>minutos</th>
            </tr>
        </thead>
        <tbody>
            @if (count($items) > 0)
                @foreach ($items as $index => $item)
                    <tr>
                        <td>
                            <div>
                                {{-- <div x-data="select2mo({{ $index }})" wire:ignore>
                                    <select class="form-select form-select-sm select2-procedure" wire:model.blur='items.{{$index}}.idPersonal'
                                        x-init="initSelect2($el)"
                                    >
                                        <option></option>
                                        @foreach ($empleados as $emp)
                                            <option value="{{ $emp['id'] }}">{{ $emp['text'] }}</option>
                                        @endforeach
                                    </select>
                                </div> --}}
                                <div wire:ignore>
                                    <select class="form-select form-select-sm select2-procedure" wire:model.blur='items.{{$index}}.idPersonal' id="sel{{$index}}">
                                        <option></option>
                                        @foreach ($empleados as $emp)
                                            <option value="{{ $emp['id'] }}">{{ $emp['text'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </td>
                        <td>
                            <input type="number" min="0" class="form-control form-control-sm" 
                                wire:change='updateRow({{ $index }})' 
                                wire:model.blur='items.{{$index}}.horas'
                                @disabled(empty($items[$index]['idPersonal']))
                                >
                        </td>
                        <td>
                            <select class="form-select form-select-sm" 
                                wire:model.blur='items.{{$index}}.minutos' 
                                wire:change='updateRow({{ $index }})'
                                @disabled(empty($items[$index]['idPersonal']))
                            >
                                <option selected value="0">0</option>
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
                            <input type="number" step="0.5" class="form-control form-control-sm" wire:model='items.{{$index}}.costoHora' 
                            wire:change='updateRow({{ $index }})' disabled>
                        </td>
                        <td>
                            <input type="number" step="0.5" class="form-control form-control-sm" wire:model='items.{{$index}}.total' disabled>
                        </td>
                        <td>
                            <button class="btn btn-icon btn-flat-danger btn-sm" wire:click='deleteItem({{ $index }})'>
                                <x-icon icon="trash"/>
                            </button>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5">No se encontraron datos</td>
                </tr>
            @endif
        </tbody>
        
    </table>
    <button  class="btn btn-relief-dark btn-sm mb-1" wire:click='addItem'>
        <x-icon icon="plus" />
        agregar
    </button>
</div>

@push('scripts')
<script>
    /* document.addEventListener('alpine:initializing', () => {
        
        Alpine.data('select2mo', (index) => ({
            initSelect2(element){
                const alpineContext = this;
                $(element).select2({
                    placeholder: 'Buscar equipo',
                    allowClear: false,
                    //containerCssClass: 'rounded-0',
                    language: "es",
                    dropdownParent: $('#mdl-otm .modal-body'),
                    //minimumInputLength: 4,
                    escapeMarkup: function (markup) {
                        return markup;
                    },
                }).on("select2:select", function (e) {
                    const data = e.params.data
                    
                    @this.selectedEmpleado(data.id, index);
                })
            },
        }));
    }) */
   function initSelect2(index){
        $('#sel' + index).select2({
            placeholder: 'Buscar equipo',
            allowClear: false,
            //containerCssClass: 'rounded-0',
            language: "es",
            dropdownParent: $('#mdl-otm .modal-body'),
            //minimumInputLength: 4,
            escapeMarkup: function (markup) {
                return markup;
            },
        }).on("select2:select", function (e) {
            const data = e.params.data
            @this.selectedEmpleado(data.id, index);
        })
    }
    document.addEventListener('livewire:init', () => {
        Livewire.on('initSelect2items', (event) => {
            setTimeout(() => {
                for (let i = 0; i < event[0]; i++) {
                    initSelect2(i);
                }
            }, 10);
       });
    })
</script>
@endpush
