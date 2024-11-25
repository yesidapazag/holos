@props(['label', 'model', 'lcol'=>'4', 'muestraErrores' => 's'])
@php
    $icol     = $lcol != "" ? abs(12 - $lcol) : '';
@endphp
@if (!empty($lcol))
<div class="form-group {{ $lcol != "" ? 'row' : '' }}">    
@endif

    <label class="{{ $lcol != "" ? 'col-sm-'.$lcol.' col-form-label' : '' }}">{{ $label }}</label>
    @if (!empty($lcol))
    <div class="col-sm-{{ $icol }}">
    @endif
        <textarea {{ $attributes->merge(
            ['class' => 'form-control form-control-sm'. ($errors->has($model) ? ' is-invalid' : '')]
            ) }}>
        </textarea>
        @error($model) <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if (!empty($lcol))
    </div>
</div>
@endif