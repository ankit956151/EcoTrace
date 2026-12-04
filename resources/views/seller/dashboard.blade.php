@extends('layouts.seller')

@section('title', 'Partner Dashboard — EcoTrace')
@section('page_title', 'Collection Partner Operations & Reports')

@section('content')
<div class="space-y-6" data-page="seller-dashboard">

    {{-- Top Page Header --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4" aria-labelledby="welcome-heading">
        <div class="min-w-0">
            <h1 id="welcome-heading" data-bind="company-name" class="text-xl sm:text-2xl font-semibold tracking-tight font-heading text-slate-900 break-words">
                Loading…
            </h1>
            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-xs sm:text-sm text-slate-500">
                <span data-bind="verification-badge"><span class="text-slate-400">Loading…</span></span>
                <span>Reg: <span class="font-mono font-medium text-slate-700 break-all" data-bind="registration-number">—</span></span>
                <span class="hidden sm:inline text-slate-300" aria-hidden="true">&middot;</span>
                <span class="break-words">Territory: <span class="font-medium text-slate-700" data-bind="service-areas">not set</span></span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('seller.requests.index') }}"
               class="inline-flex items-center gap-2 px-3.5 h-9 rounded-md bg-brand-700 text-white hover:bg-brand-800 text-xs font-medium transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                <span>Assigned Queue</span>
            </a>
            <a href="{{ route('seller.requests.index', ['status' => 'scheduled_pickups']) }}"
               class="inline-flex items-center gap-2 px-3.5 h-9 rounded-md bg-white border border-slate-200 text-slate-700 hover:border-slate-300 hover:bg-slate-50 text-xs font-medium transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span>Schedule</span>
            </a>
            <a href="{{ route('seller.documents') }}"
               class="inline-flex items-center gap-2 px-3.5 h-9 rounded-md bg-white border border-slate-200 text-slate-700 hover:border-slate-300 hover:bg-slate-50 text-xs font-medium transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Documents</span>
            </a>
        </div>
    </section>

    {{-- Verification Notice (Shown only when partner is not verified) --}}
    <div id="verification-notice" class="hidden p-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-4" role="status">
        <div class="flex items-start gap-3 text-xs sm:text-sm min-w-0">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <div class="min-w-0">
                <h2 class="font-semibold text-amber-950">Compliance verification pending</h2>
                <p class="text-xs text-amber-800 mt-0.5">Upload your State Pollution Control Board authorization and corporate registration for admin verification.</p>
            </div>
        </div>
        <a href="{{ route('seller.documents') }}" class="inline-flex items-center justify-center h-9 px-4 rounded-md bg-brand-700 text-white hover:bg-brand-800 text-xs font-medium shrink-0 self-start sm:self-center transition-colors">Upload Documents</a>
    </div>

    {{-- 4 KPI Metric Cards --}}
    <section aria-label="Partner performance metrics">
        <div id="seller-stats" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" aria-busy="true"></div>
    </section>

    {{-- Partner Analytics & Reports Charts --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch" aria-label="Partner performance reports">
        {{-- Left (5 cols): Pipeline Distribution --}}
        <article class="lg:col-span-5 bg-white rounded-lg border border-slate-200 p-5 flex flex-col justify-between min-w-0">
            <div class="border-b border-slate-100 pb-3.5 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900">Assignment Pipeline Report</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Live breakdown across dispatch stages</p>
                </div>
                <span id="report-total-badge" class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-xs font-medium tabular-nums shrink-0">— orders</span>
            </div>
            <div id="seller-pipeline-chart" class="pt-4 flex-1 flex flex-col justify-center"></div>
        </article>

        {{-- Right (7 cols): 6-Month Collection Volume Trend --}}
        <article class="lg:col-span-7 bg-white rounded-lg border border-slate-200 p-5 flex flex-col justify-between min-w-0">
            <div class="border-b border-slate-100 pb-3.5 flex flex-wrap items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900">6-Month Collection Trend</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Assigned orders vs completed collections per month</p>
                </div>
                <div class="flex items-center gap-3 text-xs font-medium text-slate-600 shrink-0">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-xs bg-emerald-200"></span>Assigned</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-xs bg-brand-700"></span>Completed</span>
                </div>
            </div>
            <div id="seller-monthly-chart" class="pt-5 flex-1 flex flex-col justify-end"></div>
        </article>
    </section>

    {{-- 12-Column Operational Queue & Compliance/Recent Rail --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Main Operational Area (8 Cols): Dispatch Queue --}}
        <section class="lg:col-span-8 bg-white rounded-lg border border-slate-200 overflow-hidden min-w-0" aria-labelledby="assigned-heading">
            <div class="px-5 py-4 border-b border-slate-200/80 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="assigned-heading" class="text-sm font-semibold text-slate-900">Active Dispatch Queue</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Latest collection assignments — full address and schedule visible without scrolling</p>
                </div>
                <a href="{{ route('seller.requests.index') }}"
                   class="inline-flex items-center gap-1 px-2.5 h-8 rounded-md border border-slate-200 bg-white text-xs font-medium text-slate-600 hover:text-slate-900 hover:border-slate-300 transition-colors shrink-0">
                    <span>View all</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div id="seller-assignments"></div>
        </section>

        {{-- Right Rail (4 Cols): Compliance Summary & Recent Completed Report --}}
        <aside class="lg:col-span-4 space-y-5 min-w-0" aria-label="Partner compliance and recent completions">
            <section class="bg-white rounded-lg border border-slate-200 p-5 space-y-4" aria-labelledby="compliance-card-heading">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                    <h2 id="compliance-card-heading" class="text-sm font-semibold text-slate-900">Compliance &amp; Territory</h2>
                    <a href="{{ route('seller.documents') }}" class="text-xs font-medium text-brand-700 hover:text-brand-800 hover:underline">Manage</a>
                </div>
                <dl class="space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500 shrink-0">Status</dt>
                        <dd data-bind="verification-badge"><span class="text-slate-400">—</span></dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-slate-500 shrink-0">Registration</dt>
                        <dd class="font-mono font-medium text-slate-800 break-all text-right" data-bind="registration-number">—</dd>
                    </div>
                    <div class="space-y-1.5 pt-1 border-t border-slate-100">
                        <dt class="text-slate-500">Service Territory</dt>
                        <dd id="compliance-areas-list" class="flex flex-wrap gap-1.5 text-slate-700">
                            <span class="text-slate-400">not set</span>
                        </dd>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 text-center">
                        <div class="rounded-md bg-emerald-50/70 border border-emerald-200/70 p-2.5">
                            <p class="text-[11px] font-medium text-emerald-700">Approved</p>
                            <p id="dash-docs-approved" class="text-base font-semibold font-heading text-slate-900 tabular-nums mt-0.5">0</p>
                        </div>
                        <div class="rounded-md bg-amber-50/70 border border-amber-200/70 p-2.5">
                            <p class="text-[11px] font-medium text-amber-700">Pending</p>
                            <p id="dash-docs-pending" class="text-base font-semibold font-heading text-slate-900 tabular-nums mt-0.5">0</p>
                        </div>
                        <div class="rounded-md bg-rose-50/70 border border-rose-200/70 p-2.5">
                            <p class="text-[11px] font-medium text-rose-700">Rejected</p>
                            <p id="dash-docs-rejected" class="text-base font-semibold font-heading text-slate-900 tabular-nums mt-0.5">0</p>
                        </div>
                    </div>
                </dl>
            </section>

            <section class="bg-white rounded-lg border border-slate-200 overflow-hidden" aria-labelledby="recent-completed-heading">
                <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between gap-2">
                    <h2 id="recent-completed-heading" class="text-sm font-semibold text-slate-900">Recent Completed</h2>
                    <a href="{{ route('seller.requests.index', ['status' => 'completed']) }}" class="text-xs font-medium text-brand-700 hover:underline">History</a>
                </div>
                <div id="seller-recent-completed"></div>
            </section>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-dashboard.js') }}" defer></script>
@endpush
