<x-app-layout :back="route('dashboard')">
    <x-slot name="header"><h1>Bookings</h1></x-slot>

    @if ($bookings->isEmpty())
        <div class="vb-card cl-empty">
            <div class="ok"><x-icon name="calendar" /></div>
            <h3>No bookings yet</h3>
            <p class="vb-muted">Once a pet owner books one of your vets, it'll show up here.</p>
        </div>
    @else
        @php
            $known = ['pending', 'confirmed', 'arrived', 'completed'];
            $counts = [
                'all' => $bookings->count(),
                'pending' => $bookings->where('status', 'pending')->count(),
                'confirmed' => $bookings->where('status', 'confirmed')->count(),
                'arrived' => $bookings->where('status', 'arrived')->count(),
                'completed' => $bookings->where('status', 'completed')->count(),
            ];
            $counts['other'] = $counts['all'] - $counts['pending'] - $counts['confirmed'] - $counts['arrived'] - $counts['completed'];
            $tabs = ['all' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'arrived' => 'Arrived', 'completed' => 'Completed', 'other' => 'Cancelled / other'];
        @endphp

        <div class="cl-tabs" id="cl-tabs">
            @foreach ($tabs as $key => $label)
                @if ($key !== 'other' || $counts['other'] > 0)
                    <button type="button" data-tab="{{ $key }}" class="{{ $key === 'all' ? 'on' : '' }}">{{ $label }} <i>{{ $counts[$key] }}</i></button>
                @endif
            @endforeach
        </div>

        <div class="cl-books" id="cl-books">
            @foreach ($bookings as $booking)
                @php
                    $d = \Carbon\Carbon::parse($booking->booking_date);
                    $grp = in_array($booking->status, $known) ? $booking->status : 'other';
                @endphp
                <div class="vb-card cl-book {{ $grp }}" data-group="{{ $grp }}">
                    <div class="vb-appt">
                        <div class="vb-date"><span>{{ strtoupper($d->format('M')) }}</span><b>{{ $d->format('j') }}</b><span>{{ strtoupper($d->format('D')) }}</span></div>
                        <div style="flex:1;min-width:0">
                            <h3>{{ $booking->pet_name }} <span class="vb-muted">({{ $booking->pet_type }})</span></h3>
                            <p class="meta">{{ $booking->service }} · {{ \Carbon\Carbon::parse($booking->booking_time)->format('g:i A') }}</p>
                            <p class="meta">{{ $booking->veterinarian->name ?? 'N/A' }}</p>
                            @if ($booking->wasReassigned())
                                <p class="meta" style="color:var(--blue);font-weight:600">🔁 Moved from {{ $booking->originalVeterinarian->name ?? 'another vet' }} ({{ $booking->reassign_reason }})</p>
                            @elseif ($booking->needsReschedule())
                                <p class="meta" style="color:var(--bad);font-weight:600">⚠️ {{ $booking->reassign_reason }}</p>
                            @elseif ($booking->reassign_reason)
                                <p class="meta" style="color:var(--bad);font-weight:600">🚨 {{ $booking->reassign_reason }}</p>
                            @endif
                            <p class="meta">{{ $booking->user->name ?? $booking->owner_name }} · {{ $booking->contact_number }}</p>
                        </div>
                        <span class="vb-pill {{ $booking->status }}">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span>
                    </div>

                    @if (in_array($booking->status, ['pending', 'confirmed', 'arrived']))
                        <div class="cl-btns">
                            @if ($booking->status === 'pending')
                                <form action="{{ route('shop.bookings.accept', $booking->id) }}" method="POST">
                                    @csrf
                                    <button class="vb-btn sm">Accept</button>
                                </form>
                                <form action="{{ route('shop.bookings.reject', $booking->id) }}" method="POST">
                                    @csrf
                                    <button onclick="return confirm('Reject this booking?')" class="vb-btn bad sm">Reject</button>
                                </form>
                            @elseif ($booking->status === 'confirmed')
                                <form action="{{ route('shop.bookings.arrived', $booking->id) }}" method="POST" class="full">
                                    @csrf
                                    <button class="vb-btn sm">Mark Arrived</button>
                                </form>
                            @elseif ($booking->status === 'arrived')
                                <form action="{{ route('shop.bookings.complete', $booking->id) }}" method="POST" class="full">
                                    @csrf
                                    <button class="vb-btn warn sm">Mark Complete</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="vb-card cl-empty" id="cl-none" hidden>
            <h3>Nothing here</h3>
            <p class="vb-muted">No bookings in this group.</p>
        </div>

        <script>
            (function () {
                var tabs = document.querySelectorAll('#cl-tabs button');
                var cards = document.querySelectorAll('#cl-books .cl-book');
                var none = document.getElementById('cl-none');
                tabs.forEach(function (t) {
                    t.addEventListener('click', function () {
                        var key = t.getAttribute('data-tab'), shown = 0;
                        tabs.forEach(function (x) { x.classList.toggle('on', x === t); });
                        cards.forEach(function (c) {
                            var show = key === 'all' || c.getAttribute('data-group') === key;
                            c.style.display = show ? '' : 'none';
                            if (show) shown++;
                        });
                        none.hidden = shown !== 0;
                    });
                });
            })();
        </script>
    @endif
</x-app-layout>
