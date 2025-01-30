@props(['label', 'model', 'lcol'=>'4', 'muestraErrores' => 's'])
@php
    $icol     = $lcol != "" ? abs(12 - $lcol) : '';
@endphp
@if (!empty($lcol))
    <div class="form-group {{ !empty($lcol) ? 'row' : '' }}" style="margin-bottom: 0.5rem">
@endif
    <label class="col-form-label pb-0 pt-0 {{ !empty($lcol) ? 'col-sm-'.$lcol.' col-form-label' : '' }}">{{ $label }}</label>
    @if (!empty($lcol))
        <div class="col-sm-{{ $icol }}">
    @endif
        <input {{ $attributes->merge(['class' => 'form-control form-control-sm'. ($errors->has($model) ? ' is-invalid' : '')]) }}>
        @error($model) <div class="invalid-feedback">{{ $message }}</div> @enderror
@if (!empty($lcol))
    </div>
    </div>
@endif