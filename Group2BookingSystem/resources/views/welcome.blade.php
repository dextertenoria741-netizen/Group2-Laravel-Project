<!DOCTYPE html>
<html lang="en">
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
<body class="vb">
<div class="vb-splash">
    <x-icon name="paw" class="vb-paw" style="width:90px;height:90px;top:8%;left:6%;transform:rotate(-18deg)" />
    <x-icon name="paw" class="vb-paw" style="width:70px;height:70px;top:18%;right:8%;transform:rotate(16deg)" />
    <x-icon name="paw" class="vb-paw" style="width:110px;height:110px;bottom:8%;left:10%;transform:rotate(12deg)" />
    <x-icon name="paw" class="vb-paw" style="width:64px;height:64px;bottom:14%;right:10%;transform:rotate(-10deg)" />

    <x-logo class="logo" />
    <h1>Vet Booking <span>System</span></h1>
    <p class="tag">Caring for your pets, every step of the way.</p>

    <div class="acts">
        @auth
            <a href="{{ route('dashboard') }}" class="vb-btn">Go to Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="vb-btn">Log In</a>
            <a href="{{ route('register') }}" class="vb-btn ghost">Create an Account</a>
        @endauth
    </div>
</div>
</body>
</html>
