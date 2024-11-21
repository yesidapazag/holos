@props(['datas', 'model'])
<select {{ $attributes->merge(['class' => 'form-select form-select-sm'.($errors->has($model) ? ' is-invalid' : '')]) }} >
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