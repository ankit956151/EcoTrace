@extends('layouts.public')

@section('meta_description', 'EcoTrace builds an accountable chain for India’s e-waste: verified partners, transparent tracking and certified recycling outcomes.')

@section('title', 'About Us — The Accountable Chain for India’s E-Waste')

@section('content')
@php
    $authUser = auth()->user();
    $primaryCta = $authUser
        ? ($authUser->role === 'customer'
            ? route('customer.requests.create')
            : ($authUser->role === 'admin' ? route('admin.dashboard') : route('seller.dashboard')))
        : route('register');
@endphp

<div data-page="public-about">
<!-- ============ HERO ============ -->
<section class="relative overflow-hidden bg-gradient-to-b from-[#EDF6F0] via-[#F5F9F6] to-[#F8FAF9] border-b border-emerald-100/80">
    <div class="absolute inset-0 pointer-events-none opacity-45" aria-hidden="true"
         style="background-image: linear-gradient(to right, rgb(22 101 52 / 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgb(22 101 52 / 0.05) 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute -top-24 right-0 w-96 h-96 rounded-full bg-emerald-200/30 blur-3xl pointer-events-none" aria-hidden="true"></div>

    <div class="container-custom relative pt-10 pb-14 sm:pt-14 sm:pb-18 lg:pt-20 lg:pb-22">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-extrabold tracking-tight text-slate-900 font-heading leading-[1.08] text-balance">
                    No circuit board reaches landfill <span class="text-emerald-700">unaccounted for.</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                    EcoTrace is the chain-of-custody platform for India’s e-waste — connecting households and enterprises to certified recyclers, with every kilogram weighed, logged, and certified.
                </p>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ $primaryCta }}" class="btn-primary btn-lg rounded-full justify-center">
                        <span>Request E-Waste Collection</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="{{ route('how-it-works') }}" class="btn-outline btn-lg rounded-full bg-white/90 hover:bg-white justify-center">
                        See how it works
                    </a>
                </div>

                <ul class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-1 text-xs sm:text-[13px] font-medium text-slate-600">
                    @foreach(['CPCB / SPCB authorised partners', 'End-to-end chain of custody', 'Certificate per request'] as $point)
                        <li class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M5 13l4 4L19 7"></path></svg>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-6">
                <div class="relative mx-auto max-w-lg lg:max-w-none">
                    <img
                        src="{{ asset('images/ewaste/recycling-center.jpg') }}"
                        alt="EcoTrace certified sorting and processing facility — intake line and weighbridge"
                        width="960" height="720"
                        fetchpriority="high"
                        class="w-full aspect-[4/3] sm:aspect-[16/11] object-cover rounded-3xl border-4 border-white shadow-2xl"
                    >
                    <figure class="relative mt-4 lg:absolute lg:-bottom-6 lg:-left-6 lg:mt-0 w-full max-w-sm bg-white/95 backdrop-blur-md rounded-2xl border border-slate-200/90 shadow-xl overflow-hidden">
                        <div class="flex items-center justify-between gap-2 px-4 py-2.5 bg-[#06130D] text-emerald-100">
                            <span class="text-[10px] font-bold uppercase tracking-[0.14em]">Facility Dossier</span>
                            <span class="text-[10px] font-mono text-lime-300">ECOTRACE / 2026</span>
                        </div>
                        <div class="px-4 py-3.5 space-y-2.5 text-[11px] leading-tight">
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-mono font-bold text-slate-800">Verified Intake</span>
                                <span class="text-slate-500">Field Record</span>
                            </div>
                            <ol class="space-y-1.5 border-t border-slate-100 pt-2.5">
                                <li class="flex items-center gap-2 text-slate-600">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0" aria-hidden="true"></span>
                                    Verified, authorised recyclers only
                                </li>
                                <li class="flex items-center gap-2 text-slate-600">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0" aria-hidden="true"></span>
                                    Weight &amp; photo logged at every handoff
                                </li>
                                <li class="flex items-center gap-2 text-slate-600">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0" aria-hidden="true"></span>
                                    NIST SP 800-88 data destruction on request
                                </li>
                            </ol>
                        </div>
                    </figure>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ THE CHALLENGE ============ -->
<section class="py-16 lg:py-22 bg-white border-t border-slate-200/80" aria-labelledby="challenge-heading">
    <div class="container-custom">
        <div class="max-w-2xl mb-10 sm:mb-12">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">The Challenge</p>
            <h2 id="challenge-heading" class="mt-1.5 text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 font-heading">
                The Growing Electronic Waste Emergency
            </h2>
            <p class="mt-2 text-sm sm:text-base text-slate-600">
                Unregulated dumping releases toxic heavy metals that threaten ecosystems and human health across every city.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
            <div class="p-6 sm:p-7 rounded-2xl bg-[#F8FAF9] border border-slate-200/90 space-y-3 hover:border-amber-300 transition">
                <div class="w-11 h-11 rounded-xl bg-amber-100/80 text-amber-800 flex items-center justify-center border border-amber-200/80">
                    <x-icon name="triangle-alert" class="w-5 h-5" />
                </div>
                <h3 class="text-base font-bold text-slate-900">Toxic Heavy Metal Leaching</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Lead in CRT screens, mercury in switches, and cadmium in battery cells seep into groundwater when buried in unlined landfills.
                </p>
            </div>
            <div class="p-6 sm:p-7 rounded-2xl bg-[#F8FAF9] border border-slate-200/90 space-y-3 hover:border-rose-300 transition">
                <div class="w-11 h-11 rounded-xl bg-rose-100/80 text-rose-800 flex items-center justify-center border border-rose-200/80">
                    <x-icon name="flame" class="w-5 h-5" />
                </div>
                <h3 class="text-base font-bold text-slate-900">Informal Scrap Burning</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Open-air acid leaching and cable burning in unorganized scrap yards release carcinogenic dioxins near residential neighbourhoods.
                </p>
            </div>
            <div class="p-6 sm:p-7 rounded-2xl bg-[#F8FAF9] border border-slate-200/90 space-y-3 hover:border-emerald-300 transition">
                <div class="w-11 h-11 rounded-xl bg-emerald-100/80 text-emerald-800 flex items-center justify-center border border-emerald-200/80">
                    <x-icon name="trending-down" class="w-5 h-5" />
                </div>
                <h3 class="text-base font-bold text-slate-900">Critical Mineral Depletion</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Discarding circuit boards forfeits high-grade copper, silver, and gold — forcing carbon-intensive virgin mining elsewhere.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============ OUR APPROACH ============ -->
<section class="py-16 lg:py-22 bg-[#F4F8F5] border-t border-emerald-100/80" aria-labelledby="approach-heading">
    <div class="container-custom">
        <div class="max-w-2xl mb-12">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Our Methodology</p>
            <h2 id="approach-heading" class="mt-1.5 text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 font-heading">
                The EcoTrace Approach to High-Integrity Recovery
            </h2>
            <p class="mt-2 text-sm sm:text-base text-slate-600">
                Software traceability combined with state-authorised physical processing — so nothing leaks out of the chain.
            </p>
        </div>

        <ol class="relative grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="hidden lg:block absolute top-10 left-[12.5%] right-[12.5%] h-px bg-emerald-200" aria-hidden="true"></div>
            @foreach ([
                ['Digital Chain of Custody', 'Every item cataloged with serialized codes, weight-scale verification, and digital transfer signatures.'],
                ['Pollution Board Accredited', 'Every collection driver and dismantling facility holds a valid CPCB / SPCB authorisation.'],
                ['NIST SP 800-88 Sanitization', 'Corporate drives and personal media cryptographically wiped or shredded — destruction logs issued.'],
                ['Closed-Loop Metallurgy', 'Base and precious metals recovered through environmentally benign hydrometallurgical processing.'],
            ] as $i => [$title, $desc])
                <li class="relative bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs space-y-3 hover:border-emerald-500/70 transition">
                    <span class="relative z-10 inline-flex w-10 h-10 rounded-xl bg-emerald-700 text-white text-xs font-mono font-bold items-center justify-center shadow-sm" aria-hidden="true">0{{ $i + 1 }}</span>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">{{ $title }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<!-- ============ MEASURED IMPACT ============ -->
<section class="py-14 lg:py-18 bg-[#06130D] text-emerald-50 border-t border-emerald-950" aria-labelledby="impact-heading">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-400">Verified Track Record</p>
                <h2 id="impact-heading" class="mt-1 text-2xl sm:text-4xl font-extrabold tracking-tight text-white font-heading">Measured Impact To Date</h2>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-semibold bg-amber-400/10 border border-amber-400/40 text-amber-300 self-start sm:self-auto">
                Live platform aggregates
            </span>
        </div>

        <dl class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            <div class="rounded-2xl bg-emerald-950/50 border border-emerald-900/70 p-5 sm:p-6">
                <dt class="sr-only">E-waste diverted</dt>
                <dd class="text-2xl sm:text-3xl font-extrabold text-white font-heading tabular-nums leading-none"><span id="stat-weight">0</span><span class="text-base sm:text-lg text-lime-400 font-bold"> kg</span></dd>
                <dd class="mt-2 text-xs font-medium text-slate-400 leading-snug">E-waste diverted from landfill</dd>
            </div>
            <div class="rounded-2xl bg-emerald-950/50 border border-emerald-900/70 p-5 sm:p-6">
                <dt class="sr-only">Units recovered</dt>
                <dd class="text-2xl sm:text-3xl font-extrabold text-white font-heading tabular-nums leading-none"><span id="stat-items">0</span></dd>
                <dd class="mt-2 text-xs font-medium text-slate-400 leading-snug">Units categorised &amp; recovered</dd>
            </div>
            <div class="rounded-2xl bg-emerald-950/50 border border-emerald-900/70 p-5 sm:p-6">
                <dt class="sr-only">Completed collections</dt>
                <dd class="text-2xl sm:text-3xl font-extrabold text-white font-heading tabular-nums leading-none"><span id="stat-pickups">0</span></dd>
                <dd class="mt-2 text-xs font-medium text-slate-400 leading-snug">Completed doorstep collections</dd>
            </div>
            <div class="rounded-2xl bg-emerald-950/50 border border-emerald-900/70 p-5 sm:p-6">
                <dt class="sr-only">Verified partners</dt>
                <dd class="text-2xl sm:text-3xl font-extrabold text-white font-heading tabular-nums leading-none"><span id="stat-partners">0</span></dd>
                <dd class="mt-2 text-xs font-medium text-slate-400 leading-snug">CPCB / SPCB authorised partners</dd>
            </div>
        </dl>
    </div>
</section>

<!-- ============ COMPARISON ============ -->
<section class="py-16 lg:py-22 bg-white border-t border-slate-200/80" aria-labelledby="compare-heading">
    <div class="container-custom">
        <div class="max-w-2xl mb-10 sm:mb-12">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">What Sets Us Apart</p>
            <h2 id="compare-heading" class="mt-1.5 text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 font-heading">
                Informal Scrap Yard vs. EcoTrace Chain
            </h2>
            <p class="mt-2 text-sm sm:text-base text-slate-600">
                Same devices, very different endings. Here is what changes when every handoff is logged.
            </p>
        </div>

        <div class="hidden md:block overflow-hidden rounded-2xl border border-slate-200 shadow-xs">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-4 px-6 w-[22%]">Dimension</th>
                        <th class="py-4 px-6 w-[39%]">Informal Scrap Yard</th>
                        <th class="py-4 px-6 w-[39%] bg-emerald-50/70 text-emerald-900">EcoTrace Certified Chain</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @foreach([
                        ['Collection', 'Pickup slot negotiated informally — no receipt, no manifest', 'Serialized request, photographic intake at your doorstep'],
                        ['Downstream path', 'Resold onward or burned in open air — unknown destination', 'Tracked to a verified CPCB / SPCB processing facility'],
                        ['Data safety', 'Drives sold onward intact — personal files recoverable', 'Wiped to NIST SP 800-88 or shredded; destruction log issued'],
                        ['Proof of recycling', 'A handshake — maybe a paper receipt if requested', 'Printable certificate linked to your request, forever'],
                    ] as [$dim, $bad, $good])
                        <tr>
                            <th scope="row" class="py-4 px-6 font-bold text-slate-900">{{ $dim }}</th>
                            <td class="py-4 px-6 text-slate-500">
                                <span class="inline-flex items-start gap-2">
                                    <svg class="w-4 h-4 text-rose-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    <span>{{ $bad }}</span>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-slate-800 font-medium bg-emerald-50/35">
                                <span class="inline-flex items-start gap-2">
                                    <svg class="w-4 h-4 text-emerald-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M5 13l4 4L19 7"></path></svg>
                                    <span>{{ $good }}</span>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="md:hidden space-y-3">
            @foreach([
                ['Collection', 'Pickup negotiated informally — no receipt, no manifest', 'Serialized request, photographic intake at your doorstep'],
                ['Downstream path', 'Resold onward or burned openly — nobody can say where it ended', 'Tracked to a verified CPCB / SPCB processing facility'],
                ['Data safety', 'Drives sold intact — your files recoverable by the next buyer', 'Wiped to NIST SP 800-88 or shredded; destruction log issued'],
                ['Proof of recycling', 'A handshake — maybe a paper receipt, if you ask twice', 'Printable certificate linked to your request, forever'],
            ] as [$dimension, $informal, $ecotrace])
                <div class="rounded-2xl border border-slate-200/90 bg-[#F8FAF9] overflow-hidden">
                    <p class="px-4 py-2.5 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500 border-b border-slate-200/80">{{ $dimension }}</p>
                    <div class="grid grid-cols-1 divide-y divide-slate-200/80">
                        <div class="px-4 py-3 flex items-start gap-2">
                            <svg class="w-4 h-4 mt-0.5 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span class="text-xs text-slate-500 leading-relaxed">{{ $informal }}</span>
                        </div>
                        <div class="px-4 py-3 flex items-start gap-2 bg-emerald-50/50">
                            <svg class="w-4 h-4 mt-0.5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-xs text-slate-800 font-medium leading-relaxed">{{ $ecotrace }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ============ MISSION & VISION ============ -->
<section class="py-16 lg:py-22 bg-[#F8FAF9] border-t border-slate-200/80" aria-labelledby="mission-heading">
    <div class="container-custom">
        <div class="max-w-2xl mb-10 sm:mb-12">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">What Drives Us</p>
            <h2 id="mission-heading" class="mt-1.5 text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 font-heading">
                Mission &amp; Vision
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-7 sm:p-9 rounded-2xl border border-slate-200/90 shadow-xs relative overflow-hidden">
                <span class="absolute -top-2 right-4 text-7xl sm:text-8xl font-extrabold font-heading text-emerald-50 select-none" aria-hidden="true">01</span>
                <div class="relative w-11 h-11 rounded-xl bg-emerald-700 text-white flex items-center justify-center shadow-sm">
                    <x-icon name="target" class="w-6 h-6" />
                </div>
                <h3 class="relative mt-5 text-xl sm:text-2xl font-extrabold text-slate-900 font-heading">Our Mission</h3>
                <p class="relative mt-2.5 text-sm text-slate-600 leading-relaxed">
                    To engineer transparent, accessible, certified e-waste logistics across every urban and industrial region — with full adherence to CPCB directives, secure data sanitization, and maximum circular resource recovery.
                </p>
            </div>
            <div class="bg-white p-7 sm:p-9 rounded-2xl border border-slate-200/90 shadow-xs relative overflow-hidden">
                <span class="absolute -top-2 right-4 text-7xl sm:text-8xl font-extrabold font-heading text-emerald-50 select-none" aria-hidden="true">02</span>
                <div class="relative w-11 h-11 rounded-xl bg-emerald-700 text-white flex items-center justify-center shadow-sm">
                    <x-icon name="globe" class="w-6 h-6" />
                </div>
                <h3 class="relative mt-5 text-xl sm:text-2xl font-extrabold text-slate-900 font-heading">Our Vision</h3>
                <p class="relative mt-2.5 text-sm text-slate-600 leading-relaxed">
                    A circular technology economy where zero circuit boards reach municipal landfills, every corporate asset is auditable via immutable custody records, and consumers actively drive climate preservation.
                </p>
            </div>
        </div>
    </div>
</section>

<x-cta-panel
    title="Partner with Us for Certified E-Waste Management"
    subtitle="Whether you are a household with obsolete devices or a corporation refreshing data centers — full compliance, end to end."
    primary-label="Request E-Waste Collection"
    secondary-label="Explore Our Services"
    :secondary-url="route('services')"
/>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/public-about.js') }}" defer></script>
@endpush
