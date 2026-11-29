@extends('website.layouts.app')

@section('title', 'Why Trusted?')
@section('description', 'Why women across Pakistan trust FemaleRider: CNIC-verified women only, guardian WhatsApp location alerts, trip PIN, private in-app calls, no rides after 10 PM, email OTP login and a real safety team.')

@section('content')
    {{-- HERO --}}
    <section class="relative isolate overflow-hidden bg-ink text-white">
        <div aria-hidden="true" class="pointer-events-none absolute -top-40 left-1/2 -z-10 size-[800px] -translate-x-1/2 rounded-full bg-crimson-600/25 blur-[120px]"></div>
        <div class="container-site py-20 text-center sm:py-24 lg:py-28">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-1.5 text-xs font-semibold text-white/85">@include('website.partials.icon', ['name' => 'shield', 'class' => 'size-3.5']) Why Trusted?</span>
            <h1 class="mx-auto mt-6 max-w-4xl text-white text-4xl leading-[1.05] font-extrabold tracking-tight sm:text-5xl lg:text-6xl">Trust isn’t a promise.<br><span class="bg-gradient-to-r from-crimson-300 to-rose-200 bg-clip-text text-transparent">It’s how we’re built.</span></h1>
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-white/70">Every rule in FemaleRider exists to answer one question a woman, or her family, asks before a ride: <em>“Will I be safe?”</em> Here’s exactly how we make the answer yes.</p>
            <div class="mx-auto mt-12 grid max-w-4xl grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ([['100%', 'Women riders & drivers'], ['2×', 'Identity checks (CNIC + selfie)'], ['4-digit', 'PIN on every pickup'], ['10 PM', 'New rides stop for the night']] as [$n, $l])
                    <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5 backdrop-blur">
                        <p class="font-display text-3xl font-extrabold text-white">{{ $n }}</p>
                        <p class="mt-1 text-sm text-white/60">{{ $l }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- THE TRUST JOURNEY --}}
    <section class="section">
        <div class="container-site">
            <div class="reveal mx-auto max-w-2xl text-center">
                <span class="eyebrow">Protected at every step</span>
                <h2 class="section-title">From sign-up to drop-off.</h2>
            </div>
            <ol class="relative mx-auto mt-14 max-w-3xl space-y-6 before:absolute before:top-2 before:bottom-2 before:left-6 before:w-px before:bg-crimson-100">
                @foreach ([
                    ['mail', 'Sign up with email OTP', 'Accounts are created with email, phone and password, and confirmed with a one-time code. Every later login needs a fresh code too, so nobody can use your account.'],
                    ['id', 'Prove you are a woman', 'Riders and drivers upload their CNIC and a selfie. A trained team member reviews each one before the account is approved. No approval, no rides.'],
                    ['users', 'Drivers add a guardian', 'Every driver adds a guardian (name, relationship, WhatsApp number). Without one she cannot go online.'],
                    ['tag', 'You choose the fare', 'Offer your price, see each driver’s bid with her rating and vehicle, and pick the one you trust.'],
                    ['key', 'PIN at pickup', 'The trip cannot start until you tell your driver your 4-digit PIN, so you always get into the right vehicle.'],
                    ['chat', 'Private chat & in-app calls', 'Talk to your driver or rider inside the app. Phone numbers stay hidden from both sides.'],
                    ['navigation', 'Live location to the guardian', 'When the trip starts and when it ends, the driver’s guardian automatically receives her live location on WhatsApp. Riders can share their own live trip link with family.'],
                    ['sos', 'SOS & safety team', 'One tap sends an alert with your trip details and location to our safety team. Every report is followed up.'],
                    ['star', 'Rate each other', 'Both sides rate every trip. Low ratings and reports are reviewed, and repeat offenders are removed.'],
                ] as $i => [$ico, $t, $d])
                    <li class="reveal relative flex gap-5">
                        <span class="relative z-10 flex size-12 shrink-0 items-center justify-center rounded-2xl bg-crimson-600 text-white shadow-[0_10px_24px_-10px_rgba(200,16,46,0.8)]">@include('website.partials.icon', ['name' => $ico, 'class' => 'size-5'])</span>
                        <div class="card flex-1 !p-6">
                            <p class="text-xs font-bold tracking-wider text-crimson-600 uppercase">Step {{ $i + 1 }}</p>
                            <h3 class="mt-1 text-lg font-bold">{{ $t }}</h3>
                            <p class="mt-1.5 text-[15px] leading-relaxed text-ink-soft">{{ $d }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FOR FAMILIES --}}
    <section class="section bg-blush">
        <div class="container-site grid gap-10 lg:grid-cols-2 lg:items-center">
            <div class="reveal">
                <span class="eyebrow">For parents, husbands & families</span>
                <h2 class="section-title">Peace of mind, at home too.</h2>
                <p class="mt-5 text-lg leading-relaxed text-ink-soft">Families shouldn’t have to wonder. With FemaleRider you know who she’s riding with, and you can see where she is.</p>
                <ul class="mt-8 space-y-4">
                    @foreach ([
                        'Only verified women can ever be in the car.',
                        'Guardians get WhatsApp location updates automatically, with nothing to install.',
                        'Riders can share a live map link with anyone they choose.',
                        'No new rides between 10 PM and 6 AM.',
                    ] as $line)
                        <li class="flex items-start gap-3"><span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">@include('website.partials.icon', ['name' => 'check', 'class' => 'size-3.5'])</span><span class="text-[15px] font-medium">{{ $line }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal card !p-8">
                <div class="flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center rounded-full bg-[#25D366] text-white">@include('website.partials.icon', ['name' => 'chat', 'class' => 'size-5'])</span>
                    <div><p class="font-bold">Guardian alert</p><p class="text-sm text-ink-soft">WhatsApp · automatic</p></div>
                </div>
                <div class="mt-6 space-y-3">
                    <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-emerald-50 p-4 text-[15px] leading-relaxed">🚗 <strong>Trip started.</strong> Aliza picked up a rider. Her live location: <span class="text-emerald-700 underline">maps.google.com/…</span></div>
                    <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-emerald-50 p-4 text-[15px] leading-relaxed">✅ <strong>Trip completed.</strong> Aliza dropped off her rider safely. Location: <span class="text-emerald-700 underline">maps.google.com/…</span></div>
                </div>
            </div>
        </div>
    </section>

    {{-- FOR DRIVERS --}}
    <section class="section">
        <div class="container-site">
            <div class="reveal mx-auto max-w-2xl text-center">
                <span class="eyebrow">For women who drive</span>
                <h2 class="section-title">Fair to drivers, from ride one.</h2>
            </div>
            <ul class="mt-14 grid gap-5 sm:grid-cols-3">
                @foreach ([
                    ['wallet', 'First 5 rides commission-free', 'Keep 100% of the fare on your first five trips.'],
                    ['users', 'Only women passengers', 'Every rider is CNIC-verified and approved by our team.'],
                    ['clock', 'Safe working hours', 'No new rides after 10 PM, so nobody asks you to drive late at night.'],
                ] as [$ico, $t, $d])
                    <li class="reveal card text-center">
                        <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-crimson-50 text-crimson-700">@include('website.partials.icon', ['name' => $ico, 'class' => 'size-6'])</span>
                        <h3 class="mt-5 text-lg font-bold">{{ $t }}</h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-ink-soft">{{ $d }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- PROMISE --}}
    <section class="pb-20 sm:pb-28">
        <div class="container-site">
            <div class="reveal relative overflow-hidden rounded-[2rem] bg-ink p-10 text-center text-white sm:p-14">
                <div aria-hidden="true" class="pointer-events-none absolute -top-24 left-1/2 size-[500px] -translate-x-1/2 rounded-full bg-crimson-600/30 blur-3xl"></div>
                <h2 class="relative text-white text-3xl font-extrabold sm:text-4xl">Ride with women you can trust.</h2>
                <p class="relative mx-auto mt-4 max-w-xl text-white/70">Download FemaleRider and see the difference safety-first design makes.</p>
                <div class="relative mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('website.download.android') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-crimson-600 px-8 py-4 font-bold text-white transition hover:bg-crimson-500">@include('website.partials.icon', ['name' => 'play', 'class' => 'size-4']) Download for Android</a>
                    <a href="{{ route('website.safety') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 px-8 py-4 font-semibold text-white transition hover:bg-white/10">All safety features</a>
                </div>
                <p class="relative mt-8 text-xs text-white/50">In an emergency, always call 15 first. FemaleRider is not an emergency service.</p>
            </div>
        </div>
    </section>
@endsection
