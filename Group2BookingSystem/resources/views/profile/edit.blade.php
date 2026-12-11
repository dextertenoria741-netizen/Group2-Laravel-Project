<x-app-layout :back="route('dashboard')" narrow="1">
    <x-slot name="header"><h1>Profile</h1></x-slot>

    @php $coverPhoto = auth()->user()->profile_photo_path ? asset('storage/' . auth()->user()->profile_photo_path) : null; @endphp
    @if (auth()->user()->role !== 'shop')
        <div class="pt-profile">
            <span style="overflow:hidden">@if ($coverPhoto)<img src="{{ $coverPhoto }}" alt="" style="width:100%;height:100%;object-fit:cover">@else{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}@endif</span>
            <b>{{ auth()->user()->name }}</b>
            <small>{{ auth()->user()->email }}</small>
        </div>
    @else
        @php $clinicName = auth()->user()->shop_name ?: auth()->user()->name; @endphp
        <div class="cl-cover">
            <span style="overflow:hidden">@if ($coverPhoto)<img src="{{ $coverPhoto }}" alt="" style="width:100%;height:100%;object-fit:cover">@else{{ mb_strtoupper(mb_substr($clinicName, 0, 1)) }}@endif</span>
            <b>{{ $clinicName }}</b>
            <small>{{ auth()->user()->email }}</small>
        </div>
    @endif

    <div class="vb-list">
        <div class="vb-card">@include('profile.partials.update-profile-information-form')</div>
        <div class="vb-card">@include('profile.partials.update-password-form')</div>
        <div class="vb-card">@include('profile.partials.delete-user-form')</div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="vb-btn ghost"><x-icon name="logout" style="width:18px;height:18px" /> Log Out</button>
        </form>
    </div>
</x-app-layout>
