@php
    $pins = $shops->filter(fn ($s) => $s->latitude && $s->longitude)->values()->map(fn ($s) => [
        'id' => $s->id,
        'name' => $s->shop_name ?? $s->name,
        'lat' => (float) $s->latitude,
        'lng' => (float) $s->longitude,
    ]);
@endphp
<x-app-layout :back="route('dashboard')">
    <x-slot name="header"><h1>Find a Clinic</h1></x-slot>

    <div class="vb-split">
    <div class="mapcol">
    <div class="vb-search">
        <x-icon name="search" style="width:18px;height:18px;color:#6b7a74" />
        <input type="search" id="clinic-search" placeholder="Search clinic or location">
    </div>

    <div id="clinics-map" class="vb-map tall" style="margin-top:14px"></div>
    </div>

    <div>
    <div class="vb-h2" style="margin-top:6px">{{ $shops->count() }} {{ \Illuminate\Support\Str::plural('clinic', $shops->count()) }}</div>

    @if ($shops->isEmpty())
        <div class="vb-card vb-empty"><h3>No clinics yet</h3><p class="vb-muted">No vet shops have registered yet.</p></div>
    @endif

    <div class="vb-list" id="clinic-list" style="grid-template-columns:repeat(auto-fill,minmax(300px,1fr))">
        @foreach ($shops as $shop)
            <div class="vb-card" data-search="{{ strtolower(($shop->shop_name ?? $shop->name).' '.$shop->location) }}" data-id="{{ $shop->id }}">
                <div class="vb-clinic" style="margin-top:0">
                    <div class="thumb"><x-icon name="paw" /></div>
                    <div style="flex:1;min-width:0">
                        <h3>{{ $shop->shop_name ?? $shop->name }}</h3>
                        <p class="vb-muted">📍 {{ $shop->location ?? 'Location not provided' }}</p>
                        <p class="vb-muted">{{ $shop->veterinarians_count }} {{ \Illuminate\Support\Str::plural('veterinarian', $shop->veterinarians_count) }} available</p>
                    </div>
                </div>
                <div class="pt-three">
                    <a href="{{ $shop->latitude && $shop->longitude ? 'https://www.google.com/maps/dir/?api=1&destination='.$shop->latitude.','.$shop->longitude : 'https://www.google.com/maps/search/?api=1&query='.urlencode(($shop->shop_name ?? $shop->name).' '.$shop->location) }}" target="_blank" rel="noopener" class="vb-btn ghost sm">Directions</a>
                    <a href="{{ route('shops.show', $shop) }}" class="vb-btn ghost sm">View Details</a>
                    <a href="{{ route('bookings.create', ['shop' => $shop->id]) }}" class="vb-btn sm">Book Here</a>
                </div>
            </div>
        @endforeach
    </div>
    </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            const shops = @json($pins);
            const showUrl = @json(url('/shops'));

            function init() {
                if (!window.L) return setTimeout(init, 100);
                const map = L.map('clinics-map').setView([13.5833, 124.2333], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap', maxZoom: 19 }).addTo(map);
                const pts = [];
                shops.forEach(s => {
                    pts.push([s.lat, s.lng]);
                    L.marker([s.lat, s.lng]).addTo(map).bindPopup('<b>' + s.name.replace(/</g, '&lt;') + '</b><br><a href="' + showUrl + '/' + s.id + '">View details</a>');
                });
                if (pts.length) map.fitBounds(pts, { padding: [30, 30], maxZoom: 15 });
                setTimeout(() => map.invalidateSize(), 200);
            }
            init();

            document.getElementById('clinic-search').addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                document.querySelectorAll('#clinic-list [data-search]').forEach(el => {
                    el.style.display = el.dataset.search.includes(q) ? '' : 'none';
                });
            });
        })();
    </script>
</x-app-layout>
