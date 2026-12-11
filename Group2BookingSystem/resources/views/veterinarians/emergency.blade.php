<x-app-layout :back="route('veterinarians.index')" narrow="1">
    <x-slot name="header"><h1>Emergency Surgery</h1></x-slot>

    <form action="{{ route('shop.emergency.store', $veterinarian->id) }}" method="POST" class="cl-stack"
          onsubmit="return confirm('Start emergency surgery and move affected appointments?')">
        @csrf

        <div class="cl-alert">
            <span class="big">🚨</span>
            <div>
                <h2>{{ $veterinarian->name }} is being pulled into emergency surgery</h2>
                <p>Appointments that overlap the surgery time will be moved to another vet who is checked in and free.</p>
            </div>
        </div>

        <div class="cl-affected">
            <b>{{ $affectedCount }}</b>
            <span>active appointment(s) today may be affected.</span>
        </div>

        @if ($backups->isEmpty())
            <div class="cl-backup no">
                <b>No other vet is checked in.</b>
                <p>Appointments can't be moved automatically. Check in a vet first from My Veterinarians, otherwise they will be flagged "needs rescheduling".</p>
            </div>
        @else
            <div class="cl-backup ok">
                <b>Available backups (in shop)</b>
                <div class="cl-names">
                    @foreach ($backups as $backup)
                        <span>{{ $backup->name }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="vb-card">
            <div class="cl-fh"><span class="ic"><x-icon name="clock" /></span> Surgery time</div>
            <div class="vb-grid2">
                <div>
                    <x-input-label value="Surgery starts at" />
                    <x-text-input type="time" name="start_time" :value="old('start_time', now()->format('H:i'))" />
                    <x-input-error :messages="$errors->get('start_time')" />
                </div>
                <div>
                    <x-input-label value="Expected duration" />
                    <select name="duration_minutes" class="vb-select">
                        @foreach ([60 => '1 hour', 120 => '2 hours', 180 => '3 hours', 240 => '4 hours'] as $mins => $label)
                            <option value="{{ $mins }}" @selected(old('duration_minutes', 120) == $mins)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('duration_minutes')" />
                </div>
            </div>
        </div>

        <div class="vb-card">
            <div class="cl-fh"><span class="ic"><x-icon name="user" /></span> Emergency patient</div>
            <div class="vb-grid2">
                <div>
                    <x-input-label value="Pet name" />
                    <x-text-input type="text" name="pet_name" :value="old('pet_name')" />
                    <x-input-error :messages="$errors->get('pet_name')" />
                </div>
                <div>
                    <x-input-label value="Pet type" />
                    <select name="pet_type" class="vb-select">
                        @foreach (config('vet.pet_types') as $type)
                            <option value="{{ $type }}" @selected(old('pet_type', 'Dog') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('pet_type')" />
                </div>
            </div>

            <div class="vb-grid2">
                <div>
                    <x-input-label value="Owner name (optional)" />
                    <x-text-input type="text" name="owner_name" :value="old('owner_name')" />
                </div>
                <div>
                    <x-input-label value="Contact number (optional)" />
                    <x-text-input type="text" name="contact_number" :value="old('contact_number')" />
                </div>
            </div>
        </div>

        <div class="cl-formbar">
            <button class="vb-btn bad" style="flex:1">🚨 Start emergency &amp; reassign</button>
            <a href="{{ route('veterinarians.index') }}" class="vb-link">Cancel</a>
        </div>
    </form>
</x-app-layout>
