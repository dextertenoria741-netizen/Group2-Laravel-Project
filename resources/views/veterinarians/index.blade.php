<x-app-layout :back="route('dashboard')">
    <x-slot name="header"><h1>My Veterinarians</h1></x-slot>
    <x-slot name="action">
        <a href="{{ route('veterinarians.create') }}" class="vb-btn sm"><x-icon name="plus" style="width:16px;height:16px" /> Add</a>
    </x-slot>

    @if ($veterinarians->isEmpty())
        <div class="vb-card cl-empty">
            <div class="ok"><x-icon name="steth" /></div>
            <h3>No veterinarians yet</h3>
            <p class="vb-muted" style="margin-bottom:14px">Add your first vet so customers can start booking with your clinic.</p>
            <a href="{{ route('veterinarians.create') }}" class="vb-btn sm" style="display:inline-flex">Add Veterinarian</a>
        </div>
    @else
        <div class="cl-vets">
            @foreach ($veterinarians as $vet)
                <div class="vb-card cl-vet">
                    <div class="cl-vet-head">
                        <div class="cl-avatar {{ $vet->is_active ? '' : 'off' }}">{{ mb_strtoupper(mb_substr($vet->name, 0, 1)) }}</div>
                        <div class="nm">
                            <b>{{ $vet->name }}</b>
                            <span class="sp">{{ $vet->specialty ?: 'General practice' }}</span>
                        </div>
                        <span class="vb-pill {{ $vet->is_active ? 'confirmed' : 'completed' }}">{{ $vet->is_active ? 'Active' : 'Inactive' }}</span>
                    </div>

                    <div class="cl-tags">
                        @foreach (array_filter(array_map('trim', explode(',', $vet->available_days))) as $day)
                            <span class="cl-tag">{{ $day }}</span>
                        @endforeach
                    </div>
                    <div class="cl-hours">
                        <x-icon name="clock" />
                        {{ \Carbon\Carbon::parse($vet->available_from)->format('g:i A') }} – {{ \Carbon\Carbon::parse($vet->available_to)->format('g:i A') }}
                    </div>

                    @if ($vet->is_active)
                        <div class="cl-presence">
                            <span class="st"><i class="cl-dot {{ $vet->isInShop() ? 'on' : '' }}"></i> {{ $vet->isInShop() ? 'In shop' : 'Not in shop' }}</span>
                            @if ($vet->isInShop())
                                <form action="{{ route('shop.veterinarians.checkout', $vet->id) }}" method="POST">
                                    @csrf
                                    <button class="vb-btn ghost sm">Check out</button>
                                </form>
                            @else
                                <form action="{{ route('shop.veterinarians.checkin', $vet->id) }}" method="POST">
                                    @csrf
                                    <button class="vb-btn sm">Check in</button>
                                </form>
                            @endif
                        </div>
                    @endif

                    <div class="cl-acts">
                        <a href="{{ route('veterinarians.edit', $vet->id) }}" class="vb-btn ghost sm">Edit</a>
                        @if ($vet->is_active)
                            <a href="{{ route('shop.emergency.create', $vet->id) }}" class="vb-btn bad sm">🚨 Emergency</a>
                        @else
                            <span></span>
                        @endif
                        <form action="{{ route('veterinarians.destroy', $vet->id) }}" method="POST" class="full" style="text-align:center" onsubmit="return confirm('Remove this veterinarian?')">
                            @csrf
                            @method('DELETE')
                            <button class="cl-remove" type="submit">Remove veterinarian</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
