@extends('layouts.public')

@section('meta_description', 'EcoTrace provides certified doorstep e-waste pickup, responsible electronics recycling, and verifiable chain-of-custody tracking.')

@section('title', 'EcoTrace — Responsible E-Waste Recycling & Certified Management')

@section('content')
@php
    $primaryCta = auth()->check()
        ? (auth()->user()->role === 'customer'
            ? route('customer.requests.create')
            : (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('seller.dashboard')))
        : route('register');
@endphp

<div data-page="public-home" class="overflow-hidden">

    <!-- =========================================================================
         1. HERO SECTION (Editorial Split + Bento Visual)
         ========================================================================= -->
    <section class="relative bg-gradient-to-b from-[#EDF6F0] via-[#F5F9F6] to-[#F8FAF9] pt-10 pb-14 sm:pt-14 sm:pb-20 lg:pt-18 lg:pb-24 border-b border-emerald-100/80">
        <!-- Subtle architectural grid & ambient glow -->
        <div class="absolute inset-0 pointer-events-none opacity-45" aria-hidden="true"
             style="background-image: linear-gradient(to right, rgb(22 101 52 / 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgb(22 101 52 / 0.05) 1px, transparent 1px); background-size: 48px 48px;"></div>
        <div class="absolute -top-32 right-0 w-[30rem] h-[30rem] rounded-full bg-emerald-200/35 blur-3xl pointer-events-none" aria-hidden="true"></div>

        <div class="container-custom relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Hero Content -->
                <div class="lg:col-span-6 space-y-6">
                    <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-extrabold tracking-tight text-slate-900 font-heading leading-[1.08] text-balance">
                        Responsible E-Waste Disposal, <span class="text-emerald-700">Verified End to End.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        Book a certified doorstep e-waste pickup in under two minutes. Every device is weighed, tracked through an auditable chain of custody, and recycled with zero landfill waste.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <a href="{{ $primaryCta }}" class="btn-primary btn-lg rounded-full shadow-md shadow-emerald-900/15 justify-center">
                            <span>Request E-Waste Collection</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="{{ route('how-it-works') }}" class="btn-outline btn-lg rounded-full bg-white/90 hover:bg-white justify-center">
                            <span>How Chain-of-Custody Works</span>
                        </a>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="pt-3 flex flex-wrap items-center gap-y-2.5 gap-x-6 text-xs sm:text-sm font-medium text-slate-600">
                        @foreach(['Verified Partners', 'NIST 800-88 Data Wipe', 'Official Recycling Certificate'] as $trust)
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                </span>
                                <span>{{ $trust }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right Hero Visual (Bento Showcase) -->
                <div class="lg:col-span-6 relative">
                    <div class="relative mx-auto max-w-xl lg:max-w-none">
                        <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-emerald-950/15 border-4 border-white bg-slate-100 aspect-[4/3] sm:aspect-[16/11]">
                            <img
                                src="{{ asset('images/ewaste/ewaste-collection.jpg') }}"
                                alt="EcoTrace green recycling bin filled with collected electronic devices and green plant sprig"
                                width="960" height="660"
                                fetchpriority="high"
                                class="w-full h-full object-cover"
                            >
                            <div class="hidden">
                                <img src="{{ asset('images/ewaste/sustainable-tech.jpg') }}" alt="Sustainable Tech">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-slate-950/10 to-transparent" aria-hidden="true"></div>

                            <!-- Top-right compliance pill -->
                            <div class="absolute top-4 right-4 hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-950/75 backdrop-blur-md border border-white/15 text-[11px] font-semibold text-lime-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-lime-400" aria-hidden="true"></span>
                                <span>Zero-Landfill Guarantee</span>
                            </div>

                            <!-- Floating Chain-of-Custody Card -->
                            <div class="absolute bottom-4 left-4 right-4 sm:bottom-5 sm:left-5 sm:right-auto bg-white/95 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-emerald-100 sm:max-w-xs flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-xl bg-emerald-700 text-white flex items-center justify-center shrink-0 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-900 leading-tight">ISO 14001 &amp; CPCB Certified</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Serialized pickup-to-recycler manifest</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         2. ENVIRONMENTAL IMPACT TELEMETRY (Dark Forest-Green Bento Bar)
         ========================================================================= -->
    <section class="relative bg-[#06130D] text-white py-10 lg:py-12 border-y border-emerald-950" aria-label="Environmental impact statistics">
        <div class="container-custom">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
                <div class="rounded-2xl bg-emerald-950/50 border border-emerald-900/70 p-5 sm:p-6 space-y-1.5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-emerald-400">Recovered Mass</p>
                    <p class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white font-heading tracking-tight tabular-nums">
                        <span id="home-stat-weight">{{ number_format($statistics['total_weight_kg'] ?? 480.7, 1) }}</span> <span class="text-lime-400 text-lg font-bold">kg</span>
                    </p>
                    <p class="text-xs text-slate-400">Total E-Waste Collected</p>
                </div>

                <div class="rounded-2xl bg-emerald-950/50 border border-emerald-900/70 p-5 sm:p-6 space-y-1.5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-emerald-400">Circular Units</p>
                    <p class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white font-heading tracking-tight tabular-nums">
                        <span id="home-stat-items">{{ number_format($statistics['total_items_processed'] ?? 80) }}</span><span class="text-lime-400">+</span>
                    </p>
                    <p class="text-xs text-slate-400">Items Recycled &amp; Recovered</p>
                </div>

                <div class="rounded-2xl bg-emerald-950/50 border border-emerald-900/70 p-5 sm:p-6 space-y-1.5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-emerald-400">Logistics Fleet</p>
                    <p class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white font-heading tracking-tight tabular-nums">
                        <span id="home-stat-partners">{{ number_format($statistics['verified_partners'] ?? 2) }}</span>
                    </p>
                    <p class="text-xs text-slate-400">Verified Collection Partners</p>
                </div>

                <div class="rounded-2xl bg-emerald-950/50 border border-emerald-900/70 p-5 sm:p-6 space-y-1.5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-emerald-400">Carbon Offset</p>
                    <p class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white font-heading tracking-tight tabular-nums">
                        <span id="home-stat-co2">{{ number_format($statistics['co2_reduced_kg'] ?? 692.2, 1) }}</span> <span class="text-lime-400 text-lg font-bold">kg</span>
                    </p>
                    <p class="text-xs text-slate-400">Estimated CO₂ Reduced</p>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         3. E-WASTE CATEGORIES ("What Are You Disposing Of?")
         ========================================================================= -->
    <section id="categories" class="py-16 lg:py-22 bg-[#F8FAF9]">
        <div class="container-custom">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10 lg:mb-12">
                <div class="max-w-2xl space-y-2">
                    <span class="inline-block text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Accepted Electronics</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading tracking-tight">
                        What are you disposing of?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600">
                        We collect obsolete, broken, and retired electronics across residential and enterprise hardware categories.
                    </p>
                </div>
                <a href="{{ $primaryCta }}" class="btn-outline btn-sm rounded-full self-start md:self-auto shrink-0">
                    <span>Book Multi-Item Pickup</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <div id="home-categories" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @forelse($categories as $category)
                    <a href="{{ $primaryCta }}" class="group bg-white rounded-2xl border border-slate-200/90 overflow-hidden hover:border-emerald-500/80 hover:shadow-lg hover:shadow-emerald-950/5 transition-all duration-300 flex flex-col">
                        <div class="relative h-36 overflow-hidden bg-emerald-50">
                            <img
                                src="{{ asset($category->image_path ?: 'images/ewaste/laptops.jpg') }}"
                                alt="{{ $category->name }}"
                                loading="lazy"
                                width="360" height="240"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/55 via-slate-950/10 to-transparent" aria-hidden="true"></div>
                            <span class="absolute top-3 left-3 w-9 h-9 rounded-xl bg-white/95 backdrop-blur-sm text-emerald-700 flex items-center justify-center shadow-sm border border-emerald-100">
                                <x-icon :name="$category->icon ?: 'package'" class="w-4 h-4" />
                            </span>
                            <span class="absolute bottom-2.5 right-3 px-2 py-0.5 rounded-full bg-emerald-950/80 backdrop-blur-sm text-[10px] font-semibold text-lime-300 border border-emerald-700/60">
                                Accepted
                            </span>
                        </div>
                        <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-3">
                            <div class="space-y-1.5">
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug group-hover:text-emerald-700 transition-colors">
                                    {{ $category->name }}
                                </h3>
                                @if($category->description)
                                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                                        {{ $category->description }}
                                    </p>
                                @endif
                            </div>
                            <span class="pt-2 border-t border-slate-100 text-xs font-bold text-emerald-700 inline-flex items-center justify-between">
                                <span>Schedule pickup</span>
                                <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-10 text-center text-sm text-slate-500 bg-white rounded-2xl border border-slate-200">
                        No e-waste categories currently loaded.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- =========================================================================
         4. SERVICES SECTION
         ========================================================================= -->
    <section id="services" class="py-16 lg:py-22 bg-white border-t border-slate-200/80">
        <div class="container-custom">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10 lg:mb-12">
                <div class="max-w-2xl space-y-2">
                    <span class="inline-block text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Our Services</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading tracking-tight">
                        Comprehensive E-Waste Lifecycle Services
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600">
                        From doorstep residential pickups to certified corporate IT asset decommissioning, every stage is audited.
                    </p>
                </div>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-emerald-700 hover:text-emerald-800 shrink-0">
                    <span>Explore All Services</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <div id="home-services" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                @forelse($services->take(4) as $service)
                    <div class="group bg-[#F8FAF9] rounded-2xl border border-slate-200/90 p-6 hover:bg-white hover:border-emerald-500/70 hover:shadow-lg hover:shadow-emerald-950/5 transition-all duration-300 flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-700 text-white flex items-center justify-center shadow-sm group-hover:bg-emerald-800 transition-colors">
                                @if(str_contains(strtolower($service->icon ?? ''), 'truck'))
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                                @elseif(str_contains(strtolower($service->icon ?? ''), 'recycle'))
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                @elseif(str_contains(strtolower($service->icon ?? ''), 'sparkles') || str_contains(strtolower($service->icon ?? ''), 'refresh'))
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                                @else
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                @endif
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">
                                {{ $service->title }}
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                {{ $service->short_description }}
                            </p>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-200/70">
                            <a href="{{ route('services') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1">
                                <span>Learn More</span>
                                <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full py-8 text-center text-sm text-slate-500">Services are loading.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- =========================================================================
         5. HOW IT WORKS SECTION (Connected Process Track)
         ========================================================================= -->
    <section id="how-it-works" class="py-16 lg:py-22 bg-[#F4F8F5] border-t border-emerald-100/80">
        <div class="container-custom">
            <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-14 space-y-2">
                <span class="inline-block text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Chain of Custody</span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading tracking-tight">
                    How the EcoTrace System Operates
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    Transparent milestone tracking from your doorstep pickup request to certified material recovery.
                </p>
            </div>

            <div id="home-steps" class="relative grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                <div class="hidden lg:block absolute top-10 left-[10%] right-[10%] h-px bg-emerald-200" aria-hidden="true"></div>
                @php
                    $processSteps = [
                        ['num' => '01', 'title' => 'Submit Request', 'desc' => 'Fill our quick pickup form detailing devices and preferred date.'],
                        ['num' => '02', 'title' => 'Admin Assignment', 'desc' => 'Admin reviews and assigns the nearest certified collection partner.'],
                        ['num' => '03', 'title' => 'Doorstep Collection', 'desc' => 'Verified partner arrives, inspects items, and logs digital receipt.'],
                        ['num' => '04', 'title' => 'Safe Processing', 'desc' => 'Electronics undergo dismantling, data destruction, and recovery.'],
                        ['num' => '05', 'title' => 'Track & Certificate', 'desc' => 'Track progress in real time and download official recycling proof.'],
                    ];
                @endphp

                @foreach($processSteps as $step)
                    <div class="relative bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 flex flex-col items-start shadow-xs hover:border-emerald-500/70 hover:shadow-md transition">
                        <span class="relative z-10 inline-flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-700 text-white font-mono font-bold text-xs shadow-sm mb-4">
                            {{ $step['num'] }}
                        </span>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-1.5">{{ $step['title'] }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('how-it-works') }}" class="btn-outline-brand btn-sm rounded-full">
                    <span>View detailed operational methodology</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         6. WHY CHOOSE ECOTRACE SECTION (Split Image & 2x2 Bento Features)
         ========================================================================= -->
    <section class="py-16 lg:py-22 bg-white border-t border-slate-200/80">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl overflow-hidden shadow-xl border border-slate-200 aspect-[4/3] sm:aspect-[16/11]">
                        <img
                            src="{{ asset('images/ewaste/recycling-center.jpg') }}"
                            alt="EcoTrace certified technician sorting disassembled electronics at recycling center"
                            width="960" height="660"
                            loading="lazy"
                            class="w-full h-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-tr from-slate-950/35 via-transparent to-transparent" aria-hidden="true"></div>
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-6">
                    <div class="space-y-2">
                        <span class="inline-block text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Why Choose EcoTrace</span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading tracking-tight">
                            Engineered for a Cleaner, Safer Planet
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            We bridge the gap between conscientious device owners and government-authorized recyclers, eliminating illegal dumping and toxic contamination.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach([
                            ['Zero-Landfill Policy', 'Toxic components safely neutralized under strict environmental norms.'],
                            ['CPCB / SPCB Verified', 'Every driver and facility holds audited pollution board accreditation.'],
                            ['Real-Time Milestones', 'Track pickup, weighment, and processing with live timestamps.'],
                            ['NIST SP 800-88 Wipe', 'Cryptographic sanitization ensures sensitive data is unrecoverable.'],
                        ] as [$featTitle, $featDesc])
                            <div class="p-4 rounded-xl bg-[#F8FAF9] border border-slate-200/90 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                    </span>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $featTitle }}</h3>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $featDesc }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         7. LATEST BLOG AND ARTICLES
         ========================================================================= -->
    <section class="py-16 lg:py-22 bg-[#F8FAF9] border-t border-slate-200/80">
        <div class="container-custom">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10 sm:mb-12">
                <div class="max-w-xl space-y-2">
                    <span class="inline-block text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Environmental Journal</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading tracking-tight">
                        Latest Insights &amp; Compliance Guides
                    </h2>
                </div>
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-emerald-700 hover:text-emerald-800 shrink-0">
                    <span>View All Articles</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <div id="home-articles" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($articles as $article)
                    <article class="group bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:border-emerald-500/70 hover:shadow-lg transition-all duration-300 flex flex-col">
                        <div class="relative h-44 sm:h-48 overflow-hidden bg-slate-100">
                            <img
                                src="{{ asset($article->image_path ?: 'images/ewaste/sustainable-tech.jpg') }}"
                                alt="{{ $article->title }}"
                                loading="lazy"
                                width="600" height="360"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            >
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/95 backdrop-blur-sm text-emerald-800 shadow-xs">
                                {{ $article->category }}
                            </span>
                        </div>
                        <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2.5 text-xs text-slate-500">
                                    <span>{{ $article->published_at ? $article->published_at->format('M d, Y') : 'Nov 2026' }}</span>
                                    <span aria-hidden="true">·</span>
                                    <span>{{ $article->reading_time_minutes ?? 5 }} min read</span>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug line-clamp-2 group-hover:text-emerald-700 transition">
                                    <a href="{{ route('blog.show', $article->slug) }}">{{ $article->title }}</a>
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $article->excerpt }}
                                </p>
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-100">
                                <a href="{{ route('blog.show', $article->slug) }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1">
                                    <span>Read Article</span>
                                    <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full py-8 text-center text-sm text-slate-500">Articles are loading.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- =========================================================================
         8. TESTIMONIALS SECTION
         ========================================================================= -->
    <section class="py-16 lg:py-22 bg-white border-t border-slate-200/80">
        <div class="container-custom">
            <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                <span class="inline-block text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Community Proof</span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading tracking-tight">
                    Trusted by Households &amp; IT Leaders
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    Real feedback from individuals, compliance officers, and certified collection partners.
                </p>
            </div>

            <div id="home-testimonials" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($testimonials as $testimonial)
                    <div class="bg-[#F8FAF9] rounded-2xl border border-slate-200/90 p-6 flex flex-col justify-between shadow-xs">
                        <div class="space-y-3.5">
                            <div class="flex items-center text-amber-400 gap-0.5" role="img" aria-label="{{ $testimonial->rating }} stars">
                                @for($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                @endfor
                            </div>
                            <blockquote class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                &ldquo;{{ $testimonial->quote }}&rdquo;
                            </blockquote>
                        </div>

                        <div class="pt-4 mt-5 border-t border-slate-200/80 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-800 text-white font-bold text-sm flex items-center justify-center shrink-0">
                                {{ substr($testimonial->author_name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <span class="block text-xs font-bold text-slate-900 truncate">{{ $testimonial->author_name }}</span>
                                <span class="block text-[11px] text-slate-500 truncate">{{ $testimonial->author_role }}</span>
                                @if($testimonial->author_organization)
                                    <span class="block text-[10px] text-emerald-700 font-semibold truncate">{{ $testimonial->author_organization }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full py-8 text-center text-sm text-slate-500">Testimonials are loading.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- =========================================================================
         9. FAQ SECTION (Interactive Accordion)
         ========================================================================= -->
    <section id="faq" class="py-16 lg:py-22 bg-[#F4F8F5] border-t border-emerald-100/80">
        <div class="container-custom max-w-3xl">
            <div class="text-center space-y-2 mb-10">
                <span class="inline-block text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">FAQ</span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading tracking-tight">
                    Frequently Asked Questions
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    Quick answers about pickup logistics, certifications, and device eligibility.
                </p>
            </div>

            <div id="home-faqs" class="space-y-3">
                @forelse($faqs as $index => $faq)
                    <div class="faq-item bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                        <button type="button" id="faq-toggle-{{ $index }}" class="faq-toggle w-full px-5 py-4 text-left flex items-center justify-between gap-4 text-slate-900 font-bold text-sm sm:text-base hover:text-emerald-700 transition" aria-expanded="false" aria-controls="faq-panel-{{ $index }}">
                            <span class="min-w-0">{{ $faq->question }}</span>
                            <svg class="faq-arrow w-5 h-5 text-slate-400 transform transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3" id="faq-panel-{{ $index }}" role="region" aria-labelledby="faq-toggle-{{ $index }}">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-slate-500">No FAQs currently loaded.</p>
                @endforelse
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('faq') }}" class="text-xs sm:text-sm font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1">
                    <span>Visit our complete Help Center &amp; Documentation</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         10. FINAL CTA BANNER
         ========================================================================= -->
    <x-cta-panel
        title="Ready to Dispose of Your E-Waste the Right Way?"
        subtitle="Join thousands of environmentally conscious households and enterprises across India. Schedule your pickup in under two minutes."
        primary-label="Request E-Waste Pickup"
        secondary-label="Explore Services"
        :secondary-url="route('services')"
    />

</div>
@endsection

@push('scripts')
<script>
    window.EcoTracePage = { bookUrl: @json($primaryCta) };
</script>
<script src="{{ asset('js/pages/public-home.js') }}" defer></script>
@endpush
