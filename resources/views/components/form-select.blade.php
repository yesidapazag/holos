@props(['label', 'datas', 'model', 'lcol' => "4"])
@php
    $scol  = $lcol != "" ? abs(12 - $lcol) : '';
@endphp
@if (!empty($lcol))
<div class="form-group row">    
@endif
    <label class="form-label {{ !empty($lcol) ? 'col-sm-'.$lcol.' col-form-label' : '' }}">{{ $label }}</label>
    @if (!empty($lcol))
    <div class="col-sm-{{ $scol }}">
    @endif
        <x-select :model="$model" :datas="$datas" {{ $attributes }} />
        @error($model) <div class="invalid-feedback">{{ $message }}</div> @enderror
@if (!empty($lcol))
    </div>
</div>
@endif