@php
    $backUrl = $selectedShop ? route('shops.show', $selectedShop) : route('dashboard');
    $startStep = 1;
    if ($errors->any()) {
        $startStep = ($errors->has('veterinarian_id') || $errors->has('booking_date') || $errors->has('booking_time')) ? 2 : 3;
        if ($errors->has('service')) $startStep = 1;
    }
    $payload = $selectedShop ? [
        'availabilityUrl' => url('/veterinarians'),
        'startStep' => $startStep,
        'services' => array_values(config('vet.services')),
        'vets' => $veterinarians->map(fn ($v) => [
            'id' => (string) $v->id,
            'name' => $v->name,
            'specialty' => $v->specialty ?: 'General practice',
            'days' => array_map('trim', explode(',', $v->available_days ?? '')),
        ])->values(),
        'old' => [
            'service' => old('service'),
            'vet' => old('veterinarian_id'),
            'date' => old('booking_date'),
            'time' => old('booking_time'),
            'owner' => old('owner_name', auth()->user()->name),
            'contact' => old('contact_number'),
            'pet' => old('pet_name'),
            'petType' => old('pet_type', 'Dog'),
        ],
        'petTypes' => config('vet.pet_types'),
    ] : null;
@endphp
<x-app-layout :back="$backUrl" narrow="1">
    <x-slot name="header"><h1>Book an Appointment</h1></x-slot>

@if (! $selectedShop)
    {{-- ========== Step 0: choose a clinic ========== --}}
    <p class="vb-muted" style="margin-bottom:12px">First, choose the clinic you'd like to visit.</p>
    <div class="vb-list">
        @forelse ($shops as $shop)
            <a href="{{ route('bookings.create', ['shop' => $shop->id]) }}" class="vb-card vb-clinic" style="margin-top:0">
                <div class="thumb"><x-icon name="paw" /></div>
                <div style="flex:1;min-width:0">
                    <h3>{{ $shop->shop_name ?? $shop->name }}</h3>
                    <p class="vb-muted">📍 {{ $shop->location ?? 'Location not provided' }}</p>
                </div>
                <x-icon name="chev" style="width:18px;height:18px;color:#9db0a8" />
            </a>
        @empty
            <div class="vb-card vb-empty"><h3>No clinics yet</h3><p class="vb-muted">No vet shops have registered yet.</p></div>
        @endforelse
    </div>
    <p class="vb-muted" style="margin-top:14px;text-align:center">Not sure? <a class="vb-link" href="{{ route('shops.index') }}">Browse clinics on the map</a></p>

@elseif ($veterinarians->isEmpty())
    <div class="vb-card vb-empty">
        <h3>{{ $selectedShop->shop_name ?? $selectedShop->name }}</h3>
        <p class="vb-muted" style="margin-bottom:14px">This clinic has no available veterinarians right now.</p>
        <a href="{{ route('bookings.create') }}" class="vb-btn sm" style="display:inline-flex">Choose another clinic</a>
    </div>

@else
    <script>window.__vbWizard = @json($payload);</script>

    <div class="vb-wiz" x-data="wizard()" x-cloak>
        <p class="vb-muted" style="margin-bottom:10px">📍 {{ $selectedShop->shop_name ?? $selectedShop->name }} · <a class="vb-link" href="{{ route('bookings.create') }}">Change</a></p>

        {{-- Stepper --}}
        <div class="vb-steps">
            <template x-for="(label, i) in ['Service','Date & Time','Details','Confirmation']" :key="i">
                <div class="vb-step" :class="{ on: step === i + 1, done: step > i + 1 }">
                    <i x-text="i + 1"></i><span x-text="label"></span>
                </div>
            </template>
        </div>

        <form method="POST" action="{{ route('bookings.store') }}">
            @csrf
            <input type="hidden" name="service" :value="service">
            <input type="hidden" name="veterinarian_id" :value="vetId">
            <input type="hidden" name="booking_date" :value="date">
            <input type="hidden" name="booking_time" :value="time">
            <input type="hidden" name="pet_type" :value="finalType">

            {{-- ===== Step 1: service ===== --}}
            <section x-show="step === 1">
                <div class="vb-h2" style="margin-top:4px">Choose a service for your pet</div>
                <template x-for="s in services" :key="s.value">
                    <button type="button" class="vb-opt" :class="{ on: service === s.value }" @click="service = s.value">
                        <i class="pt-svc" x-text="serviceIcon(s.label)"></i>
                        <div style="flex:1">
                            <b x-text="s.label"></b>
                            <span x-text="s.mins + ' mins · ' + price(s)"></span>
                        </div>
                        <span class="tick"><x-icon name="check" style="width:15px;height:15px" /></span>
                    </button>
                </template>
                <div class="vb-stick">
                    <button type="button" class="vb-btn" :disabled="!service" @click="step = 2">Continue</button>
                </div>
            </section>

            {{-- ===== Step 2: vet + date + time ===== --}}
            <section x-show="step === 2">
                <div class="vb-h2" style="margin-top:4px">Choose a veterinarian</div>
                <div class="vb-chips">
                    <template x-for="v in vets" :key="v.id">
                        <button type="button" class="vb-chip" :class="{ on: vetId === v.id }" @click="pickVet(v.id)">
                            <span x-text="v.name"></span>
                        </button>
                    </template>
                </div>
                <p class="vb-muted" style="margin-top:8px" x-show="vet" x-text="vet ? vet.specialty + ' · works ' + vet.days.join(', ') : ''"></p>

                <div class="vb-h2">Select date &amp; time</div>
                <div class="vb-card vb-cal">
                    <div class="hd">
                        <button type="button" @click="shiftMonth(-1)" :disabled="!canPrev()"><x-icon name="chevl" style="width:16px;height:16px" /></button>
                        <span x-text="monthLabel()"></span>
                        <button type="button" @click="shiftMonth(1)"><x-icon name="chev" style="width:16px;height:16px" /></button>
                    </div>
                    <div class="grid">
                        <template x-for="d in ['SUN','MON','TUE','WED','THU','FRI','SAT']"><div class="dow" x-text="d"></div></template>
                        <template x-for="c in cells()" :key="c.key">
                            <div>
                                <button type="button" class="d" x-show="c.n" x-text="c.n" :disabled="c.disabled" :class="{ sel: c.iso === date }" @click="pickDate(c.iso)" style="width:100%"></button>
                            </div>
                        </template>
                    </div>
                    <p class="vb-muted" style="margin-top:8px" x-show="!vetId">Choose a veterinarian to see which days are open.</p>
                </div>

                <div class="vb-h2">Available time</div>
                <p class="vb-muted" x-show="!date">Pick a date to see open times.</p>
                <p class="vb-muted" x-show="date && loading">Loading available times…</p>
                <p class="vb-muted" x-show="date && !loading && msg" x-text="msg"></p>
                <div class="vb-slots">
                    <template x-for="s in slots" :key="s.time">
                        <button type="button" class="vb-slot" :class="{ on: time === s.time, brk: s.break }" :disabled="!s.available" @click="time = s.time" x-text="s.break ? 'Lunch Break' : s.label"></button>
                    </template>
                </div>
                @error('booking_time') <ul class="vb-err"><li>{{ $message }}</li></ul> @enderror

                <div class="vb-stick">
                    <button type="button" class="vb-btn" :disabled="!(vetId && date && time)" @click="step = 3">Continue</button>
                    <button type="button" class="vb-btn ghost" style="margin-top:8px" @click="step = 1">Back</button>
                </div>
            </section>

            {{-- ===== Step 3: details ===== --}}
            <section x-show="step === 3">
                <div class="vb-h2" style="margin-top:4px">Your details</div>

                @if ($errors->any())
                    <div class="vb-flash err" style="margin:0 0 12px">
                        @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
                    </div>
                @endif

                <div class="vb-card" style="background:var(--g-xl)">
                    <div class="vb-muted">Booking summary</div>
                    <b x-text="serviceLabel()"></b>
                    <p class="vb-muted" x-text="vet ? vet.name : ''"></p>
                    <p class="vb-muted" x-text="prettyDate() + ' · ' + timeLabel()"></p>
                </div>

                <label class="vb-label">Owner Name</label>
                <input class="vb-input" type="text" name="owner_name" x-model="owner" maxlength="255">

                <label class="vb-label">Contact Number</label>
                <input class="vb-input" type="text" name="contact_number" x-model="contact" maxlength="20" placeholder="09XX XXX XXXX">

                <label class="vb-label">Pet Name</label>
                <input class="vb-input" type="text" name="pet_name" x-model="pet" maxlength="255">

                <label class="vb-label">Pet Type</label>
                <div class="vb-chips">
                    <template x-for="t in petTypes" :key="t">
                        <button type="button" class="vb-chip" :class="{ on: petType === t }" @click="petType = t" x-text="petIcon(t) + ' ' + t"></button>
                    </template>
                </div>

                <div x-show="isOther" x-cloak style="margin-top:12px">
                    <label class="vb-label">What kind of pet is it?</label>
                    <input class="vb-input" type="text" x-model="otherType" maxlength="50" placeholder="e.g. Rabbit, Hamster, Turtle">
                    <div class="vb-chips" style="margin-top:8px">
                        <template x-for="s in ['Rabbit', 'Hamster', 'Guinea pig', 'Turtle', 'Fish', 'Snake']" :key="s">
                            <button type="button" class="vb-chip" :class="{ on: otherType.trim().toLowerCase() === s.toLowerCase() }" @click="otherType = s" x-text="s"></button>
                        </template>
                    </div>
                </div>

                <div class="vb-stick">
                    <button type="submit" class="vb-btn" :disabled="!(owner.trim() && contact.trim() && pet.trim() && (!isOther || otherType.trim()))">Confirm Booking</button>
                    <button type="button" class="vb-btn ghost" style="margin-top:8px" @click="step = 2">Back</button>
                </div>
            </section>
        </form>
    </div>

    <script>
        document.addEventListener('alpine:init', function () {
            Alpine.data('wizard', function () {
                const cfg = window.__vbWizard;
                const DOW = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                const pad = n => String(n).padStart(2, '0');
                const iso = (y, m, d) => y + '-' + pad(m + 1) + '-' + pad(d);
                const now = new Date();
                const todayIso = iso(now.getFullYear(), now.getMonth(), now.getDate());
                const knownTypes = cfg.petTypes.map(x => String(x).toLowerCase());
                const oldType = cfg.old.petType || 'Dog';
                const oldIsCustom = !knownTypes.includes(String(oldType).toLowerCase());

                return {
                    services: cfg.services, vets: cfg.vets, petTypes: cfg.petTypes,
                    step: cfg.startStep,
                    service: cfg.old.service || '',
                    vetId: cfg.old.vet ? String(cfg.old.vet) : (cfg.vets.length === 1 ? cfg.vets[0].id : ''),
                    date: cfg.old.date || '',
                    time: cfg.old.time || '',
                    owner: cfg.old.owner || '', contact: cfg.old.contact || '', pet: cfg.old.pet || '', petType: oldIsCustom ? 'Other' : oldType, otherType: oldIsCustom ? oldType : '',
                    slots: [], loading: false, msg: '',
                    year: now.getFullYear(), month: now.getMonth(),

                    init() {
                        if (this.date) {
                            const p = this.date.split('-');
                            this.year = +p[0]; this.month = +p[1] - 1;
                            this.loadSlots(true);
                        }
                    },
                    get isOther() { return String(this.petType).toLowerCase() === 'other'; },
                    get finalType() { return this.isOther ? (this.otherType.trim() || 'Other') : this.petType; },
                    get vet() { return this.vets.find(v => v.id === this.vetId) || null; },
                    price(s) { return s.price ? '₱' + Number(s.price).toLocaleString() : 'By consultation'; },
                    serviceIcon(label) {
                        const l = String(label).toLowerCase();
                        const map = [['vacc', '💉'], ['groom', '✂️'], ['dent', '🦷'], ['surg', '🏥'], ['deworm', '💊'], ['check', '🩺'], ['consult', '🩺']];
                        const hit = map.find(m => l.includes(m[0]));
                        return hit ? hit[1] : '🐾';
                    },
                    petIcon(t) { return { dog: '🐶', cat: '🐱', bird: '🐦', rabbit: '🐰', fish: '🐟' }[String(t).toLowerCase()] || '🐾'; },
                    serviceLabel() { const s = this.services.find(x => x.value === this.service); return s ? s.label : ''; },
                    prettyDate() {
                        if (!this.date) return '';
                        const p = this.date.split('-');
                        return new Date(+p[0], +p[1] - 1, +p[2]).toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
                    },
                    timeLabel() { const s = this.slots.find(x => x.time === this.time); return s ? s.label : this.time; },

                    monthLabel() { return new Date(this.year, this.month, 1).toLocaleDateString('en-US', { month: 'long', year: 'numeric' }); },
                    canPrev() { return this.year > now.getFullYear() || this.month > now.getMonth(); },
                    shiftMonth(n) {
                        const d = new Date(this.year, this.month + n, 1);
                        if (n < 0 && !this.canPrev()) return;
                        this.year = d.getFullYear(); this.month = d.getMonth();
                    },
                    cells() {
                        const first = new Date(this.year, this.month, 1).getDay();
                        const total = new Date(this.year, this.month + 1, 0).getDate();
                        const out = [];
                        for (let i = 0; i < first; i++) out.push({ key: 'b' + i, n: 0 });
                        for (let d = 1; d <= total; d++) {
                            const k = iso(this.year, this.month, d);
                            const dow = DOW[new Date(this.year, this.month, d).getDay()];
                            const open = this.vet && this.vet.days.includes(dow);
                            out.push({ key: k, n: d, iso: k, disabled: k < todayIso || !open });
                        }
                        return out;
                    },
                    pickVet(id) { this.vetId = id; this.date = ''; this.time = ''; this.slots = []; this.msg = ''; },
                    pickDate(k) { this.date = k; this.time = ''; this.loadSlots(false); },
                    loadSlots(keepTime) {
                        if (!this.vetId || !this.date) return;
                        const keep = keepTime ? this.time : '';
                        this.loading = true; this.msg = ''; this.slots = []; this.time = keep;
                        fetch(cfg.availabilityUrl + '/' + this.vetId + '/availability?date=' + this.date, { headers: { 'Accept': 'application/json' } })
                            .then(r => r.json())
                            .then(data => {
                                this.slots = data.slots || [];
                                if (!this.slots.length) this.msg = 'This vet is closed that day.';
                                if (this.time && !this.slots.some(s => s.time === this.time && s.available)) this.time = '';
                            })
                            .catch(() => { this.msg = 'Could not load times. Try a different date.'; })
                            .finally(() => { this.loading = false; });
                    },
                };
            });
        });
    </script>
@endif
</x-app-layout>