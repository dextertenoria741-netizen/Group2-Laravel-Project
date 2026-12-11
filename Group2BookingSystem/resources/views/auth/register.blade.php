<x-guest-layout>
    <div style="text-align:center;margin-bottom:8px">
        <h1 style="font-size:24px;font-weight:800">Create an Account</h1>
        <p class="vb-muted">Sign up to get started</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Full Name" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email Address" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Role -->
        <div x-data="{ role: '{{ old('role', 'customer') }}' }">
            <x-input-label value="I am a..." />
            <div class="vb-roles">
                <label class="vb-role" :class="{ on: role === 'customer' }">
                    <input type="radio" name="role" value="customer" x-model="role" class="sr-only" style="position:absolute;opacity:0" {{ old('role', 'customer') === 'customer' ? 'checked' : '' }}>
                    <b>Pet Owner</b><span>Book appointments</span>
                </label>
                <label class="vb-role" :class="{ on: role === 'shop' }">
                    <input type="radio" name="role" value="shop" x-model="role" style="position:absolute;opacity:0" {{ old('role') === 'shop' ? 'checked' : '' }}>
                    <b>Vet Shop</b><span>Accept bookings</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" />

            <div x-show="role === 'shop'" x-cloak class="vb-shopbox">
                <x-input-label for="shop_name" value="Clinic / Shop Name" style="margin-top:0" />
                <x-text-input id="shop_name" type="text" name="shop_name" :value="old('shop_name')" autocomplete="organization" />
                <x-input-error :messages="$errors->get('shop_name')" />

                <x-input-label for="location" value="Shop Location" />
                <x-text-input id="location" type="text" name="location" :value="old('location')" placeholder="e.g. Rawis, Virac, Catanduanes" />
                <x-input-error :messages="$errors->get('location')" />

                <x-input-label value="Pin Your Shop on the Map" />
                <p class="vb-muted" style="margin-bottom:8px">Tap the map to drop a pin at your shop's exact spot.</p>
                <div id="shop-map" x-effect="role === 'shop' && window.initShopMap && window.initShopMap()" class="vb-map" style="height:240px"></div>
                <button type="button" id="use-current-location" class="vb-link" style="margin-top:8px;background:none;border:0;cursor:pointer;font-size:13px">Use my current location</button>
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                <x-input-error :messages="$errors->get('latitude')" />
                <x-input-error :messages="$errors->get('longitude')" />
            </div>
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Password" />

            <x-text-input id="password"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="Confirm Password" />

            <x-text-input id="password_confirmation"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit" class="vb-btn" style="margin-top:22px">Sign Up</button>

        <x-social-login note="Signing up with Google or Facebook creates a Pet Owner account." />

        <p class="vb-muted" style="text-align:center;margin-top:18px">
            Already have an account? <a href="{{ route('login') }}" class="vb-link">Log In</a>
        </p>
    </form>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            let map, marker;

            window.initShopMap = function () {
                if (map) {
                    setTimeout(() => map.invalidateSize(), 150);
                    return;
                }

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');

                // Default center: Virac, Catanduanes. Overridden by an existing old() value if present.
                const startLat = parseFloat(latInput.value) || 13.5833;
                const startLng = parseFloat(lngInput.value) || 124.2333;

                map = L.map('shop-map').setView([startLat, startLng], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 19,
                }).addTo(map);

                function setPin(lat, lng) {
                    latInput.value = lat.toFixed(7);
                    lngInput.value = lng.toFixed(7);

                    if (marker) {
                        marker.setLatLng([lat, lng]);
                    } else {
                        marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                        marker.on('dragend', () => {
                            const pos = marker.getLatLng();
                            setPin(pos.lat, pos.lng);
                        });
                    }
                }

                if (latInput.value && lngInput.value) {
                    setPin(startLat, startLng);
                }

                map.on('click', (e) => setPin(e.latlng.lat, e.latlng.lng));

                setTimeout(() => map.invalidateSize(), 150);
            };

            document.getElementById('use-current-location').addEventListener('click', function () {
                if (!navigator.geolocation) {
                    alert('Your browser does not support location detection.');
                    return;
                }
                navigator.geolocation.getCurrentPosition((pos) => {
                    if (map) {
                        map.setView([pos.coords.latitude, pos.coords.longitude], 16);
                        map.fire('click', { latlng: L.latLng(pos.coords.latitude, pos.coords.longitude) });
                    }
                }, () => alert('Could not get your location. Please pin it manually.'));
            });
        })();
    </script>
</x-guest-layout>
