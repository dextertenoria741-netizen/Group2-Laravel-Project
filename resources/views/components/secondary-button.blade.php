@props(['type' => 'button'])

<button {{ $attributes->merge(['type' => $type, 'class' => 'vb-btn sm ghost']) }}>
    {{ $slot }}
</button>
