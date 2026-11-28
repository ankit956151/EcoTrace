@extends('layouts.seller')

@section('title', 'Assigned Requests — EcoTrace')
@section('page_title', 'Assigned Collection Requests Queue')

@section('content')
<div class="space-y-5 sm:space-y-6" data-page="seller-assignments">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Dispatch queue</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Assigned collection orders</h1>
            <p class="mt-1 text-sm text-slate-500">Accept dispatch offers, record doorstep handovers and move orders through the lifecycle.</p>
        </div>
        <span id="assignment-total" class="inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 tabular-nums shrink-0 self-start sm:self-auto">— total</span>
    </div>

    <nav id="assignment-filters" class="flex flex-wrap items-center gap-2" aria-label="Filter assigned requests by status">
        <button type="button" data-status="" aria-current="page" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border transition-colors bg-brand-700 border-brand-700 text-white shadow-sm">All</button>
        <button type="button" data-status="offered" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">New offers</button>
        <button type="button" data-status="accepted" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Accepted</button>
        <button type="button" data-status="in_transit" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">In transit</button>
        <button type="button" data-status="collected" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Collected</button>
        <button type="button" data-status="received" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Received</button>
        <button type="button" data-status="completed" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Completed</button>
        <button type="button" data-status="declined" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Declined</button>
    </nav>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="queue-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Order ledger</p>
                <h2 id="queue-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">All orders</h2>
            </div>
        </div>
        <div id="assignment-results"></div>
        <div id="assignment-pagination"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-assignments.js') }}" defer></script>
@endpush
