@extends('layouts.customer')

@section('title', 'Notifications — EcoTrace')
@section('account-section', 'Notifications')

@section('content')
<div class="space-y-5" data-page="customer-notifications">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Activity</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Notifications Center</h1>
            <p class="mt-1 text-sm text-slate-500">Status alerts for your pickups and certificates. Only real events.</p>
        </div>
        <span id="notification-unread" class="inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 tabular-nums shrink-0 self-start sm:self-auto">— unread</span>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="notifications-heading">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Activity Feed</p>
            <h2 id="notifications-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Service Alerts</h2>
        </div>
        <div id="notification-list"></div>
        <div id="notification-pagination"></div>
    </section>

    <p class="text-[11px] text-slate-400 text-center">Alerts are delivered to your account email address when pickup statuses change.</p>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/notifications.js') }}" defer></script>
@endpush
