@extends('layouts.public')

@section('meta_description', 'See EcoTrace operations in the field: verified pickups, certified facilities, safe dismantling and traceable final outcomes.')

@section('title', 'Gallery — EcoTrace Operations')

@section('content')
<noscript><style>.gallery-card{opacity:1 !important;transform:none !important}</style></noscript>

@php
    $authUser = auth()->user();
    $primaryCta = $authUser
        ? ($authUser->role === 'customer'
            ? route('customer.requests.create')
            : ($authUser->role === 'admin' ? route('admin.dashboard') : route('seller.dashboard')))
        : route('register');
@endphp

<div data-page="public-gallery">
<section class="relative overflow-hidden bg-gradient-to-b from-[#EDF6F0] via-[#F5F9F6] to-[#F8FAF9] border-b border-emerald-100/80">
    <div class="absolute inset-0 pointer-events-none opacity-45" aria-hidden="true"
         style="background-image: linear-gradient(to right, rgb(22 101 52 / 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgb(22 101 52 / 0.05) 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute -top-24 right-0 w-96 h-96 rounded-full bg-emerald-200/30 blur-3xl pointer-events-none" aria-hidden="true"></div>

    <div class="container-custom relative pt-10 pb-14 sm:pt-14 sm:pb-18 lg:pt-20 lg:pb-22">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-extrabold tracking-tight text-slate-900 font-heading leading-[1.08] text-balance">
                    E-waste disposal, <span class="text-emerald-700">photographed end to end.</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                    Doorstep routes, processing floors, and corporate de-commissions — how the chain of custody actually looks, plate by plate.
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
                    @foreach(['Doorstep routes, logged photographically', 'Facility intake to outcome', 'Certified processing record'] as $point)
                        <li class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-6">
                <div id="gallery-feature" class="relative mx-auto max-w-lg lg:max-w-none">
                    <div class="w-full aspect-[4/3] sm:aspect-[16/11] rounded-2xl bg-emerald-100/70 border border-emerald-200/60 animate-pulse" aria-hidden="true"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#06130D] text-emerald-50" aria-label="Gallery field ledger">
    <div class="container-custom py-8 sm:py-10">
        <div class="flex flex-col lg:flex-row lg:items-center gap-6 lg:gap-10">
            <div class="lg:w-64 flex-shrink-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-lime-400">Field Ledger</p>
                <p class="mt-1 text-sm font-semibold text-white">Counted from this archive</p>
                <p id="gallery-sample-note" class="hidden mt-1.5 text-[10px] text-emerald-300/80 leading-snug">Includes illustrative sample plates.</p>
            </div>
            <dl class="grid grid-cols-2 md:grid-cols-4 flex-1 divide-x divide-emerald-900/70 border border-emerald-900/70 rounded-2xl overflow-hidden bg-emerald-950/30">
                <div class="px-4 sm:px-6 py-4 sm:py-5">
                    <dt class="sr-only">Plates in archive</dt>
                    <dd id="ledger-total" class="text-2xl sm:text-3xl font-extrabold text-white font-heading tabular-nums leading-none">—</dd>
                    <dd class="mt-1.5 text-[10px] sm:text-[11px] font-semibold text-emerald-300/90 leading-snug">Plates in this archive</dd>
                </div>
                <div class="px-4 sm:px-6 py-4 sm:py-5">
                    <dt class="sr-only">Categories covered</dt>
                    <dd id="ledger-categories" class="text-2xl sm:text-3xl font-extrabold text-white font-heading tabular-nums leading-none">—</dd>
                    <dd class="mt-1.5 text-[10px] sm:text-[11px] font-semibold text-emerald-300/90 leading-snug">Streams covered</dd>
                </div>
                <div class="px-4 sm:px-6 py-4 sm:py-5">
                    <dt class="sr-only">Completed pickups</dt>
                    <dd id="ledger-pickups" class="text-2xl sm:text-3xl font-extrabold text-white font-heading tabular-nums leading-none">—</dd>
                    <dd class="mt-1.5 text-[10px] sm:text-[11px] font-semibold text-emerald-300/90 leading-snug">Completed doorstep collections</dd>
                </div>
                <div class="px-4 sm:px-6 py-4 sm:py-5">
                    <dt class="sr-only">Verified partners</dt>
                    <dd id="ledger-partners" class="text-2xl sm:text-3xl font-extrabold text-white font-heading tabular-nums leading-none">—</dd>
                    <dd class="mt-1.5 text-[10px] sm:text-[11px] font-semibold text-emerald-300/90 leading-snug">CPCB / SPCB authorised partners</dd>
                </div>
            </dl>
        </div>
    </div>
</section>

<section id="plates" class="bg-white border-t border-slate-200 pt-12 pb-6 sm:pt-16 sm:pb-8 lg:pt-20 lg:pb-10" aria-labelledby="plates-heading">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8 sm:mb-10">
            <div class="max-w-xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Plate Archive</p>
                <h2 id="plates-heading" class="mt-1.5 text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900 font-heading">
                    Every plate, numbered.
                </h2>
                <p class="mt-2 text-sm sm:text-base text-slate-600">Tap any plate for the full dossier — category, field notes and record date.</p>
            </div>
            <span id="gallery-plate-count" class="text-xs font-semibold text-slate-500 tabular-nums flex-shrink-0">— plates</span>
        </div>

        <div id="gallery-filters" class="mb-8 sm:mb-10"></div>
        <div id="gallery-grid-wrap"></div>
    </div>
</section>

<x-cta-panel
    title="Want your site logged the same way?"
    subtitle="Certified doorstep pickup, photographic chain of custody, and an outcome certificate — booked in minutes."
    secondary-label="Talk to the Field Team"
    :secondary-url="route('contact')"
/>

<div id="gallery-lightbox" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/90 backdrop-blur-md opacity-0 transition-opacity duration-200 motion-reduce:transition-none" role="dialog" aria-modal="true" aria-label="Gallery photograph viewer" aria-hidden="true">
    <p class="absolute top-4 left-4 sm:top-6 sm:left-6 text-[10px] font-mono font-bold uppercase tracking-[0.25em] text-lime-300/90">Plate <span id="lightbox-counter-inline">01</span></p>

    <button type="button" id="lightbox-close" class="absolute top-3 right-3 sm:top-5 sm:right-5 w-11 h-11 rounded-full border border-white/15 bg-white/5 hover:bg-white/15 text-white flex items-center justify-center transition-colors" aria-label="Close viewer (Escape)">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>

    <button type="button" id="lightbox-prev" class="absolute left-2 sm:left-5 top-1/2 -translate-y-1/2 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-white/15 bg-white/5 hover:bg-white/15 text-white flex items-center justify-center transition-colors" aria-label="Previous photograph">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </button>

    <button type="button" id="lightbox-next" class="absolute right-2 sm:right-5 top-1/2 -translate-y-1/2 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-white/15 bg-white/5 hover:bg-white/15 text-white flex items-center justify-center transition-colors" aria-label="Next photograph">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
    </button>

    <figure id="lightbox-figure" class="relative w-auto max-w-full sm:max-w-3xl flex flex-col items-center transform scale-[0.97] transition-transform duration-300 motion-reduce:transition-none">
        <img id="lightbox-image" src="" alt="" class="max-h-[62vh] sm:max-h-[68vh] w-auto max-w-full rounded-lg border border-white/10 shadow-2xl object-contain bg-slate-900">
        <figcaption class="w-full mt-3 sm:mt-4 border-t border-white/15 pt-3 flex flex-wrap items-end justify-between gap-3">
            <div class="min-w-0 max-w-xl">
                <div class="flex items-center gap-3">
                    <span id="lightbox-category" class="inline-flex items-center px-2 py-0.5 rounded bg-lime-300 text-slate-950 text-[9px] font-bold uppercase tracking-[0.18em]"></span>
                    <span id="lightbox-date" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.2em]"></span>
                </div>
                <h2 id="lightbox-title" class="mt-1.5 text-sm sm:text-base font-bold text-white font-heading leading-snug"></h2>
                <p id="lightbox-description" class="mt-1 text-[11px] sm:text-xs text-slate-300 leading-snug"></p>
            </div>
            <p class="text-[10px] font-mono font-bold text-slate-400 tabular-nums shrink-0"><span id="lightbox-counter"></span> <span aria-hidden="true">/</span> <span id="lightbox-total"></span></p>
        </figcaption>
        <p class="absolute -bottom-7 sm:-bottom-8 left-0 right-0 text-center text-[9px] font-mono text-slate-500 uppercase tracking-[0.25em] hidden sm:block">Arrow keys navigate · Esc closes</p>
    </figure>
</div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/public-gallery.js') }}" defer></script>
@endpush
