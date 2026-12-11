@php
    $photoUrl = $user->profile_photo_path ? asset('storage/' . $user->profile_photo_path) : null;
    $photoInitial = mb_strtoupper(mb_substr($user->role === 'shop' ? ($user->shop_name ?: $user->name) : $user->name, 0, 1));
@endphp
<style>
    .pf-photo { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    .pf-avatar { flex: none; display: grid; place-items: center; width: 84px; height: 84px; border-radius: 50%; overflow: hidden;
        background: #0f7a55; color: #fff; font-size: 34px; font-weight: 800; }
    .pf-avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pf-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .pf-pick { display: inline-flex; align-items: center; padding: 9px 16px; border-radius: 999px; border: 1.5px solid #0f7a55; background: #fff;
        color: #0f7a55; font: 700 13px 'Inter', sans-serif; cursor: pointer; }
    .pf-pick input { position: absolute; opacity: 0; width: 0; height: 0; }
    .pf-save { display: none; padding: 9px 16px; border-radius: 999px; border: 0; background: #0f7a55; color: #fff; font: 700 13px 'Inter', sans-serif; cursor: pointer; }
    .pf-remove { background: none; border: 0; cursor: pointer; padding: 6px; font: 600 13px 'Inter', sans-serif; color: #c2410c; }
    .pf-note { margin: 8px 0 0; font-size: 12px; color: #66756f; }
</style>
<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">{{ __('Profile Photo') }}</h2>
    </header>

    <div class="pf-photo" style="margin-top:14px">
        <div class="pf-avatar" id="pf-preview">
            @if ($photoUrl)
                <img src="{{ $photoUrl }}" alt="Profile photo">
            @else
                {{ $photoInitial }}
            @endif
        </div>

        <div>
            <form method="post" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" class="pf-btns">
                @csrf
                <label class="pf-pick">
                    {{ $photoUrl ? 'Change photo' : 'Choose photo' }}
                    <input type="file" name="photo" id="pf-file" accept="image/png,image/jpeg,image/webp" required>
                </label>
                <button type="submit" class="pf-save" id="pf-save">Upload</button>
            </form>

            @if ($photoUrl)
                <form method="post" action="{{ route('profile.photo.destroy') }}" onsubmit="return confirm('Remove your profile photo?')">
                    @csrf
                    @method('delete')
                    <button type="submit" class="pf-remove">Remove photo</button>
                </form>
            @endif
        </div>
    </div>
    <p class="pf-note">JPG, PNG or WEBP, up to 2 MB.</p>
    <x-input-error class="mt-2" :messages="$errors->get('photo')" />

    @if (session('status') === 'photo-updated')
        <p class="text-sm text-gray-600" style="margin-top:8px">{{ __('Photo updated.') }}</p>
    @elseif (session('status') === 'photo-removed')
        <p class="text-sm text-gray-600" style="margin-top:8px">{{ __('Photo removed.') }}</p>
    @endif

    <script>
        (function () {
            var f = document.getElementById('pf-file');
            f.addEventListener('change', function () {
                if (!f.files || !f.files[0]) return;
                var r = new FileReader();
                r.onload = function (e) {
                    document.getElementById('pf-preview').innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                };
                r.readAsDataURL(f.files[0]);
                document.getElementById('pf-save').style.display = 'inline-flex';
            });
        })();
    </script>
</section>

<hr style="border:0;border-top:1px solid #e3ebe8;margin:24px 0">

<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

@if ($user->role === 'shop')
    <section class="mt-8">
        <header>
            <h2 class="text-lg font-medium text-gray-900">{{ __('Shop Details & Location') }}</h2>
            <p class="mt-1 text-sm text-gray-600">{{ __('Customers see this name, address, and map pin when browsing shops.') }}</p>
        </header>

        <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
            @csrf
            @method('patch')
            <input type="hidden" name="name" value="{{ $user->name }}">
            <input type="hidden" name="email" value="{{ $user->email }}">

            <div>
                <x-input-label for="shop_name" :value="__('Shop Name')" />
                <x-text-input id="shop_name" name="shop_name" type="text" class="mt-1 block w-full" :value="old('shop_name', $user->shop_name)" required />
                <x-input-error class="mt-2" :messages="$errors->get('shop_name')" />
            </div>

            <div>
                <x-input-label for="location" :value="__('Shop Location (address)')" />
                <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $user->location)" placeholder="e.g. Rawis, Virac, Catanduanes" required />
                <x-input-error class="mt-2" :messages="$errors->get('location')" />
            </div>

            <div>
                <x-input-label :value="__('Pin Your Shop on the Map')" />
                <p class="text-xs text-gray-500 mb-1.5">Click the map to drop or move the pin at your shop's exact spot.</p>
                <div id="shop-map" style="height: 260px;" class="rounded-md border border-gray-200 bg-gray-50"></div>
                <button type="button" id="use-current-location" class="mt-2 text-xs underline text-gray-600">
                    Use my current location
                </button>
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $user->latitude) }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $user->longitude) }}">
                <x-input-error class="mt-2" :messages="$errors->get('latitude')" />
            </div>

            <x-primary-button>{{ __('Save Shop Details') }}</x-primary-button>
        </form>
    </section>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const startLat = parseFloat(latInput.value) || 13.5833;
            const startLng = parseFloat(lngInput.value) || 124.2333;

            const map = L.map('shop-map').setView([startLat, startLng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);

            let marker;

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

            document.getElementById('use-current-location').addEventListener('click', function () {
                if (!navigator.geolocation) {
                    alert('Your browser does not support location detection.');
                    return;
                }
                navigator.geolocation.getCurrentPosition((pos) => {
                    map.setView([pos.coords.latitude, pos.coords.longitude], 16);
                    setPin(pos.coords.latitude, pos.coords.longitude);
                }, () => alert('Could not get your location. Please pin it manually.'));
            });
        })();
    </script>
@endif
