@extends('layouts.seller')

@section('title', 'Pickup Schedule — EcoTrace')
@section('page_title', 'Route Planning & Pickup Schedule')

@section('content')
<div class="space-y-6" data-page="seller-schedule">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Field pickup schedule</h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Accepted collection orders sorted by preferred appointment date.</p>
        </div>
        <span id="schedule-territory" class="hidden inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200/90 text-xs font-semibold text-slate-700 shrink-0 self-start sm:self-center shadow-xs"></span>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="schedule-heading">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <h2 id="schedule-heading" class="text-base font-bold text-slate-900 tracking-tight">Planned Pickups</h2>
            <span id="schedule-count" class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-bold text-slate-700 tabular-nums shrink-0">— stop(s)</span>
        </div>
        <div id="schedule-results"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-schedule.js') }}" defer></script>
@endpush
