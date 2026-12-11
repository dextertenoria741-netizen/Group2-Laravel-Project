<x-app-layout :back="route('veterinarians.index')" narrow="1">
    <x-slot name="header"><h1>Edit Veterinarian</h1></x-slot>

    @php $currentDays = array_map('trim', explode(',', $veterinarian->available_days)); @endphp

    <form action="{{ route('veterinarians.update', $veterinarian->id) }}" method="POST" class="cl-stack">
        @csrf
        @method('PUT')

        <div class="vb-card">
            <div class="cl-fh"><span class="ic"><x-icon name="steth" /></span> Vet Details</div>

            <div>
                <x-input-label value="Name" />
                <x-text-input type="text" name="name" :value="old('name', $veterinarian->name)" />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label value="Specialty" />
                <x-text-input type="text" name="specialty" :value="old('specialty', $veterinarian->specialty)" />
            </div>

            <label class="vb-check">
                <input type="checkbox" name="is_active" value="1" {{ $veterinarian->is_active ? 'checked' : '' }} style="accent-color:#0f7a55">
                Active (visible to customers for booking)
            </label>
        </div>

        <div class="vb-card">
            <div class="cl-fh"><span class="ic"><x-icon name="calendar" /></span> Schedule</div>

            <div>
                <x-input-label value="Available Days" />
                <div class="cl-days">
                    @foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                        <label class="cl-pick">
                            <input type="checkbox" name="days[]" value="{{ $day }}" {{ in_array($day, $currentDays) ? 'checked' : '' }}>
                            <span>{{ $day }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('days')" />
            </div>

            <div class="vb-grid2" style="margin-top:14px">
                <div>
                    <x-input-label value="Available From" />
                    <x-text-input type="time" name="available_from" :value="old('available_from', $veterinarian->available_from)" />
                </div>
                <div>
                    <x-input-label value="Available To" />
                    <x-text-input type="time" name="available_to" :value="old('available_to', $veterinarian->available_to)" />
                </div>
            </div>
        </div>

        <div class="cl-formbar">
            <x-primary-button style="flex:1">Save Changes</x-primary-button>
            <a href="{{ route('veterinarians.index') }}" class="vb-link">Cancel</a>
        </div>
    </form>
</x-app-layout>
