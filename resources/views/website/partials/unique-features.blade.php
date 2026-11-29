{{-- "Only on FemaleRider" – the safety features that set us apart. --}}
@php
    $features = [
        ['users', 'Guardian gets your live location', 'Every driver adds a guardian (name, relationship and WhatsApp number). When a trip starts and when it ends, her guardian automatically receives her live location on WhatsApp. No button to press, nothing to remember.', 'For drivers'],
        ['id', 'CNIC-verified women only', 'Every rider and every driver verifies her identity with her CNIC and a selfie, and a real person approves the account. Only verified women can book or drive.', 'For everyone'],
        ['mail', 'One-time code on every login', 'Accounts are protected with a password and a fresh 6-digit code emailed to you each time you log in, so nobody else can get into your account.', 'For everyone'],
        ['key', 'Trip PIN before you ride', 'A 4-digit PIN is generated for every trip. The driver can only start the ride after you tell her your PIN, so you always get into the right vehicle.', 'For riders'],
        ['clock', 'No new rides after 10 PM', 'For everyone’s safety, no new rides can be booked or accepted between 10 PM and 6 AM. Trips that started earlier are finished as normal.', 'For everyone'],
        ['phone', 'Private in-app calls & chat', 'Rider and driver can chat and call each other inside the app after an offer is accepted. Phone numbers are never shared.', 'For everyone'],
        ['share', 'Live trip sharing', 'Send a private link so your family can follow your ride on a map until you arrive.', 'For riders'],
        ['sos', 'One-tap SOS', 'One tap alerts the FemaleRider safety team with your trip details and live location.', 'For everyone'],
        ['wallet', 'First 5 rides commission-free', 'New drivers keep 100% of the fare on their first 5 rides. After that, a small, transparent commission.', 'For drivers'],
        ['headset', 'Support whenever you need it', 'Reach our support team from the app any time, by ticket, WhatsApp, phone or email, including about a specific trip.', 'For everyone'],
    ];
@endphp
<section id="unique-safety" class="section scroll-mt-20 {{ $dark ?? false ? 'bg-ink text-white relative isolate overflow-hidden' : '' }}">
    @if ($dark ?? false)
        <div aria-hidden="true" class="pointer-events-none absolute -top-40 -left-40 -z-10 size-[520px] rounded-full bg-crimson-700/30 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -right-40 -bottom-40 -z-10 size-[520px] rounded-full bg-crimson-900/40 blur-3xl"></div>
    @endif
    <div class="container-site">
        <div class="reveal grid gap-10 lg:grid-cols-2 lg:items-end">
            <div>
                <span class="{{ $dark ?? false ? 'eyebrow-light' : 'eyebrow' }}">@include('website.partials.icon', ['name' => 'shield', 'class' => 'size-3.5']) Only on FemaleRider</span>
                <h2 class="section-title {{ $dark ?? false ? 'text-white' : '' }}">Built by women, for women’s safety.</h2>
            </div>
            <p class="text-lg leading-relaxed {{ $dark ?? false ? 'text-white/70' : 'text-ink/65' }}">Safety isn’t a feature we added later. It’s why FemaleRider exists. These protections work on every single ride, for every woman.</p>
        </div>
        <ul class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $i => [$ico, $t, $d, $who])
                <li class="reveal relative rounded-3xl p-7 transition {{ $dark ?? false ? 'border border-white/10 bg-white/[0.04] backdrop-blur hover:border-crimson-400/40 hover:bg-white/[0.07]' : 'card hover:-translate-y-1 hover:border-crimson-200 hover:shadow-lift' }} {{ $i === 0 ? 'ring-2 ring-crimson-500/60' : '' }}">
                    <div class="flex items-start justify-between gap-3">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-crimson-600 text-white">@include('website.partials.icon', ['name' => $ico, 'class' => 'size-6'])</span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $dark ?? false ? 'bg-white/10 text-white/80' : 'bg-crimson-50 text-crimson-700' }}">{{ $who }}</span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold {{ $dark ?? false ? 'text-white' : '' }}">{{ $t }}</h3>
                    <p class="mt-2 text-[15px] leading-relaxed {{ $dark ?? false ? 'text-white/65' : 'text-ink/65' }}">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
        <div class="reveal mt-10 flex flex-col gap-4 rounded-3xl p-6 sm:flex-row sm:items-center sm:justify-between {{ $dark ?? false ? 'border border-crimson-400/30 bg-crimson-900/30' : 'border border-crimson-100 bg-crimson-50' }}">
            <p class="text-sm leading-relaxed {{ $dark ?? false ? 'text-white/80' : 'text-ink/80' }}"><strong class="{{ $dark ?? false ? 'text-white' : '' }}">In an emergency, always call 15 first.</strong> FemaleRider’s safety tools support you, but they are not an emergency service and cannot guarantee a response time.</p>
            @if (! ($onSafetyPage ?? false))
                <a href="{{ route('website.safety') }}" class="{{ $dark ?? false ? 'btn-light' : 'btn-primary' }} shrink-0">Explore safety</a>
            @endif
        </div>
    </div>
</section>
