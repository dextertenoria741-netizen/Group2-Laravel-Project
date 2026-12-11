<x-app-layout :back="route('veterinarians.index')" narrow="1">
    <x-slot name="header"><h1>Add Veterinarian</h1></x-slot>

    <form action="{{ route('veterinarians.store') }}" method="POST" class="cl-stack">
        @csrf

        <div class="vb-card">
            <div class="cl-fh"><span class="ic"><x-icon name="steth" /></span> Vet Details</div>

            <div>
                <x-input-label value="Name" />
                <x-text-input type="text" name="name" :value="old('name')" />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label value="Specialty" />
                <x-text-input type="text" name="specialty" :value="old('specialty')" placeholder="e.g. Small animals, surgery" />
                <x-input-error :messages="$errors->get('specialty')" />
            </div>
        </div>

        <div class="vb-card">
            <div class="cl-fh"><span class="ic"><x-icon name="calendar" /></span> Schedule</div>

            <div>
                <x-input-label value="Available Days" />
                <div class="cl-days">
                    @foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                        <label class="cl-pick">
                            <input type="checkbox" name="days[]" value="{{ $day }}" {{ in_array($day, (array) old('days', [])) ? 'checked' : '' }}>
                            <span>{{ $day }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('days')" />
            </div>

            <div class="vb-grid2" style="margin-top:14px">
                <div>
                    <x-input-label value="Available From" />
                    <x-text-input type="time" name="available_from" :value="old('available_from')" />
                    <x-input-error :messages="$errors->get('available_from')" />
                </div>
                <div>
                    <x-input-label value="Available To" />
                    <x-text-input type="time" name="available_to" :value="old('available_to')" />
                    <x-input-error :messages="$errors->get('available_to')" />
                </div>
            </div>
        </div>

        <div class="cl-formbar">
            <x-primary-button style="flex:1">Add Veterinarian</x-primary-button>
            <a href="{{ route('veterinarians.index') }}" class="vb-link">Cancel</a>
        </div>
    </form>
</x-app-layout>
