@extends('layouts.seller')

@section('title', 'Manage Assignment — EcoTrace')
@section('page_title', 'Order Processing & Chain-of-Custody')

@section('content')
<div class="space-y-6" data-page="seller-assignment" data-uuid="{{ request()->route('id') }}">

    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 id="assignment-reference" class="font-mono text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Loading…</h1>
                <span id="assignment-status"></span>
            </div>
            <p id="assignment-meta" class="mt-1 text-xs sm:text-sm text-slate-500">Loading assignment details…</p>
        </div>

        <a href="{{ route('seller.requests.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 min-h-[44px] sm:min-h-[40px] rounded-full bg-white border border-slate-200/90 text-xs sm:text-sm font-semibold text-slate-700 hover:border-brand-600 hover:text-brand-700 shadow-xs transition-colors self-start sm:self-center shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span>Queue</span>
        </a>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="actions-heading">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100">
            <h2 id="actions-heading" class="text-base font-bold text-slate-900 tracking-tight">Partner Dispatch Actions</h2>
        </div>
        <div id="assignment-actions" class="p-4 sm:p-6 space-y-4"></div>
    </section>

    {{-- Unified White Card Treatment for Handover Evidence --}}
    <section id="assignment-evidence" class="hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="evidence-heading">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100">
            <h2 id="evidence-heading" class="text-base font-bold text-slate-900 tracking-tight">Handover Evidence</h2>
        </div>
        <dl id="assignment-evidence-body" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100"></dl>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6 space-y-4 text-xs" aria-labelledby="customer-heading">
            <h2 id="customer-heading" class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Customer &amp; Pickup Details</h2>
            <div id="assignment-customer" class="space-y-4"></div>
        </section>

        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6 space-y-4" aria-labelledby="manifest-heading">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <h2 id="manifest-heading" class="text-base font-bold text-slate-900">Hardware Items Manifest</h2>
                <span id="assignment-item-count" class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-bold text-slate-700 tabular-nums">— line(s)</span>
            </div>
            <div id="assignment-items"></div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-assignment.js') }}" defer></script>
@endpush
