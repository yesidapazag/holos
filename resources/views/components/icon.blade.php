@props(['icon'])
<i {{ $attributes->merge(['class' => 'fa-solid fa-'.$icon]) }}></i>
