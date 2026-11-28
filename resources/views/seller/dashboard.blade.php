@extends('layouts.seller')

@section('title', 'Partner Dashboard — EcoTrace')
@section('page_title', 'Collection Partner Operations Dashboard')

@section('content')
<div class="space-y-5 sm:space-y-6" data-page="seller-dashboard">

    <div id="verification-notice" class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm" role="status">
        <div class="flex items-start gap-3 text-xs">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <h2 class="font-bold">Compliance verification pending</h2>
                <p class="text-amber-800 mt-0.5">Upload your State Pollution Control Board authorization and corporate registration so an admin can verify your organization.</p>
            </div>
        </div>
        <a href="{{ route('seller.documents') }}" class="btn-primary shrink-0 self-start sm:self-auto">Upload documents</a>
    </div>

    <section class="relative overflow-hidden rounded-2xl bg-brand-950 text-white shadow-sm" aria-labelledby="welcome-heading">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true"
             style="background-image: linear-gradient(to right, rgb(163 230 53 / 0.06) 1px, transparent 1px), linear-gradient(to bottom, rgb(163 230 53 / 0.06) 1px, transparent 1px); background-size: 40px 40px;"></div>
        <div class="relative px-6 py-7 sm:px-8 sm:py-9 grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
            <div class="md:col-span-7 space-y-3.5">
                <p class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-lime-300">
                    <span class="inline-flex w-2 h-2 rounded-full bg-lime-400" aria-hidden="true"></span>
                    Partner Operations
                </p>
                <h1 id="welcome-heading" data-bind="company-name" class="text-2xl sm:text-4xl font-extrabold tracking-tight font-heading text-white text-balance leading-[1.15]">Loading…</h1>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs sm:text-sm text-emerald-100/80">
                    <span data-bind="verification-badge">{!! (new \Illuminate\Support\HtmlString('<span class="text-emerald-200">Loading…</span>')) !!}</span>
                    <span>Reg: <span class="font-mono text-emerald-50" data-bind="registration-number">—</span></span>
                    <span class="hidden sm:inline text-emerald-700" aria-hidden="true">&bull;</span>
                    <span>Territory: <span data-bind="service-areas">not set</span></span>
                </div>
                <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                    <a href="{{ route('seller.requests.index') }}" class="btn-accent justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Assigned requests
                    </a>
                    <a href="{{ route('seller.schedule') }}" class="inline-flex items-center justify-center gap-2 px-4 min-h-[44px] rounded-lg text-sm font-semibold text-emerald-100 border border-emerald-800 hover:bg-emerald-900 hover:text-white transition-colors">
                        Pickup schedule
                    </a>
                </div>
            </div>
            <div class="md:col-span-5">
                <div class="rounded-xl bg-white/[0.06] border border-white/10 backdrop-blur-sm p-5 sm:p-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-400">Operations snapshot</p>
                    <dl class="mt-4 grid grid-cols-3 gap-3 divide-x divide-white/10">
                        <div class="pr-3">
                            <dt class="text-[10px] sm:text-[11px] font-semibold text-emerald-200/70 leading-tight">Open<br>Offers</dt>
                            <dd class="mt-1.5 text-2xl sm:text-3xl font-extrabold font-heading tabular-nums text-white" data-bind="pending-offers">0</dd>
                        </div>
                        <div class="px-3">
                            <dt class="text-[10px] sm:text-[11px] font-semibold text-emerald-200/70 leading-tight">Active<br>Pickups</dt>
                            <dd class="mt-1.5 text-2xl sm:text-3xl font-extrabold font-heading tabular-nums text-lime-300" data-bind="active-pickups">0</dd>
                        </div>
                        <div class="pl-3">
                            <dt class="text-[10px] sm:text-[11px] font-semibold text-emerald-200/70 leading-tight">Completed</dt>
                            <dd class="mt-1.5 text-2xl sm:text-3xl font-extrabold font-heading tabular-nums text-emerald-300" data-bind="completed-pickups">0</dd>
                        </div>
                    </dl>
                    <a href="{{ route('seller.history') }}" class="mt-4 pt-4 border-t border-white/10 flex items-center justify-between gap-2 text-xs font-semibold text-emerald-200 hover:text-white transition-colors">
                        Open collection archive
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div id="seller-stats" class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4" aria-busy="true"></div>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="assigned-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Dispatch Queue</p>
                <h2 id="assigned-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Assigned collection orders</h2>
            </div>
            <a href="{{ route('seller.requests.index') }}" class="text-xs font-bold text-brand-700 hover:text-brand-800 whitespace-nowrap shrink-0">
                View full queue &rarr;
            </a>
        </div>
        <div id="seller-assignments"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-dashboard.js') }}" defer></script>
@endpush
