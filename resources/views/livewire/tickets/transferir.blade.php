<x-modal :modalTitulo="$modalTitle" :modalId="$modalId" guardar="store">
    <div wire:ignore>
        <div x-data="select2" wire:ignore>
            <select class="form-select form-select-sm select2-procedure" id="sEmpleado" 
                wire:model.blur='ticket.idPersonalAtiende'
                x-init="initializeSelect2($el)"
            >
                <option></option>
                @foreach ($empleados as $emp)
                    <option value="{{ $emp['id'] }}">{{ $emp['text'] }}</option>
                @endforeach
            </select>
        </div>
        <x-input-error for='otm.idEquipo'/>

    </div>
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
                    placeholder: 'Buscar empleado',
                    allowClear: false,
                    //containerCssClass: 'rounded-0',
                    language: "es",
                    dropdownParent: $('#mdl-transferir-ticket .modal-body'),
                    //minimumInputLength: 4,
                    
                }).on("select2:select", function (e) {
                    const data = e.params.data
                    @this.selecEmpleado(data.id);
                })
            },
        }));

        Livewire.on('selectedEmpleado', (event) => {
            setTimeout(() => {
                let data = event[0];
                console.log(data);
                $('#sEmpleado').val(data).trigger('change');
            }, 10);
       });
    })
    
</script>
@endpush