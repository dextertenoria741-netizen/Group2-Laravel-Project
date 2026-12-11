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
<link rel="stylesheet" href="{{ asset("css/vet.css") }}?v=1">
</head>
<body class="vb" style="background:#fff">
<div class="vb-auth">
    <div class="hd">
        <a href="/"><x-logo /></a>
    </div>
    {{ $slot }}
</div>
</body>
</html>
