@php
    $isShop = Auth::user()->role === 'shop';
    $links = $isShop
        ? [
            ['dashboard', 'Home', 'home', 'dashboard'],
            ['veterinarians.index', 'Vets', 'steth', 'veterinarians.*'],
            ['shop.bookings.index', 'Bookings', 'calendar', 'shop.bookings.*'],
            ['profile.edit', 'Profile', 'user', 'profile.*'],
        ]
        : [
            ['dashboard', 'Home', 'home', 'dashboard'],
            ['bookings.index', 'Appointments', 'calendar', 'bookings.index|bookings.show'],
            ['shops.index', 'Clinics', 'pin', 'shops.*'],
            ['profile.edit', 'Profile', 'user', 'profile.*'],
        ];
    $active = fn ($pattern) => request()->routeIs(...explode('|', $pattern));
@endphp

@if ($isShop)
{{-- Desktop sidebar --}}
<aside class="vbs">
    <a href="{{ route('dashboard') }}" class="vbs-brand"><x-logo style="width:30px;height:30px;flex:none" /> Vet Booking</a>

    <nav class="vbs-menu">
        @foreach ($links as [$route, $label, $icon, $pattern])
            <a href="{{ route($route) }}" class="vbs-link {{ $active($pattern) ? 'on' : '' }}">
                <x-icon :name="$icon" /> {{ $label }}
            </a>
        @endforeach
        @if (! $isShop)
            <a href="{{ route('bookings.create') }}" class="vbs-link {{ request()->routeIs('bookings.create') ? 'on' : '' }}">
                <x-icon name="plus" /> Book Appointment
            </a>
        @endif
    </nav>

    <div class="vbs-foot">
        <div class="vbs-name" style="display:flex;align-items:center;gap:10px">
            <span style="flex:none;display:grid;place-items:center;width:34px;height:34px;border-radius:50%;overflow:hidden;background:#e6f4ee;color:#0f7a55;font-weight:700">@if (Auth::user()->profile_photo_path)<img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="" style="width:100%;height:100%;object-fit:cover">@else{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}@endif</span>
            <span>{{ Auth::user()->name }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="vbs-link" type="submit"><x-icon name="logout" /> Log Out</button>
        </form>
    </div>
</aside>

<style>
    .vbs { display: none; }
    @media (min-width: 900px) {
        body.vb { padding-left: 240px !important; }
        .vbs { display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; width: 240px;
               box-sizing: border-box; padding: 20px 14px; background: #fff; border-right: 1px solid #e3ebe8;
               overflow-y: auto; z-index: 1100; }
        .vb .vbs-brand { display: flex; align-items: center; gap: 10px; padding: 0 10px 22px;
                     font-weight: 800; font-size: 18px; color: #0f7a55; text-decoration: none; }
        .vbs-menu { display: flex; flex-direction: column; gap: 4px; }
        .vb .vbs-link { display: flex; align-items: center; gap: 12px; width: 100%; box-sizing: border-box;
                    padding: 11px 12px; border: 0; border-radius: 12px; background: none; cursor: pointer;
                    font: inherit; font-size: 14px; font-weight: 600; color: #66756f; text-decoration: none; text-align: left; }
        .vbs-link svg { width: 20px; height: 20px; flex: none; }
        .vb .vbs-link:hover { background: #f2f7f5; }
        .vb .vbs-link.on { background: #e6f4ee; color: #0f7a55; }
        .vbs-foot { margin-top: auto; padding-top: 14px; border-top: 1px solid #e3ebe8; }
        .vbs-name { padding: 0 12px 8px; font-size: 13px; color: #66756f; overflow-wrap: anywhere; }
            }
</style>
<style>
    /* ===== Clinic side design (cleaner than pet owner side: same greens, no paws) ===== */
    .vb-top:has(.cl-dash-head) { display: none; }
    .vb-top:has(h1) { margin: 18px 20px 6px; padding: 0; }
    .vb-top:has(h1) h1 { font-size: 24px; font-weight: 800; letter-spacing: -.3px; color: #0b6344; }
    .vb .vb-top .vb-back { color: #0f7a55; }
    .vb-main .vb-card { border-radius: 16px; border: 1px solid #e3ebe8; box-shadow: 0 4px 14px rgba(20,60,45,.06); }
    .vb-main .vb-h2 { color: #0b6344; }
    @media (min-width: 900px) { .vb-top:has(h1) { margin: 26px 32px 8px; } }

    /* Home */
    .cl-hero { position: relative; overflow: hidden; margin-bottom: 16px; padding: 24px 22px; border-radius: 20px; color: #fff;
        background: linear-gradient(120deg, #0b6344, #0f7a55 60%, #2f9e74); }
    .cl-hero::after { content: ""; position: absolute; right: -40px; top: -50px; width: 190px; height: 190px; border-radius: 50%; background: rgba(255,255,255,.09); }
    .cl-hero small { display: block; margin-bottom: 4px; font-size: 12px; font-weight: 600; letter-spacing: .6px; text-transform: uppercase; color: #bfe8d6; }
    .cl-hero h2 { margin: 0 0 6px; font-size: 24px; font-weight: 800; color: #fff; overflow-wrap: anywhere; }
    .cl-hero p { margin: 0; font-size: 14px; color: #e3f5ed; }
    .cl-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 22px; }
    .cl-stat { display: flex; flex-direction: column; gap: 10px; padding: 16px; border-radius: 16px; text-decoration: none; color: #1c2b26;
        transition: transform .15s, box-shadow .15s; }
    .cl-stat:hover { transform: translateY(-3px); box-shadow: 0 12px 24px rgba(20,60,45,.12); }
    .cl-stat .ic { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; background: #fff; }
    .cl-stat .ic svg { width: 22px; height: 22px; }
    .cl-stat b { display: block; font-size: 34px; line-height: 1; font-weight: 800; }
    .cl-stat span.lb { font-size: 13px; font-weight: 600; opacity: .8; }
    .cl-stat.amber { background: #fff1dd; } .cl-stat.amber .ic { color: #d98a1c; } .cl-stat.amber b { color: #a85f00; }
    .cl-stat.green { background: #e4f6ee; } .cl-stat.green .ic { color: #0f7a55; } .cl-stat.green b { color: #0b6344; }
    .cl-stat.blue  { background: #e6efff; } .cl-stat.blue .ic  { color: #2563eb; } .cl-stat.blue b  { color: #1d4ed8; }
    .cl-stat.add { background: #fff; border: 2px dashed #b9d9cc; justify-content: center; align-items: center; text-align: center; color: #0f7a55; }
    .cl-stat.add .ic { background: #e6f4ee; }
    .cl-stat.add b { font-size: 16px; }
    @media (min-width: 900px) { .cl-stats { grid-template-columns: repeat(4, 1fr); } }
    .cl-sec-title { display: flex; justify-content: space-between; align-items: center; margin: 0 0 10px; font-size: 16px; font-weight: 800; color: #0b6344; }
    .cl-sec-title a { font-size: 13px; font-weight: 600; color: #0f7a55; text-decoration: none; }
    .cl-reqs { display: grid; gap: 10px; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); }
    .cl-req { display: flex; align-items: center; gap: 14px; padding: 14px; text-decoration: none; color: inherit; border-left: 6px solid #d98a1c !important; }
    .cl-date { flex: none; display: grid; place-items: center; width: 52px; padding: 6px 0; border-radius: 12px; background: #fff1dd; color: #a85f00; line-height: 1.1; }
    .cl-date span { font-size: 11px; font-weight: 700; text-transform: uppercase; }
    .cl-date b { font-size: 20px; font-weight: 800; }
    .cl-req h3 { margin: 0 0 2px; font-size: 15px; font-weight: 700; }
    .cl-req p { margin: 0; font-size: 13px; color: #66756f; }
    .cl-empty { text-align: center; padding: 28px 16px; }
    .cl-empty .ok { display: grid; place-items: center; width: 56px; height: 56px; margin: 0 auto 10px; border-radius: 50%; background: #e6f4ee; color: #0f7a55; }
    .cl-empty .ok svg { width: 28px; height: 28px; }
    .cl-empty h3 { margin: 0 0 4px; }

    /* Vets */
    .cl-vets { display: grid; gap: 14px; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
    .cl-vet { padding: 18px; }
    .cl-vet-head { display: flex; align-items: flex-start; gap: 14px; }
    .cl-avatar { flex: none; display: grid; place-items: center; width: 52px; height: 52px; border-radius: 50%; background: #0f7a55; color: #fff; font-size: 20px; font-weight: 800; }
    .cl-avatar.off { background: #9aa8a2; }
    .cl-vet-head .nm { flex: 1; min-width: 0; }
    .cl-vet-head b { display: block; font-size: 16px; overflow-wrap: anywhere; }
    .cl-vet-head .sp { font-size: 13px; color: #66756f; }
    .cl-tags { display: flex; flex-wrap: wrap; gap: 6px; margin: 14px 0 8px; }
    .cl-tag { padding: 4px 10px; border-radius: 8px; background: #e6f4ee; color: #0b6344; font-size: 12px; font-weight: 700; }
    .cl-hours { display: flex; align-items: center; gap: 6px; font-size: 13px; color: #66756f; }
    .cl-hours svg { width: 16px; height: 16px; }
    .cl-presence { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 14px; padding: 10px 12px; border-radius: 12px; background: #f4f8f6; }
    .cl-presence .st { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: #3e4f48; }
    .cl-presence form { margin: 0; }
    .cl-dot { width: 10px; height: 10px; border-radius: 50%; background: #9aa8a2; }
    .cl-dot.on { background: #16a34a; box-shadow: 0 0 0 4px rgba(22,163,74,.18); }
    .cl-acts { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px; }
    .cl-acts form, .cl-acts a { margin: 0; }
    .cl-acts .vb-btn { width: 100%; justify-content: center; }
    .cl-acts .full { grid-column: 1 / -1; }
    .cl-remove { background: none; border: 0; cursor: pointer; font: 600 13px 'Inter', sans-serif; color: #c2410c; padding: 6px; }

    /* Forms */
    .cl-stack { display: grid; gap: 14px; }
    .cl-fh { display: flex; align-items: center; gap: 10px; margin: 0 0 14px; font-size: 15px; font-weight: 800; color: #0b6344; }
    .cl-fh .ic { display: grid; place-items: center; width: 32px; height: 32px; border-radius: 10px; background: #e6f4ee; color: #0f7a55; }
    .cl-fh .ic svg { width: 18px; height: 18px; }
    .cl-days { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; }
    .cl-pick { position: relative; cursor: pointer; }
    .cl-pick input { position: absolute; opacity: 0; width: 0; height: 0; }
    .cl-pick span { display: inline-block; padding: 9px 15px; border-radius: 999px; border: 1.5px solid #d5e2dd; background: #fff; font-size: 13px; font-weight: 700; color: #3e4f48; }
    .cl-pick input:checked + span { background: #0f7a55; border-color: #0f7a55; color: #fff; }
    .cl-pick input:focus-visible + span { outline: 3px solid #bfe8d6; }
    .cl-formbar { display: flex; align-items: center; gap: 14px; margin-top: 6px; }

    /* Emergency */
    .cl-alert { display: flex; gap: 14px; align-items: flex-start; padding: 18px; border-radius: 16px; background: #fdecec; border: 1px solid #f3b7b7; border-left: 6px solid #dc2626; }
    .cl-alert .big { font-size: 30px; line-height: 1; }
    .cl-alert h2 { margin: 0 0 4px; font-size: 17px; font-weight: 800; color: #991b1b; }
    .cl-alert p { margin: 0; font-size: 14px; color: #7f1d1d; }
    .cl-affected { display: flex; align-items: center; gap: 14px; padding: 14px 16px; border-radius: 14px; background: #fff7e8; border: 1px solid #f5e2bd; }
    .cl-affected b { font-size: 34px; font-weight: 800; color: #a85f00; line-height: 1; }
    .cl-affected span { font-size: 14px; color: #6b5a35; }
    .cl-backup { padding: 14px 16px; border-radius: 14px; }
    .cl-backup.ok { background: #e4f6ee; } .cl-backup.no { background: #fdecec; }
    .cl-backup b { display: block; margin-bottom: 2px; }
    .cl-backup.no b { color: #991b1b; } .cl-backup.ok b { color: #0b6344; }
    .cl-backup p { margin: 0; font-size: 14px; color: #55655f; }
    .cl-names { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
    .cl-names span { padding: 5px 11px; border-radius: 999px; background: #fff; border: 1px solid #b9d9cc; font-size: 13px; font-weight: 700; color: #0b6344; }

    /* Bookings */
    .cl-tabs { display: flex; gap: 8px; margin: 4px 0 14px; padding: 2px 0 6px; overflow-x: auto; scrollbar-width: none; }
    .cl-tabs::-webkit-scrollbar { display: none; }
    .cl-tabs button { flex: none; display: inline-flex; align-items: center; gap: 7px; padding: 9px 14px; border-radius: 999px; border: 1.5px solid #d5e2dd; background: #fff; cursor: pointer;
        font: 700 13px 'Inter', sans-serif; color: #3e4f48; }
    .cl-tabs button i { font-style: normal; min-width: 20px; padding: 1px 6px; border-radius: 999px; background: #eef3f1; font-size: 12px; text-align: center; }
    .cl-tabs button.on { background: #0f7a55; border-color: #0f7a55; color: #fff; }
    .cl-tabs button.on i { background: rgba(255,255,255,.25); color: #fff; }
    .cl-books { display: grid; gap: 12px; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); }
    .cl-book { border-left: 6px solid #9aa8a2 !important; }
    .cl-book.pending { border-left-color: #d98a1c !important; }
    .cl-book.confirmed { border-left-color: #0f7a55 !important; }
    .cl-book.arrived { border-left-color: #2563eb !important; }
    .cl-book.completed { border-left-color: #9aa8a2 !important; }
    .cl-book.other { border-left-color: #c2410c !important; }
    .cl-book .vb-appt h3 { overflow-wrap: anywhere; }
    .cl-btns { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 14px; }
    .cl-btns form { margin: 0; }
    .cl-btns .full { grid-column: 1 / -1; }
    .cl-btns .vb-btn { width: 100%; justify-content: center; }

    /* Profile */
    .cl-cover { display: flex; flex-direction: column; align-items: center; margin-bottom: 14px; padding: 26px 16px; border-radius: 20px; color: #fff; text-align: center; overflow-wrap: anywhere;
        background: linear-gradient(135deg, #0b6344, #0f7a55 60%, #34a97e); }
    .cl-cover span { display: grid; place-items: center; width: 80px; height: 80px; margin-bottom: 10px; border-radius: 50%; background: #fff; color: #0f7a55; font-size: 34px; font-weight: 800; }
    .cl-cover b { font-size: 19px; }
    .cl-cover small { margin-top: 2px; color: #cdeee0; }
</style>
@else
{{-- Desktop top bar --}}
<nav class="vb-desknav">
    <a href="{{ route('dashboard') }}" class="brand"><x-logo style="width:28px;height:28px" /> Vet Booking</a>
    @foreach ($links as [$route, $label, $icon, $pattern])
        <a href="{{ route($route) }}" class="l {{ $active($pattern) ? 'on' : '' }}"><x-icon :name="$icon" class="vbn-ico" />{{ $label }}</a>
    @endforeach
    @if (! $isShop)
        <a href="{{ route('bookings.create') }}" class="vbn-book"><x-icon name="plus" class="vbn-ico" />Book Appointment</a>
    @endif
    <span class="sp"></span>
    <span class="vbn-user">
        <span class="vbn-avatar" style="overflow:hidden">@if (Auth::user()->profile_photo_path)<img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="" style="width:100%;height:100%;object-fit:cover">@else{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}@endif</span>
        <span class="vbn-name">{{ Auth::user()->name }}</span>
    </span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="vb-btn sm ghost" type="submit">Log Out</button>
    </form>
</nav>

<style>
    .vb-desknav a.l { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
    .vbn-ico { width: 18px; height: 18px; flex: none; }
    .vb-desknav a.vbn-book { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; padding: 10px 16px;
        border-radius: 999px; background: #0f7a55; color: #fff; font-weight: 600; font-size: 14px; text-decoration: none; }
    .vb-desknav a.vbn-book:hover { background: #0b6344; }
    .vbn-user { display: inline-flex; align-items: center; gap: 8px; color: #66756f; font-size: 14px; white-space: nowrap; }
    .vbn-avatar { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px;
        border-radius: 50%; background: #e6f4ee; color: #0f7a55; font-weight: 700; }
    /* Smaller laptop screens: save space so nothing gets cut off */
    @media (max-width: 1200px) { .vbn-name, .vb-desknav a.l .vbn-ico { display: none; } }
</style>
<style>
    .vb-top:has(h1) { margin: 16px 20px 8px; padding: 22px 22px; border-radius: 20px; position: relative; overflow: hidden;
        background: linear-gradient(120deg, #0b6344, #0f7a55 55%, #2f9e74); }
    .vb-top:has(h1)::after { content: "🐾"; position: absolute; right: 22px; top: 50%; transform: translateY(-50%) rotate(15deg); font-size: 54px; opacity: .22; }
    .vb-top:has(h1) h1 { color: #fff; font-size: 21px; }
    .vb .vb-top .vb-back { color: #0f7a55; }
    .vb-main .vb-card { border-radius: 18px; box-shadow: 0 8px 22px rgba(20,60,45,.08); }
    .vb-main .vb-h2 { color: #0b6344; }
    .vb-main .vb-empty::before { content: "🐾"; display: grid; place-items: center; width: 74px; height: 74px; margin: 0 auto 12px; border-radius: 50%; background: #e6f4ee; font-size: 34px; }
    .pt-tabs { display: flex; gap: 6px; padding: 5px; margin: 4px 0 14px; background: #e6f4ee; border-radius: 999px; }
    .pt-tabs button { flex: 1; border: 0; background: none; padding: 10px; border-radius: 999px; font: 600 13px 'Inter', sans-serif; color: #0b6344; cursor: pointer; }
    .pt-tabs button.on { background: #0f7a55; color: #fff; }
    .vb-main .pt-status { border-left: 6px solid #9aa8a2; }
    .vb-main .pt-status.pending { border-left-color: #d98a1c; }
    .vb-main .pt-status.confirmed { border-left-color: #0f7a55; }
    .vb-main .pt-status.arrived { border-left-color: #2563eb; }
    .vb-main .pt-status.cancelled, .vb-main .pt-status.no_show { border-left-color: #c2410c; }
    .vb-search { border-radius: 999px; box-shadow: 0 8px 22px rgba(20,60,45,.08); }
    #clinic-list .vb-card { transition: transform .15s, box-shadow .15s; }
    #clinic-list .vb-card:hover, a.vb-clinic:hover { transform: translateY(-3px); box-shadow: 0 14px 28px rgba(20,60,45,.14); }
    .pt-three { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 14px; }
    .pt-three .vb-btn { width: 100%; padding-left: 4px; padding-right: 4px; }
    .vb-hero.pt-cover { height: 180px; align-content: center; gap: 8px; text-align: center; padding: 12px; }
    .pt-cover b { font-size: 22px; }
    .vb-acts4 a .vb-ico { box-shadow: 0 6px 14px rgba(20,60,45,.12); }
    .pt-initial { display: grid; place-items: center; flex: none; width: 46px; height: 46px; border-radius: 50%; background: #0f7a55; color: #fff; font-weight: 700; font-size: 18px; }
    .pt-svc { flex: none; display: grid; place-items: center; width: 44px; height: 44px; margin-right: 12px; border-radius: 14px; background: #e6f4ee; font-style: normal; font-size: 22px; }
    .vb-step i { width: 30px; height: 30px; }
    .vb-step:not(:last-child)::after { top: 15px; height: 3px; }
    .vb-main .pt-ticket { border-top: 8px solid #0f7a55; }
    .pt-ticket .r { padding-top: 12px; border-top: 2px dashed #e3ebe7; }
    .pt-profile { display: flex; flex-direction: column; align-items: center; margin-bottom: 14px; padding: 24px 16px; border-radius: 20px; color: #fff;
        background: linear-gradient(135deg, #0f7a55, #34a97e); text-align: center; overflow-wrap: anywhere; }
    .pt-profile span { display: grid; place-items: center; width: 80px; height: 80px; margin-bottom: 10px; border-radius: 50%; background: #fff; color: #0f7a55; font-size: 34px; font-weight: 800; }
    .pt-profile b { font-size: 19px; }
    @media (min-width: 900px) { .vb-top:has(h1) { margin: 20px 32px 10px; } }
</style>
@endif

{{-- Mobile bottom tabs --}}
<nav class="vb-tabs">
    @foreach ($links as [$route, $label, $icon, $pattern])
        <a href="{{ route($route) }}" class="{{ $active($pattern) ? 'on' : '' }}">
            <x-icon :name="$icon" />
            {{ $label }}
        </a>
    @endforeach
</nav>
