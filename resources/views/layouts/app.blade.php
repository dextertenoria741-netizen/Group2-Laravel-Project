<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Vet Booking System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite(["resources/css/app.css", "resources/js/app.js"])
<link rel="stylesheet" href="{{ asset("css/vet.css") }}?v=2">
</head>
<body class="vb">
@include('layouts.navigation')
<div class="vb-shell {{ $attributes->get('narrow') ? 'narrow' : '' }}">

    <div class="vb-top">
        <div class="vb-row" style="min-width:0">
            @if ($attributes->get('back'))
                <a href="{{ $attributes->get('back') }}" class="vb-back" aria-label="Back"><x-icon name="back" style="width:18px;height:18px"/></a>
            @endif
            @isset($header)
                {{ $header }}
            @endisset
        </div>
        @isset($action)
            {{ $action }}
        @endisset
    </div>

    @if (session('success'))
        <div class="vb-flash">{{ session('success') }}</div>
    @endif
    @if ($errors->has('status'))
        <div class="vb-flash err">{{ $errors->first('status') }}</div>
    @endif

    <main class="vb-main">
        {{ $slot }}
    </main>
</div>
</body>
</html>