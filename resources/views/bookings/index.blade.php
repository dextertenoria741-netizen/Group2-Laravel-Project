@php
    $active = $bookings->filter(fn ($b) => in_array($b->status, ['pending', 'confirmed', 'arrived']));
    $past = $bookings->reject(fn ($b) => in_array($b->status, ['pending', 'confirmed', 'arrived']));
@endphp
<x-app-layout :back="route('dashboard')">
    <x-slot name="header"><h1>My Appointments</h1></x-slot>

    @if ($bookings->isEmpty())
        <div class="vb-card vb-empty">
            <h3>No appointments yet</h3>
            <p class="vb-muted" style="margin-bottom:14px">Pick a clinic and grab a time that works for you.</p>
            <a href="{{ route('bookings.create') }}" class="vb-btn sm" style="display:inline-flex">Book an Appointment</a>
        </div>
    @else
        <div x-data="{ tab: '{{ $active->isNotEmpty() ? 'up' : 'past' }}' }">
        <div class="pt-tabs">
            <button type="button" :class="{ on: tab === 'up' }" @click="tab = 'up'">Upcoming ({{ $active->count() }})</button>
            <button type="button" :class="{ on: tab === 'past' }" @click="tab = 'past'">Past &amp; Cancelled ({{ $past->count() }})</button>
        </div>
        @foreach ([['up', $active], ['past', $past]] as [$key, $list])
            <div x-show="tab === '{{ $key }}'">
            @if ($list->isEmpty())
                <div class="vb-card vb-empty"><h3>Nothing here</h3></div>
            @else
                <div class="vb-list">
                    @foreach ($list as $booking)
                        @php $d = \Carbon\Carbon::parse($booking->booking_date); @endphp
                        <div class="vb-card pt-status {{ $booking->status }}">
                            <a href="{{ route('bookings.show', $booking) }}" class="vb-appt">
                                <div class="vb-date"><span>{{ strtoupper($d->format('M')) }}</span><b>{{ $d->format('j') }}</b><span>{{ strtoupper($d->format('D')) }}</span></div>
                                <div style="flex:1;min-width:0">
                                    <h3>{{ $booking->pet_name }} <span class="vb-muted">· {{ $booking->service }}</span></h3>
                                    <p class="meta">🕙 {{ \Carbon\Carbon::parse($booking->booking_time)->format('g:i A') }} · {{ $booking->veterinarian->name ?? 'N/A' }}</p>
                                    <p class="meta">{{ $booking->veterinarian->owner->shop_name ?? $booking->veterinarian->owner->name ?? '' }}</p>
                                    @if ($booking->wasReassigned())
                                        <p class="meta" style="color:var(--blue);font-weight:600">Your vet was changed because of an emergency. Same time, now with {{ $booking->veterinarian->name }}.</p>
                                    @elseif ($booking->needsReschedule())
                                        <p class="meta" style="color:var(--bad);font-weight:600">The clinic had an emergency and will contact you to reschedule.</p>
                                    @endif
                                </div>
                                <span class="vb-pill {{ $booking->status }}">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span>
                            </a>
                            @if (! in_array($booking->status, ['completed', 'cancelled', 'no_show']))
                                <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" style="margin-top:12px">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Cancel this booking?')" class="vb-btn sm bad">Cancel appointment</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
            </div>
        @endforeach
        </div>
    @endif
</x-app-layout>
