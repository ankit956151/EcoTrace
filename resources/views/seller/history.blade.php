@extends('layouts.seller')

@section('title', 'Collection History — EcoTrace')
@section('page_title', 'Completed Collection Archive')

@section('content')
<div class="space-y-6" data-page="seller-history">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Collection history</h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Completed orders archived with their full chain-of-custody handover record.</p>
        </div>
        <span id="history-total" class="inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200/90 text-xs font-bold text-slate-700 tabular-nums shrink-0 self-start sm:self-center shadow-xs">— completed</span>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="history-heading">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100">
            <h2 id="history-heading" class="text-base font-bold text-slate-900 tracking-tight">Completed Orders</h2>
        </div>
        <div id="history-results"></div>
        <div id="history-pagination"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-history.js') }}" defer></script>
@endpush
