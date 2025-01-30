@props(['label', 'datas', 'model', 'lcol' => "4"])
@php
    $scol  = $lcol != "" ? abs(12 - $lcol) : '';
@endphp
@if (!empty($lcol))
    <div class="form-group row" style="margin-bottom: 0.5rem">    
@endif
    <label class="col-form-label pb-0 pt-0 {{ !empty($lcol) ? 'col-sm-'.$lcol.' col-form-label' : '' }}">{{ $label }}</label>
    @if (!empty($lcol))
    <div class="col-sm-{{ $scol }}">
    @endif
        <select {{ $attributes->merge(['class' => 'form-select form-select-sm'. ($errors->has($model) ? ' is-invalid' : '')]) }} >
            <option value="">- seleccione -</option>
            @foreach ($datas as $key => $value)
                <option 
                    value="{{ $key }}" 
                >
                    {{ $value }}
                </option>
            @endforeach
        </select>
        @error($model) <div class="invalid-feedback">{{ $message }}</div> @enderror
@if (!empty($lcol))
    </div>
</div>
@endif