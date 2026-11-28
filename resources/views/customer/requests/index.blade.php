@extends('layouts.customer')

@section('title', 'My Requests — EcoTrace')
@section('account-section', 'My Requests')

@section('content')
<div class="space-y-5" data-page="customer-requests">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Order history</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">My Collection Requests</h1>
            <p class="mt-1 text-sm text-slate-500">Track every pickup from allocation to certified disposal.</p>
        </div>
        <a href="{{ route('customer.requests.create') }}" class="btn-primary shrink-0 self-start sm:self-auto">New Request</a>
    </div>

    <div class="sticky top-16 sm:top-20 z-20 -mx-1 px-1 py-2 bg-[#F8FAF7]/95 backdrop-blur-sm rounded-xl">
        <div id="request-filters" class="flex items-center gap-2 overflow-x-auto pb-0.5" role="group" aria-label="Filter by status">
            <span class="hidden md:inline-flex text-[11px] font-bold uppercase tracking-wider text-slate-400 shrink-0 pr-1">Filter</span>
            <button type="button" data-status="" aria-current="true" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold whitespace-nowrap border transition-colors bg-brand-700 border-brand-700 text-white shadow-sm">All</button>
            <button type="button" data-status="submitted" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold whitespace-nowrap border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Submitted</button>
            <button type="button" data-status="under_review" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold whitespace-nowrap border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Under Review</button>
            <button type="button" data-status="assigned" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold whitespace-nowrap border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Assigned</button>
            <button type="button" data-status="in_transit" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold whitespace-nowrap border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">In Transit</button>
            <button type="button" data-status="completed" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold whitespace-nowrap border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Completed</button>
            <button type="button" data-status="cancelled" class="inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold whitespace-nowrap border transition-colors bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700">Cancelled</button>
        </div>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="requests-list-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Order History</p>
                <h2 id="requests-list-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Pickup Orders</h2>
            </div>
            <span id="request-total" class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-700 tabular-nums shrink-0">— total</span>
        </div>
        <div id="request-results"></div>
        <div id="request-pagination"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/customer-requests.js') }}" defer></script>
@endpush
