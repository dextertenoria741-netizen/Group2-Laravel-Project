@props(['type' => 'submit'])

<button {{ $attributes->merge(['type' => $type, 'class' => 'vb-btn sm bad']) }}>
    {{ $slot }}
</button>
