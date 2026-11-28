@extends('layouts.customer')

@section('title', 'Request Details — EcoTrace')
@section('account-section', 'Request Details')

@section('content')
<div class="space-y-5" data-page="customer-request" data-uuid="{{ request()->route('id') }}">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Request details</p>
            <div class="mt-1 flex flex-wrap items-center gap-2.5">
                <h1 id="request-reference" class="font-mono text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Loading…</h1>
                <span id="request-status"></span>
            </div>
            <p id="request-submitted" class="mt-1 text-xs text-slate-500">—</p>
        </div>
        <div id="request-actions" class="flex flex-wrap items-center gap-2 shrink-0"></div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-sm">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Chain of Custody</p>
        <h2 class="mt-0.5 text-base font-bold text-slate-900 tracking-tight mb-6">Collection Timeline</h2>
        <div id="request-timeline" class="grid grid-cols-1 sm:grid-cols-5 gap-4 relative"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Items Manifest</p>
            <h2 class="mt-0.5 text-base font-bold text-slate-900 tracking-tight border-b border-slate-100 pb-3">E-Waste Items</h2>
            <div id="request-items" class="overflow-x-auto"></div>
            <div id="request-instructions" class="hidden p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 mt-4"></div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-3 text-xs">
                <h3 class="text-sm font-bold text-slate-900 tracking-tight border-b border-slate-100 pb-2">Pickup Location</h3>
                <div id="request-location"></div>
                <div id="request-schedule" class="pt-2 border-t border-slate-100"></div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-3 text-xs">
                <h3 class="text-sm font-bold text-slate-900 tracking-tight border-b border-slate-100 pb-2">Assigned Partner</h3>
                <div id="request-partner"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/customer-request-show.js') }}" defer></script>
@endpush
