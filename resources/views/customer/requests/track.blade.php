@extends('layouts.customer')

@section('title', 'Live Tracking — EcoTrace')
@section('account-section', 'Live Tracker')

@section('content')
<div class="space-y-5" data-page="customer-track" data-uuid="{{ request()->route('id') }}">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Live tracker</p>
            <div class="mt-1 flex flex-wrap items-center gap-2.5">
                <h1 id="track-reference" class="font-mono text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">Loading…</h1>
                <span id="track-status"></span>
            </div>
            <p class="mt-1 text-xs text-slate-500">Chain-of-custody status updates for your logged electronic hardware.</p>
        </div>
        <a href="#" id="track-back" class="btn-outline text-xs shrink-0">Back to request</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-8 shadow-sm">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Live Progress</p>
        <h2 class="mt-0.5 text-base font-bold text-slate-900 tracking-tight mb-6">Custody Handover Progression</h2>
        <div id="track-timeline" class="space-y-6 relative"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm text-xs space-y-2">
            <h3 class="text-sm font-bold text-slate-900 tracking-tight border-b border-slate-100 pb-2">Pickup Location</h3>
            <div id="track-location"></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm text-xs space-y-2">
            <h3 class="text-sm font-bold text-slate-900 tracking-tight border-b border-slate-100 pb-2">Assigned Fleet</h3>
            <div id="track-partner"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/customer-request-show.js') }}" defer></script>
@endpush
