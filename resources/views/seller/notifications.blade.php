@extends('layouts.seller')

@section('title', 'Partner Notifications — EcoTrace')
@section('page_title', 'Operational Notifications')

@section('content')
<div class="space-y-6" data-page="seller-notifications">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Partner notifications</h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Job offers, status updates, and compliance alerts.</p>
        </div>
        <span id="notification-unread" class="inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200/90 text-xs font-bold text-slate-700 tabular-nums shrink-0 self-start sm:self-center shadow-xs">— unread</span>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="notifications-heading">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100">
            <h2 id="notifications-heading" class="text-base font-bold text-slate-900 tracking-tight">Dispatch Alerts</h2>
        </div>
        <div id="notification-list"></div>
        <div id="notification-pagination"></div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/notifications.js') }}" defer></script>
@endpush
