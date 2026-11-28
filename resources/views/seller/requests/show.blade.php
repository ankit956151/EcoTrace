@extends('layouts.seller')

@section('title', 'Manage Assignment — EcoTrace')
@section('page_title', 'Order Processing & Chain-of-Custody')

@section('content')
<div class="space-y-5 sm:space-y-6" data-page="seller-assignment" data-uuid="{{ request()->route('id') }}">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('seller.requests.index') }}" class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-brand-700 hover:text-brand-800">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Assigned requests
            </a>
            <div class="mt-1 flex flex-wrap items-center gap-2.5">
                <h1 id="assignment-reference" class="font-mono text-lg sm:text-2xl font-extrabold tracking-tight text-slate-900">Loading…</h1>
                <span id="assignment-status"></span>
            </div>
            <p id="assignment-meta" class="mt-1 text-xs text-slate-500">Loading assignment details…</p>
        </div>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="actions-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Next step</p>
            <h2 id="actions-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Partner dispatch actions</h2>
        </div>
        <div id="assignment-actions" class="p-5 sm:p-6 space-y-4"></div>
    </section>

    <section id="assignment-evidence" class="hidden rounded-2xl bg-brand-950 text-white shadow-sm overflow-hidden" aria-labelledby="evidence-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-emerald-900/70">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-lime-300">Chain of custody</p>
            <h2 id="evidence-heading" class="mt-0.5 text-base font-bold tracking-tight text-white">Handover evidence on record</h2>
        </div>
        <dl id="assignment-evidence-body" class="grid grid-cols-2 lg:grid-cols-4"></dl>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">
        <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 space-y-4 text-xs" aria-labelledby="customer-heading">
            <h2 id="customer-heading" class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">Customer &amp; pickup details</h2>
            <div id="assignment-customer" class="space-y-3"></div>
        </section>

        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 space-y-4" aria-labelledby="manifest-heading">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2.5">
                <h2 id="manifest-heading" class="text-sm font-bold text-slate-900">Hardware items manifest</h2>
                <span id="assignment-item-count" class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-700 tabular-nums">— line(s)</span>
            </div>
            <div id="assignment-items" class="overflow-x-auto"></div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-assignment.js') }}" defer></script>
@endpush
