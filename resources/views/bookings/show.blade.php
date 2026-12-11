@php
    $d = \Carbon\Carbon::parse($booking->booking_date);
    $shop = $booking->veterinarian->owner ?? null;
@endphp
<x-app-layout :back="route('bookings.index')" narrow="1">
    <x-slot name="header"><h1>Book an Appointment</h1></x-slot>

    <div class="vb-wiz">
        <div class="vb-steps">
            @foreach (['Service', 'Date & Time', 'Details', 'Confirmation'] as $i => $label)
                <div class="vb-step done {{ $i === 3 ? 'on' : '' }}"><i>{{ $i + 1 }}</i><span>{{ $label }}</span></div>
            @endforeach
        </div>

        <div class="vb-done">
            <div class="ok"><x-icon name="check" /></div>
            @if ($booking->status === 'cancelled')
                <h2>Appointment Cancelled</h2>
                <p class="vb-muted">This appointment is no longer active.</p>
            @else
                <h2>{{ $booking->status === 'pending' ? 'Request Sent!' : 'Appointment '.ucfirst(str_replace('_', ' ', $booking->status)) }}</h2>
                <p class="vb-muted">{{ $booking->status === 'pending' ? 'Waiting for the clinic to confirm your booking.' : 'We look forward to seeing you.' }}</p>
            @endif
        </div>

        <div class="vb-card vb-sum pt-ticket">
            <div class="vb-row" style="justify-content:space-between">
                <div><b style="font-size:17px">{{ $booking->pet_name }}</b><p class="vb-muted">{{ $booking->service }} · {{ $booking->pet_type }}</p></div>
                <span class="vb-pill {{ $booking->status }}">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span>
            </div>
            <div class="r"><x-icon name="calendar" /> {{ $d->format('M j, Y') }} ({{ $d->format('D') }}) · {{ \Carbon\Carbon::parse($booking->booking_time)->format('g:i A') }}</div>
            <div class="r"><x-icon name="pin" /> <span>{{ $shop->shop_name ?? $shop->name ?? 'Clinic' }}<br><span class="vb-muted">{{ $shop->location ?? '' }}</span></span></div>
            <div class="r"><x-icon name="steth" /> <span>{{ $booking->veterinarian->name ?? 'N/A' }}<br><span class="vb-muted">{{ $booking->veterinarian->specialty ?? 'Veterinarian' }}</span></span></div>
        </div>

        @if ($booking->wasReassigned())
            <div class="vb-remind" style="margin-bottom:12px">
                <x-icon name="bell" style="width:22px;height:22px;flex:none" />
                <div><b>Your vet was changed</b><br>The clinic had an emergency, so your appointment (same date and time) was moved from {{ $booking->originalVeterinarian->name ?? 'your original vet' }} to {{ $booking->veterinarian->name ?? 'another vet' }}.</div>
            </div>
        @elseif ($booking->needsReschedule())
            <div class="vb-remind" style="margin-bottom:12px">
                <x-icon name="bell" style="width:22px;height:22px;flex:none" />
                <div><b>Rescheduling needed</b><br>The clinic had an emergency and no other vet was free at your time. They will contact you to reschedule.</div>
            </div>
        @endif

        <div class="vb-remind">
            <x-icon name="bell" style="width:22px;height:22px;flex:none" />
            <div><b>Status updates</b><br>Check My Appointments to see when the clinic accepts your booking.</div>
        </div>

        <div class="vb-stick">
            <a href="{{ route('bookings.index') }}" class="vb-btn">View My Appointments</a>
            <a href="{{ route('dashboard') }}" class="vb-btn ghost" style="margin-top:8px">Back to Home</a>
        </div>
    </div>
</x-app-layout>
