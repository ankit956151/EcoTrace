@extends('layouts.seller')

@section('title', 'Pickup Schedule — EcoTrace')
@section('page_title', 'Route Planning & Pickup Schedule')

@section('content')
<div class="space-y-5 sm:space-y-6" data-page="seller-schedule">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Route planner</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Field pickup schedule</h1>
            <p class="mt-1 text-sm text-slate-500">Accepted collection orders sorted by the customer's preferred appointment date.</p>
        </div>
        <span id="schedule-territory" class="hidden inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 shrink-0 self-start sm:self-auto"></span>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="schedule-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Upcoming stops</p>
                <h2 id="schedule-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Planned pickups</h2>
            </div>
            <span id="schedule-count" class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-700 tabular-nums shrink-0">— stop(s)</span>
        </div>
        <div id="schedule-results"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-schedule.js') }}" defer></script>
@endpush
