@extends('website.layouts.app')

@section('description', 'FemaleRider is a women-only ride-hailing app in Pakistan. Verified women drivers, set your own fare, trip PIN, live trip sharing and SOS — launching in Karachi, Lahore and Islamabad.')

@section('content')
    {{-- HERO --}}
    <section class="relative isolate overflow-hidden bg-ink text-white">
        {{-- glow + grid backdrop --}}
        <div aria-hidden="true" class="pointer-events-none absolute -top-48 left-1/2 -z-10 size-[900px] -translate-x-1/2 rounded-full bg-crimson-600/25 blur-[120px]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -right-40 bottom-0 -z-10 size-[520px] rounded-full bg-crimson-800/40 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 opacity-[0.07]" style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 56px 56px; mask-image: radial-gradient(ellipse at 50% 30%, #000 30%, transparent 75%); -webkit-mask-image: radial-gradient(ellipse at 50% 30%, #000 30%, transparent 75%);"></div>

        <div class="container-site grid items-center gap-16 pt-16 pb-20 sm:pt-20 lg:grid-cols-12 lg:gap-10 lg:pt-28 lg:pb-32">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-1.5 text-xs font-semibold tracking-wide text-white/85 backdrop-blur">
                    <span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-70"></span><span class="relative inline-flex size-2 rounded-full bg-emerald-400"></span></span>
                    Pakistan’s women-only ride app · Now on Android
                </span>
                <h1 class="mt-7 text-white text-[2.9rem] leading-[1.02] font-extrabold tracking-tight sm:text-6xl lg:text-[4.6rem]">
                    The safest way<br>for women to <span class="bg-gradient-to-r from-crimson-300 via-crimson-400 to-rose-200 bg-clip-text text-transparent">ride.</span>
                </h1>
                <p class="mt-7 max-w-xl text-lg leading-relaxed text-white/70 sm:text-xl">
                    Every rider and every driver is a CNIC-verified woman. Your guardian gets live location on WhatsApp, every pickup needs a trip PIN, and you choose the fare.
                </p>
                <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('website.download.android') }}" class="group inline-flex items-center justify-center gap-2 rounded-full bg-crimson-600 px-8 py-4 text-base font-bold text-white shadow-[0_18px_40px_-12px_rgba(200,16,46,0.75)] transition hover:-translate-y-0.5 hover:bg-crimson-500">
                        @include('website.partials.icon', ['name' => 'play', 'class' => 'size-4']) Download for Android
                    </a>
                    <a href="{{ route('website.trusted') }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/20 bg-white/5 px-8 py-4 text-base font-semibold text-white backdrop-blur transition hover:bg-white/10">
                        Why women trust us @include('website.partials.icon', ['name' => 'arrow-right', 'class' => 'size-4 transition group-hover:translate-x-0.5'])
                    </a>
                </div>
                <ul class="mt-12 grid max-w-2xl grid-cols-2 gap-x-6 gap-y-4 sm:grid-cols-4">
                    @foreach ([['id', 'CNIC verified'], ['users', 'Guardian alerts'], ['key', 'Trip PIN'], ['clock', 'No rides after 10 PM']] as [$ico, $t])
                        <li class="flex items-center gap-2.5 text-sm font-semibold text-white/85">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-crimson-300">@include('website.partials.icon', ['name' => $ico, 'class' => 'size-4'])</span>{{ $t }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="relative lg:col-span-5" aria-hidden="true">
                <div class="absolute inset-x-8 top-10 bottom-4 -z-10 rounded-[3rem] bg-gradient-to-b from-crimson-500/40 to-crimson-900/10 blur-2xl"></div>
                <div class="mx-auto w-full max-w-[310px] drop-shadow-[0_40px_60px_rgba(0,0,0,0.55)]">
                    @include('website.partials.phone-mock')
                </div>
                <div class="absolute top-16 -left-3 hidden w-60 rounded-2xl border border-white/10 bg-ink/85 p-4 shadow-2xl backdrop-blur-xl sm:block lg:-left-10">
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-9 items-center justify-center rounded-full bg-[#25D366] text-white">@include('website.partials.icon', ['name' => 'chat', 'class' => 'size-4'])</span>
                        <span><span class="block text-xs font-bold text-white">WhatsApp · Guardian</span><span class="block text-[11px] text-white/60">just now</span></span>
                    </div>
                    <p class="mt-2.5 text-[13px] leading-snug text-white/85">Aliza started a trip. Live location: <span class="text-emerald-300">maps.google.com/…</span></p>
                </div>
                <div class="absolute right-0 bottom-28 hidden rounded-2xl border border-white/10 bg-ink/85 p-4 shadow-2xl backdrop-blur-xl sm:block lg:-right-6">
                    <p class="text-[11px] font-semibold tracking-wider text-white/60 uppercase">Trip PIN</p>
                    <p class="mt-1.5 flex gap-1.5 font-display text-lg font-extrabold">
                        @foreach ([4, 8, 2, 7] as $d)<span class="flex size-8 items-center justify-center rounded-lg bg-white text-crimson-700">{{ $d }}</span>@endforeach
                    </p>
                </div>
                <div class="absolute -bottom-2 left-6 hidden items-center gap-3 rounded-2xl border border-white/10 bg-ink/85 p-3 pr-5 shadow-2xl backdrop-blur-xl sm:flex">
                    <span class="flex size-9 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">@include('website.partials.icon', ['name' => 'badge', 'class' => 'size-5'])</span>
                    <span><span class="block text-sm font-bold text-white">Verified woman driver</span><span class="block text-xs text-white/60">CNIC + selfie approved</span></span>
                </div>
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section id="how-it-works" class="section scroll-mt-20">
        <div class="container-site">
            <div class="reveal mx-auto max-w-2xl text-center">
                <span class="eyebrow">How it works</span>
                <h2 class="section-title">Four steps. You stay in control.</h2>
                <p class="section-lead mx-auto">No surprise pricing and no stranger at the door. You decide the fare, you choose the driver, and the ride only starts when you share your PIN.</p>
            </div>
            <ol class="mt-16 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['tag', 'Set your fare', 'Enter your pickup and destination. We suggest a fair price — offer that, or propose your own within a sensible range.'],
                    ['chat', 'Drivers make offers', 'Nearby verified women drivers accept your fare or send a counter-offer with their ETA and rating.'],
                    ['check-circle', 'Choose your driver', 'Compare price, rating, vehicle and arrival time. Pick the offer that suits you best.'],
                    ['key', 'Ride with your PIN', 'Confirm the driver and plate match the app, then share your 4-digit PIN. The trip can’t start without it.'],
                ] as $i => [$ico, $t, $d])
                    <li class="reveal card group relative overflow-hidden transition hover:-translate-y-1 hover:shadow-lift" style="transition-delay: {{ $i * 70 }}ms">
                        <span aria-hidden="true" class="absolute -top-4 -right-1 font-display text-[7rem] leading-none font-extrabold text-crimson-50 transition group-hover:text-crimson-100">{{ $i + 1 }}</span>
                        <span class="relative flex size-12 items-center justify-center rounded-2xl bg-crimson-600 text-white shadow-lift">@include('website.partials.icon', ['name' => $ico, 'class' => 'size-6'])</span>
                        <h3 class="relative mt-6 text-xl font-bold"><span class="sr-only">Step {{ $i + 1 }}: </span>{{ $t }}</h3>
                        <p class="relative mt-2 text-[15px] leading-relaxed text-ink-soft">{{ $d }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- SAFETY --}}
    @include('website.partials.unique-features', ['dark' => true])

    {{-- VEHICLE CATEGORIES --}}
    @if ($categories->isNotEmpty())
        <section id="rides" class="section scroll-mt-20">
            <div class="container-site">
                <div class="reveal flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <span class="eyebrow">Ride options</span>
                        <h2 class="section-title">A ride for every journey.</h2>
                        <p class="section-lead">From a quick bike hop to a comfortable sedan — all driven by verified women.</p>
                    </div>
                </div>
                <ul class="mt-14 grid gap-5 sm:grid-cols-2 {{ [1 => 'lg:grid-cols-2', 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3'][$categories->count()] ?? 'lg:grid-cols-4' }}">
                    @foreach ($categories as $category)
                        @php
                            $ico = match (true) {
                                str_contains($category->icon ?? '', 'bike'), str_contains($category->icon ?? '', 'scooty') => 'bike',
                                str_contains($category->icon ?? '', 'rickshaw') => 'rickshaw',
                                default => 'car',
                            };
                        @endphp
                        <li class="reveal card group flex flex-col transition hover:-translate-y-1 hover:border-crimson-200 hover:shadow-lift">
                            <div class="flex items-start justify-between">
                                <span class="flex size-14 items-center justify-center rounded-2xl bg-crimson-50 text-crimson-700 transition group-hover:bg-crimson-600 group-hover:text-white">@include('website.partials.icon', ['name' => $ico, 'class' => 'size-7'])</span>
                                <span class="inline-flex items-center gap-1 rounded-full bg-ink/5 px-2.5 py-1 text-xs font-semibold text-ink-soft">@include('website.partials.icon', ['name' => 'users', 'class' => 'size-3.5']) {{ $category->capacity }} {{ Str::plural('seat', $category->capacity) }}</span>
                            </div>
                            <h3 class="mt-6 text-xl font-bold">{{ $category->name }}</h3>
                            @if ($category->description)
                                <p class="mt-2 flex-1 text-[15px] leading-relaxed text-ink-soft">{{ $category->description }}</p>
                            @endif
                            <p class="mt-6 border-t border-ink/5 pt-5 text-sm text-ink-soft">From <span class="font-display text-2xl font-extrabold text-ink">PKR {{ number_format((float) $category->minimum_fare) }}</span></p>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-6 text-sm text-ink/55">“From” prices are the minimum fare per trip. Your actual fare depends on distance and time and is the price you agree with your driver before the ride.</p>
            </div>
        </section>
    @endif

    {{-- CITIES --}}
    @if ($cities->isNotEmpty())
        <section id="cities" class="pb-20 sm:pb-28">
            <div class="container-site">
                <div class="reveal overflow-hidden rounded-[2.5rem] border border-ink/5 bg-blush">
                    <div class="grid gap-10 p-8 sm:p-12 lg:grid-cols-5 lg:items-center">
                        <div class="lg:col-span-2">
                            <span class="eyebrow">@include('website.partials.icon', ['name' => 'pin', 'class' => 'size-3.5']) Where we ride</span>
                            <h2 class="section-title">Launching across Pakistan.</h2>
                            <p class="mt-4 text-ink-soft">We’re starting in {{ $cities->count() === 1 ? $cities->first()->name : $cities->pluck('name')->slice(0, -1)->join(', ').' and '.$cities->last()->name }}, with more cities to follow.</p>
                        </div>
                        <ul class="grid gap-4 sm:grid-cols-3 lg:col-span-3">
                            @foreach ($cities as $city)
                                <li class="group relative overflow-hidden rounded-3xl bg-white p-6 shadow-soft">
                                    <span aria-hidden="true" class="absolute -right-6 -bottom-8 font-display text-8xl font-extrabold text-crimson-50">{{ mb_substr($city->name, 0, 1) }}</span>
                                    <span class="relative flex size-10 items-center justify-center rounded-xl bg-crimson-600 text-white">@include('website.partials.icon', ['name' => 'pin'])</span>
                                    <h3 class="relative mt-5 text-xl font-bold">{{ $city->name }}</h3>
                                    <p class="relative mt-1 text-sm text-ink-soft">Pakistan · PKR</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @include('website.partials.driver-cta')

    {{-- FAQ PREVIEW --}}
    @if ($faqs->isNotEmpty())
        <section class="section">
            <div class="container-site grid gap-12 lg:grid-cols-12">
                <div class="reveal lg:col-span-4">
                    <span class="eyebrow">Questions</span>
                    <h2 class="section-title">Good to know.</h2>
                    <p class="mt-4 text-ink-soft">The essentials about riding with FemaleRider.</p>
                    <a href="{{ route('website.faq') }}" class="btn-ghost mt-8">See all FAQs @include('website.partials.icon', ['name' => 'arrow-right', 'class' => 'size-4'])</a>
                </div>
                <div class="reveal space-y-3 lg:col-span-8">
                    @foreach ($faqs as $faq)
                        @include('website.partials.faq-item', ['faq' => $faq])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('website.partials.download-cta')
@endsection
