@php
    $name = $shop->shop_name ?? $shop->name;
    $hasPin = $shop->latitude && $shop->longitude;
    $directions = $hasPin
        ? 'https://www.google.com/maps/dir/?api=1&destination='.$shop->latitude.','.$shop->longitude
        : 'https://www.google.com/maps/search/?api=1&query='.urlencode($name.' '.$shop->location);
@endphp
<x-app-layout :back="route('shops.index')" narrow="1">
    <x-slot name="header"><h1>Clinic Details</h1></x-slot>

    <div class="vb-hero pt-cover">
        <x-logo style="width:64px;height:64px;filter:brightness(0) invert(1)" />
        <b>{{ $name }}</b>
    </div>

    <div class="vb-row" style="justify-content:space-between;align-items:flex-start">
        <h2 style="font-size:20px;font-weight:800">{{ $name }}</h2>
        <span class="vb-verified">Verified</span>
    </div>
    <p class="vb-muted" style="margin-top:4px">📍 {{ $shop->location ?? 'Location not provided' }}</p>
    <p class="vb-muted">🩺 {{ $veterinarians->count() }} {{ \Illuminate\Support\Str::plural('veterinarian', $veterinarians->count()) }} available</p>

    <div class="vb-acts4">
        <a href="{{ $directions }}" target="_blank" rel="noopener"><span class="vb-ico"><x-icon name="nav" /></span>Directions</a>
        <a href="{{ route('bookings.create', ['shop' => $shop->id]) }}"><span class="vb-ico b"><x-icon name="calendar" /></span>Book</a>
        <a href="#vets"><span class="vb-ico p"><x-icon name="steth" /></span>Vets</a>
        <a href="#map"><span class="vb-ico o"><x-icon name="pin" /></span>Map</a>
    </div>

    <div class="vb-h2" id="vets">Our Veterinarians</div>
    @forelse ($veterinarians as $vet)
        <div class="vb-card vb-row" style="margin-bottom:10px">
            <span class="pt-initial">{{ mb_strtoupper(mb_substr(preg_replace('/^Dr\.?\s+/i', '', $vet->name), 0, 1)) }}</span>
            <div>
                <b>{{ $vet->name }}</b>
                <p class="vb-muted">{{ $vet->specialty ?: 'General practice' }}</p>
                <p class="vb-muted">{{ $vet->available_days }} · {{ \Carbon\Carbon::parse($vet->available_from)->format('g:i A') }}–{{ \Carbon\Carbon::parse($vet->available_to)->format('g:i A') }}</p>
            </div>
        </div>
    @empty
        <div class="vb-card vb-empty"><p class="vb-muted">This clinic hasn't added any veterinarians yet.</p></div>
    @endforelse

    <div class="vb-h2" id="map">Clinic Location</div>
    @if ($hasPin)
        <div id="clinic-map" class="vb-map" style="height:200px"></div>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            (function init() {
                if (!window.L) return setTimeout(init, 100);
                const ll = [{{ $shop->latitude }}, {{ $shop->longitude }}];
                const map = L.map('clinic-map', { scrollWheelZoom: false }).setView(ll, 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap', maxZoom: 19 }).addTo(map);
                L.marker(ll).addTo(map);
                setTimeout(() => map.invalidateSize(), 200);
            })();
        </script>
    @else
        <p class="vb-muted">This clinic hasn't pinned its location on the map.</p>
    @endif

    <div class="vb-stick">
        <a href="{{ route('bookings.create', ['shop' => $shop->id]) }}" class="vb-btn">Book an Appointment</a>
    </div>
</x-app-layout>
