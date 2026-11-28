@extends('layouts.customer')

@section('title', 'Collection History & Certificates — EcoTrace')
@section('account-section', 'History & Certificates')

@section('content')
<div class="space-y-5" data-page="customer-history">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Archive</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Collection History &amp; Certificates</h1>
            <p class="mt-1 text-sm text-slate-500">Download official proof of disposal for every completed pickup.</p>
        </div>
        <span id="history-total" class="inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 tabular-nums shrink-0 self-start sm:self-auto">— total</span>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="completed-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Completed</p>
            <h2 id="completed-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Collected Lifecycle Pickups</h2>
        </div>
        <div id="history-results"></div>
        <div id="history-pagination"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/customer-history.js') }}" defer></script>
@endpush
