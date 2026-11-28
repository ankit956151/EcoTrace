@extends('layouts.public')

@section('meta_description', 'Certified e-waste lifecycle services for homes and enterprises: data destruction, dismantling, recycling and compliant disposal documentation.')

@section('title', 'Our Services — Certified E-Waste Management & Recycling Solutions')

@section('content')
@php
    $isCustomer = auth()->check() && auth()->user()->role === 'customer';
    $bookUrl = $isCustomer ? route('customer.requests.create') : route('register');
@endphp

<div data-page="public-services">

    <!-- =========================================================================
         1. HERO SECTION (Editorial Split + Quick Service Highlights)
         ========================================================================= -->
    <section class="relative overflow-hidden bg-gradient-to-b from-[#EDF6F0] via-[#F5F9F6] to-[#F8FAF9] border-b border-emerald-100/80">
        <div class="absolute inset-0 pointer-events-none opacity-45" aria-hidden="true"
             style="background-image: linear-gradient(to right, rgb(22 101 52 / 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgb(22 101 52 / 0.05) 1px, transparent 1px); background-size: 48px 48px;"></div>
        <div class="absolute -top-28 right-0 w-[26rem] h-[26rem] rounded-full bg-emerald-200/30 blur-3xl pointer-events-none" aria-hidden="true"></div>

        <div class="container-custom relative py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <h1 class="text-3xl sm:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight text-slate-900 font-heading leading-[1.08] text-balance">
                        Specialized E-Waste Lifecycle Services
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        From 100% free residential doorstep collections to multi-ton corporate IT asset decommissioning — every stage is CPCB/SPCB compliant and tracked end to end.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <a href="{{ $bookUrl }}" class="btn-primary btn-lg rounded-full justify-center shadow-md shadow-emerald-900/15">
                            <span>Request E-Waste Collection</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="{{ route('contact') }}" class="btn-outline btn-lg rounded-full bg-white/90 hover:bg-white justify-center">
                            <span>Enterprise &amp; Bulk Inquiry</span>
                        </a>
                    </div>
                </div>

                <!-- Right: 4-Metric Compliance Bento -->
                <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                    @foreach([
                        ['100% Free', 'Residential doorstep pickup with zero hidden fees'],
                        ['98%+ Recovery', 'Circular metal & polymer extraction rate'],
                        ['NIST 800-88', 'Cryptographic wiping & physical drive shredding'],
                        ['Form-6 Ready', 'Audit-ready statutory manifests & certificates'],
                    ] as [$metric, $label])
                        <div class="bg-white/90 backdrop-blur-sm rounded-2xl border border-emerald-100 p-4 sm:p-5 shadow-xs space-y-1">
                            <p class="text-lg sm:text-xl font-extrabold text-emerald-800 font-heading">{{ $metric }}</p>
                            <p class="text-xs text-slate-600 leading-snug">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         2. DYNAMIC LIFECYCLE SERVICES GRID (With Exact-Dimension Skeleton)
         ========================================================================= -->
    <section class="py-14 lg:py-20 bg-[#F8FAF9]">
        <div class="container-custom">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-10">
                <div class="max-w-xl">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Core Offerings</p>
                    <h2 class="mt-1.5 text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 font-heading">
                        Comprehensive Technology Disposition
                    </h2>
                </div>
                <span id="services-count" class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-semibold text-slate-600 flex-shrink-0">Loading services…</span>
            </div>

            <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
        </div>
    </section>

    <!-- =========================================================================
         3. RESIDENTIAL VS ENTERPRISE SERVICE MATRIX
         ========================================================================= -->
    <section id="services-matrix" class="py-14 lg:py-20 bg-white border-t border-slate-200/80">
        <div class="container-custom">
            <div class="max-w-2xl mb-10 sm:mb-12">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Tailored Plans</p>
                <h2 class="mt-1.5 text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 font-heading">
                    Residential vs Enterprise Service Matrix
                </h2>
                <p class="mt-2 text-sm sm:text-base text-slate-600">
                    Transparent service levels designed for individual households and large enterprise IT fleets alike.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Residential Card -->
                <div class="bg-[#F8FAF9] rounded-3xl border border-slate-200/90 p-7 sm:p-9 flex flex-col justify-between gap-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="badge badge-success text-[10px]">Households &amp; Residents</span>
                            <span class="text-xs font-extrabold text-emerald-700">100% Free Pickup</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 font-heading">Residential E-Waste Collection</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Doorstep collection for old phones, laptops, cables, monitors, and home electronics with zero fees.
                        </p>
                        <ul class="space-y-3 pt-2 text-xs sm:text-sm text-slate-700">
                            @foreach([
                                ['Zero pickup fees', 'Logistics subsidized by circular material recovery'],
                                ['No packing needed', 'Drivers bring protective transit bins & wraps'],
                                ['Flexible windows', 'Morning and evening doorstep collection slots'],
                                ['Green certificate', 'Downloadable recycling proof in your portal'],
                            ] as [$lead, $detail])
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M5 13l4 4L19 7"></path></svg>
                                    </span>
                                    <span><strong class="text-slate-900">{{ $lead }}</strong> — {{ $detail }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <a href="{{ $bookUrl }}" class="btn-primary rounded-full w-full justify-center">Schedule Home Pickup</a>
                </div>

                <!-- Enterprise Card -->
                <div class="relative bg-[#06130D] text-white rounded-3xl border border-emerald-800/80 p-7 sm:p-9 flex flex-col justify-between gap-6 shadow-xl">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-950 border border-emerald-800 text-[10px] font-semibold uppercase tracking-wider text-emerald-300">Commercial &amp; IT Parks</span>
                            <span class="bg-lime-400 text-slate-950 text-[10px] font-bold uppercase tracking-[0.14em] px-3 py-1 rounded-full">Enterprise SLA</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-white font-heading">Corporate ITAD &amp; EPR Compliance</h3>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                            Bulk decommissioning for server arrays, laptop fleets, and network racks — with statutory Form-6 manifests.
                        </p>
                        <ul class="space-y-3 pt-2 text-xs sm:text-sm text-slate-200">
                            @foreach([
                                ['NIST SP 800-88', 'Serialized cryptographic drive sanitization & shredding'],
                                ['Form-6 compliance', 'Statutory pollution board transfer manifests'],
                                ['Asset tagging', 'Barcoded audit ledgers for enterprise IT registries'],
                                ['Dedicated manager', 'Priority scheduling for multi-site rollouts'],
                            ] as [$lead, $detail])
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-emerald-900/90 text-lime-400 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M5 13l4 4L19 7"></path></svg>
                                    </span>
                                    <span><strong class="text-white">{{ $lead }}</strong> — {{ $detail }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <a href="{{ route('contact') }}" class="btn-accent rounded-full text-slate-950 font-bold w-full justify-center">Inquire for Enterprise Fleet</a>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         4. SERVICE FAQS (Interactive Accordion)
         ========================================================================= -->
    <section id="services-faqs" class="hidden py-14 lg:py-18 bg-[#F8FAF9] border-t border-slate-200/80">
        <div class="container-custom max-w-3xl">
            <div class="mb-8">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Good to Know</p>
                <h2 class="mt-1.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 font-heading">Service Questions Answered</h2>
            </div>
            <div id="services-faq-list" class="space-y-3"></div>
        </div>
    </section>

    <x-cta-panel
        title="Ready to Schedule Certified E-Waste Disposal?"
        subtitle="Protect your organization from non-compliance liability while diverting hazardous materials from landfills."
        primary-label="Request E-Waste Collection"
        secondary-label="Contact Enterprise Sales"
        :secondary-url="route('contact')"
    />
</div>
@endsection

@push('scripts')
<script>
    window.EcoTracePage = { bookUrl: @json($bookUrl) };
</script>
<script src="{{ asset('js/pages/public-services.js') }}" defer></script>
@endpush
