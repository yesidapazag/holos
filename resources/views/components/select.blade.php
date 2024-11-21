@props(['datas', 'model' => ''])
@if (empty($model))
    <select {{ $attributes->merge(['class' => 'form-select form-select-sm']) }} >
@else
    <select {{ $attributes->merge(['class' => 'form-select form-select-sm'.($errors->has($model) ? ' is-invalid' : '')]) }} >
@endif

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