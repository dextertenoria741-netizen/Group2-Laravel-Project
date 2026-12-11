@props(['type' => 'submit'])

<button {{ $attributes->merge(['type' => $type, 'class' => 'vb-btn sm']) }}>
    {{ $slot }}
</button>
