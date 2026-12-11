@props(['value'])

<label {{ $attributes->merge(['class' => 'vb-label']) }}>
    {{ $value ?? $slot }}
</label>
