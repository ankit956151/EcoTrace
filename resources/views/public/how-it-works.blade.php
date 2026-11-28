@extends('layouts.public')

@section('meta_description', 'Follow your e-waste from doorstep pickup to certified recycling with partner verification, custody tracking and auditable outcomes.')

@section('title', 'How It Works — Step-by-Step E-Waste Collection & Recycling Workflow')

@section('content')
@php
    $primaryCta = auth()->check()
        ? (auth()->user()->role === 'customer'
            ? route('customer.requests.create')
            : (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('seller.dashboard')))
        : route('register');
@endphp

<div data-page="public-how-it-works">

    <!-- =========================================================================
         1. HERO SECTION (Workflow Overview + 4-Actor Custody Visual)
         ========================================================================= -->
    <section class="relative overflow-hidden bg-gradient-to-b from-[#EDF6F0] via-[#F5F9F6] to-[#F8FAF9] border-b border-emerald-100/80">
        <div class="absolute inset-0 pointer-events-none opacity-45" aria-hidden="true"
             style="background-image: linear-gradient(to right, rgb(22 101 52 / 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgb(22 101 52 / 0.05) 1px, transparent 1px); background-size: 48px 48px;"></div>
        <div class="absolute -top-28 right-0 w-[26rem] h-[26rem] rounded-full bg-emerald-200/30 blur-3xl pointer-events-none" aria-hidden="true"></div>

        <div class="container-custom relative py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <h1 class="text-3xl sm:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight text-slate-900 font-heading leading-[1.08] text-balance">
                        How the EcoTrace System Operates
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        From doorstep request to certified material recovery — every device handoff is weighed, timestamped, and logged in a complete chain of custody.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <a href="{{ $primaryCta }}" class="btn-primary btn-lg rounded-full justify-center shadow-md shadow-emerald-900/15">
                            <span>Schedule E-Waste Pickup</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="{{ route('services') }}" class="btn-outline btn-lg rounded-full bg-white/90 hover:bg-white justify-center">
                            <span>View Services</span>
                        </a>
                    </div>
                </div>

                <!-- Right: 4-Actor Chain of Custody Card -->
                <div class="lg:col-span-5 bg-[#06130D] text-white rounded-3xl border border-emerald-900/70 p-6 sm:p-7 shadow-xl space-y-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-lime-400">Accountable Custody Chain</p>
                    <ol class="space-y-3">
                        @foreach([
                            ['01', 'Customer', 'Submits device list & pickup window'],
                            ['02', 'Admin', 'Verifies & assigns nearest CPCB partner'],
                            ['03', 'Collection Partner', 'Picks up, weighs & logs digital receipt'],
                            ['04', 'Recycler', 'Sanitizes data, recovers metals & issues certificate'],
                        ] as [$num, $actor, $roleDesc])
                            <li class="flex items-center gap-3.5 p-3 rounded-2xl bg-emerald-950/60 border border-emerald-900/60">
                                <span class="w-8 h-8 rounded-xl bg-emerald-700 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0">{{ $num }}</span>
                                <div class="min-w-0">
                                    <p class="text-xs sm:text-sm font-bold text-white leading-tight">{{ $actor }}</p>
                                    <p class="text-[11px] text-slate-300 leading-snug mt-0.5">{{ $roleDesc }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         2. DYNAMIC STEP-BY-STEP TIMELINE (With Exact-Dimension Skeleton)
         ========================================================================= -->
    <section class="py-14 lg:py-20 bg-[#F8FAF9]">
        <div class="container-custom max-w-4xl">
            <div class="mb-10 text-center max-w-2xl mx-auto space-y-2">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Step-by-Step Lifecycle</p>
                <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 font-heading">
                    End-to-End Traceable Chain of Custody
                </h2>
            </div>

            <ol id="how-it-works-steps" class="relative space-y-4 before:absolute before:inset-y-6 before:left-[1.75rem] before:w-px before:bg-emerald-200" aria-live="polite"></ol>
        </div>
    </section>

    <!-- =========================================================================
         3. KEY BENEFITS & GUARANTEES
         ========================================================================= -->
    <section class="py-14 lg:py-20 bg-white border-t border-slate-200/80">
        <div class="container-custom">
            <div class="max-w-2xl mb-10 sm:mb-12">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Why It Matters</p>
                <h2 class="mt-1.5 text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 font-heading">
                    Key Benefits for Generators &amp; Enterprises
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach([
                    ['circle-dollar-sign', '100% free doorstep collection', 'Zero pickup fees for residential items — logistics are subsidized by circular resource recovery.'],
                    ['shield-check', 'Certified data erasure', 'NIST SP 800-88 compliant wiping keeps your files and corporate data unrecoverable.'],
                    ['file-text', 'Audit-ready green certificate', 'A serialized Certificate of Recycling for every completed request — ready for ESG reporting.'],
                    ['map-pin', 'Milestone visibility', 'Follow dispatch, weighment, facility transfer, and completion on your dashboard timeline.'],
                ] as [$icon, $title, $desc])
                    <div class="p-6 rounded-2xl bg-[#F8FAF9] border border-slate-200/90 space-y-3 hover:border-emerald-500/70 transition">
                        <div class="w-11 h-11 rounded-xl bg-emerald-700 text-white flex items-center justify-center shadow-sm">
                            <x-icon :name="$icon" class="w-5 h-5" />
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">{{ $title }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================================
         4. WORKFLOW FAQS (Interactive Accordion)
         ========================================================================= -->
    <section id="how-it-works-faqs" class="hidden py-14 lg:py-18 bg-[#F8FAF9] border-t border-slate-200/80">
        <div class="container-custom max-w-3xl">
            <div class="mb-8">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Good to Know</p>
                <h2 class="mt-1.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 font-heading">Workflow FAQs</h2>
            </div>
            <div id="how-it-works-faq-list" class="space-y-3"></div>
        </div>
    </section>

    <x-cta-panel
        title="Ready to Begin Your E-Waste Collection Request?"
        subtitle="Submit your device list in minutes — then track the audit trail until certified, zero-landfill processing."
        primary-label="Schedule E-Waste Pickup Now"
    />
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/public-how-it-works.js') }}" defer></script>
@endpush
