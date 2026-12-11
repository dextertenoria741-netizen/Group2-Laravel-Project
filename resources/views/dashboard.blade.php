<x-app-layout>
@if (auth()->user()->role === 'shop')
    <x-slot name="header"><span class="cl-dash-head"></span></x-slot>
@endif

@if (auth()->user()->role === 'shop')
    {{-- ================= SHOP DASHBOARD ================= --}}
    @php $clinicName = auth()->user()->shop_name ?: auth()->user()->name; @endphp

    <div class="cl-hero">
        <small>{{ now()->format('l, F j') }}</small>
        <h2>Welcome back, {{ $clinicName }}</h2>
        <p>
            @if ($pendingCount > 0)
                You have {{ $pendingCount }} pending {{ $pendingCount == 1 ? 'request' : 'requests' }} waiting for your response.
            @else
                You're all caught up. No pending requests right now.
            @endif
        </p>
    </div>

    <div class="cl-stats">
        <a href="{{ route('shop.bookings.index') }}" class="cl-stat amber">
            <span class="ic"><x-icon name="bell" /></span>
            <b>{{ $pendingCount }}</b><span class="lb">Pending requests</span>
        </a>
        <a href="{{ route('shop.bookings.index') }}" class="cl-stat green">
            <span class="ic"><x-icon name="calendar" /></span>
            <b>{{ $todayCount }}</b><span class="lb">Today's appointments</span>
        </a>
        <a href="{{ route('veterinarians.index') }}" class="cl-stat blue">
            <span class="ic"><x-icon name="steth" /></span>
            <b>{{ $vetCount }}</b><span class="lb">Active veterinarians</span>
        </a>
        <a href="{{ route('veterinarians.create') }}" class="cl-stat add">
            <span class="ic"><x-icon name="plus" /></span>
            <b>Add Vet</b><span class="lb">Set hours &amp; days</span>
        </a>
    </div>

    <div class="cl-sec-title">Waiting for your response <a href="{{ route('shop.bookings.index') }}">View all</a></div>
    <div class="cl-reqs">
    @forelse ($recent as $b)
        @php $bd = \Carbon\Carbon::parse($b->booking_date); @endphp
        <a href="{{ route('shop.bookings.index') }}" class="vb-card cl-req">
            <div class="cl-date"><span>{{ $bd->format('M') }}</span><b>{{ $bd->format('j') }}</b></div>
            <div style="flex:1;min-width:0">
                <h3>{{ $b->pet_name }} <span class="vb-muted">({{ $b->pet_type }})</span></h3>
                <p>{{ $b->service }} · {{ \Carbon\Carbon::parse($b->booking_time)->format('g:i A') }}</p>
                <p>{{ $b->veterinarian->name ?? 'N/A' }}</p>
            </div>
            <span class="vb-pill pending">Pending</span>
        </a>
    @empty
        <div class="vb-card cl-empty" style="grid-column:1/-1">
            <div class="ok"><x-icon name="check" /></div>
            <h3>All caught up</h3>
            <p class="vb-muted">No pending booking requests right now.</p>
        </div>
    @endforelse
    </div>

@else
    {{-- ================= PET OWNER DASHBOARD ================= --}}
<style>
    .vbd-hero { position: relative; overflow: hidden; border-radius: 22px; padding: 34px 32px 74px; color: #fff; background-color: #0f7a55;
        background-image: linear-gradient(90deg, rgba(11,99,68,.97) 0%, rgba(15,122,85,.78) 40%, rgba(15,122,85,0) 72%), url('{{ asset('images/pet-hero.jpg') }}');
        background-size: cover; background-position: center, 70% 28%; }
    .vbd-hero h2 { margin: 0 0 6px; font-size: 30px; color: #fff; }
    .vbd-hero p { margin: 0 0 18px; color: #e3f5ed; }
    .vbd .vbd-cta { position: relative; z-index: 1; display: inline-block; background: #fff; color: #0f7a55; font-weight: 700; padding: 11px 20px; border-radius: 999px; text-decoration: none; }
    .vbd-paw { position: absolute; color: #fff; opacity: .16; pointer-events: none; }
    .vbd-paw.a { width: 110px; height: 110px; right: 6%; top: 14px; transform: rotate(18deg); }
    .vbd-paw.b { width: 64px; height: 64px; right: 22%; bottom: 46px; transform: rotate(-16deg); }
    .vbd .vb-quick { position: relative; z-index: 2; margin-top: -46px; padding: 0 16px; }
    .vbd .vb-quick .vb-q { border: 0; box-shadow: 0 8px 22px rgba(20,60,45,.10); transition: transform .15s, box-shadow .15s; }
    .vbd .vb-quick .vb-q:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(20,60,45,.16); }
    .vbd .vb-quick .vb-q:nth-child(1) { background: #e4f6ee; }
    .vbd .vb-quick .vb-q:nth-child(2) { background: #e6efff; }
    .vbd .vb-quick .vb-q:nth-child(3) { background: #f1e9fd; }
    .vbd .vb-quick .vb-q:nth-child(4) { background: #fff1dd; }
    .vbd .vb-quick .vb-ico { background: #fff; }
    .vbd-emptypaw { width: 56px; height: 56px; color: #0f7a55; background: #e4f6ee; border-radius: 50%; padding: 12px; box-sizing: content-box; }
    .vbd-tip { display: flex; gap: 14px; align-items: flex-start; margin-top: 14px; padding: 16px 18px; border-radius: 16px; background: #fff7e8; border: 1px solid #f5e2bd; }
    .vbd-tip b { display: block; margin-bottom: 3px; }
    .vbd-tip span { font-size: 14px; color: #6b5a35; }
    @media (max-width: 600px) { .vbd-hero { padding: 24px 20px 66px;  background-image: linear-gradient(rgba(11,99,68,.72), rgba(11,99,68,.55)), url('{{ asset('images/pet-hero.jpg') }}'); } .vbd-hero h2 { font-size: 24px; } .vbd .vb-quick { padding: 0 8px; } }
</style>
    <div class="vbd">
    <div class="vbd-hero">
        <h2>Hi, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h2>
        <p>Caring for your pets, every step of the way.</p>
        <a href="{{ route('bookings.create') }}" class="vbd-cta">Book Appointment</a>
    </div>
    <div class="vb-quick">
        <a href="{{ route('bookings.create') }}" class="vb-q"><span class="vb-ico"><x-icon name="calendar" /></span><span>Book<small>Appointment</small></span></a>
        <a href="{{ route('bookings.index') }}" class="vb-q"><span class="vb-ico b"><x-icon name="list" /></span><span>My<small>Appointments</small></span></a>
        <a href="{{ route('shops.index') }}" class="vb-q"><span class="vb-ico p"><x-icon name="pin" /></span><span>Find<small>a Clinic</small></span></a>
        <a href="{{ route('profile.edit') }}" class="vb-q"><span class="vb-ico o"><x-icon name="user" /></span><span>My<small>Profile</small></span></a>
    </div>
    </div>

    <div class="vb-cols">
    <div>
    <div class="vb-h2">Upcoming Appointment <a href="{{ route('bookings.index') }}">View all</a></div>
    @if ($upcoming)
        @php $d = \Carbon\Carbon::parse($upcoming->booking_date); @endphp
        <a href="{{ route('bookings.show', $upcoming) }}" class="vb-card vb-appt" style="display:flex">
            <div class="vb-date"><span>{{ strtoupper($d->format('M')) }}</span><b>{{ $d->format('j') }}</b><span>{{ strtoupper($d->format('D')) }}</span></div>
            <div style="flex:1;min-width:0">
                <h3>{{ $upcoming->pet_name }}</h3>
                <p class="meta">{{ $upcoming->service }}</p>
                <p class="meta">🕙 {{ \Carbon\Carbon::parse($upcoming->booking_time)->format('g:i A') }} · {{ $upcoming->veterinarian->owner->shop_name ?? $upcoming->veterinarian->owner->name ?? 'Clinic' }}</p>
            </div>
            <span class="vb-pill {{ $upcoming->status }}">{{ ucfirst(str_replace('_',' ',$upcoming->status)) }}</span>
        </a>
    @else
        <div class="vb-card vb-empty">
            <x-icon name="paw" class="vbd-emptypaw" />
            <h3>No upcoming appointments</h3>
            <p class="vb-muted" style="margin-bottom:14px">Pick a clinic and book a time that works for you.</p>
            <a href="{{ route('bookings.create') }}" class="vb-btn sm" style="display:inline-flex">Book an Appointment</a>
        </div>
    @endif

    @php
        $tips = [
            'Keep fresh, clean water available for your pet all day.',
            'Ask your vet which vaccines your pet needs and when they are due.',
            'Never leave a pet inside a parked car, even for a few minutes.',
            'Check your pet often for ticks and fleas, especially around the ears.',
            'Regular check-ups help catch health problems early.',
        ];
    @endphp
    <div class="vbd-tip">
        <span style="font-size:24px">💡</span>
        <div><b>Pet care tip</b><span>{{ $tips[now()->dayOfYear % count($tips)] }}</span></div>
    </div>

    </div>
    <div>
    <div class="vb-h2">Find a Clinic Near You <a href="{{ route('shops.index') }}">See all</a></div>
    <div id="home-map" class="vb-map"></div>
    <button type="button" id="locate-me" class="vb-btn" style="margin-top:12px"><x-icon name="target" style="width:18px;height:18px" /> Use My Location</button>
    </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            const shops = @json($shops);
            function init() {
                if (!window.L) { return setTimeout(init, 100); }
                const map = L.map('home-map', { scrollWheelZoom: false }).setView([13.5833, 124.2333], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap', maxZoom: 19 }).addTo(map);
                const pts = [];
                shops.forEach(s => {
                    const ll = [parseFloat(s.latitude), parseFloat(s.longitude)]; pts.push(ll);
                    const name = s.shop_name || s.name;
                    L.marker(ll).addTo(map).bindPopup('<b>' + name.replace(/</g,'&lt;') + '</b><br><a href="{{ url('/shops') }}/' + s.id + '">View details</a>');
                });
                if (pts.length) map.fitBounds(pts, { padding: [30, 30], maxZoom: 15 });
                document.getElementById('locate-me').addEventListener('click', function () {
                    if (!navigator.geolocation) return alert('Your browser does not support location detection.');
                    navigator.geolocation.getCurrentPosition(function (pos) {
                        const me = [pos.coords.latitude, pos.coords.longitude];
                        L.circleMarker(me, { radius: 9, color: '#2563eb', fillColor: '#2563eb', fillOpacity: .9 }).addTo(map).bindPopup('You are here');
                        map.setView(me, 14);
                    }, function () { alert('Could not get your location.'); });
                });
                setTimeout(() => map.invalidateSize(), 200);
            }
            init();
        })();
    </script>
@endif
</x-app-layout>
