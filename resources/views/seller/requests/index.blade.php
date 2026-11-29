@extends('layouts.seller')

@section('title', 'Assigned Requests — EcoTrace')
@section('page_title', 'Assigned Collection Requests Queue')

@section('content')
<div class="space-y-6" data-page="seller-assignments">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Assigned collection orders</h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Manage dispatch offers, upcoming scheduled pickups, in-transit jobs, and completed history.</p>
        </div>
        <span id="assignment-total" class="inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200/90 text-xs font-bold text-slate-700 tabular-nums shrink-0 self-start sm:self-center shadow-xs">— total</span>
    </section>

    {{-- Clean wrapping status tabs with zero horizontal scroll --}}
    <nav id="assignment-filters" class="flex flex-wrap items-center gap-2" aria-label="Filter assigned requests by status">
        <button type="button" data-status="" aria-current="page" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors bg-brand-700 border-brand-700 text-white shadow-xs cursor-pointer">All Requests</button>
        <button type="button" data-status="offered" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700 cursor-pointer">New Offers</button>
        <button type="button" data-status="accepted" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700 cursor-pointer">Accepted</button>
        <button type="button" data-status="scheduled_pickups" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700 cursor-pointer">Scheduled Pickups</button>
        <button type="button" data-status="in_transit" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700 cursor-pointer">In Transit</button>
        <button type="button" data-status="collected" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700 cursor-pointer">Collected</button>
        <button type="button" data-status="completed" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700 cursor-pointer">Completed</button>
        <button type="button" data-status="declined" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700 cursor-pointer">Declined</button>
    </nav>

    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="queue-heading">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <h2 id="queue-heading" class="text-base font-bold text-slate-900 tracking-tight">All Requests</h2>
            <span id="schedule-territory-pill" class="hidden text-xs font-medium text-slate-500 truncate"></span>
        </div>
        <div id="assignment-results"></div>
        <div id="assignment-pagination"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-assignments.js') }}" defer></script>
@endpush
