<div wire:ignore x-data="{
        init() {
            this.$nextTick(() => {
                this.initSelect2();
            });
        },
        initSelect2() {
            $(this.$refs.select2).select2({
                placeholder: '-Buscar-',
                dropdownParent: $('#mdl-otm .modal-body'),
                containerCssClass: 'form-select-sm',
            }).on('change', (e) => {
                @this.set('selectedItem', e.target.value);
                console.log('como simpre seira');
            });
        }
    }"
    x-init="init()">

    <select x-ref="select2" class="form-select form-select-sm" wire:model="selectedItem">
        <option></option>
        @foreach ($datas as $data)
            <option value="{{ $data['id'] }}" {{ $data['id'] == $selectedItem ? 'selected' : '' }}>
                {{ $data['text'] }}
            </option>
        @endforeach
    </select>
</div>
