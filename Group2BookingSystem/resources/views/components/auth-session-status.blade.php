@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'vb-flash']) }} style="margin:0 0 14px">
        {{ $status }}
    </div>
@endif
