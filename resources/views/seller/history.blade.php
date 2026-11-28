@extends('layouts.seller')

@section('title', 'Collection History — EcoTrace')
@section('page_title', 'Completed Collection Archive')

@section('content')
<div class="space-y-5 sm:space-y-6" data-page="seller-history">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Archive</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Collection history</h1>
            <p class="mt-1 text-sm text-slate-500">Every order you marked completed, with its handover record available on the detail page.</p>
        </div>
        <span id="history-total" class="inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 tabular-nums shrink-0 self-start sm:self-auto">— completed</span>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="history-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Order ledger</p>
            <h2 id="history-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Completed orders</h2>
        </div>
        <div id="history-results"></div>
        <div id="history-pagination"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-history.js') }}" defer></script>
@endpush
