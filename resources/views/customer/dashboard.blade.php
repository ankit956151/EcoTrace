@extends('layouts.customer')

@section('title', 'My Account — EcoTrace')
@section('account-section', 'Overview')

@section('content')
<div class="space-y-6" data-page="customer-dashboard">
    {{-- 1. Minimal Welcome & Quick-Action Bar --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4" aria-labelledby="welcome-heading">
        <div class="min-w-0">
            <h1 id="welcome-heading" class="text-2xl sm:text-3xl font-extrabold font-heading tracking-tight text-slate-900 truncate">
                Welcome back, <span data-bind="customer-name">{{ auth()->user()->name }}</span>
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 flex flex-wrap items-center gap-x-2 gap-y-1">
                <span class="sr-only">Generator Dashboard ·</span>
                <span>{{ auth()->user()->city ? auth()->user()->city . ' · ' : '' }}Member since {{ auth()->user()->created_at->format('M Y') }}</span>
                <span class="text-slate-300" aria-hidden="true">·</span>
                <span class="font-semibold text-brand-700 tabular-nums"><span data-bind="total-weight">0 kg</span> recycled</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('customer.requests.create') }}" class="btn-primary rounded-full px-5 flex-1 sm:flex-none justify-center">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>New Pickup</span>
            </a>

            <a href="{{ route('customer.requests.index') }}"
               title="All orders"
               aria-label="All orders"
               class="w-11 h-11 rounded-full bg-white border border-slate-200/90 text-slate-600 hover:border-brand-600 hover:text-brand-700 flex items-center justify-center shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </a>

            <a href="{{ route('customer.history') }}"
               title="Certificates & history"
               aria-label="Certificates and history"
               class="w-11 h-11 rounded-full bg-white border border-slate-200/90 text-slate-600 hover:border-brand-600 hover:text-brand-700 flex items-center justify-center shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </a>

            <a href="{{ route('customer.profile') }}"
               title="Profile & address"
               aria-label="Profile and address"
               class="w-11 h-11 rounded-full bg-white border border-slate-200/90 text-slate-600 hover:border-brand-600 hover:text-brand-700 flex items-center justify-center shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </a>
        </div>
    </section>

    {{-- 2. Responsive 12-Column Enterprise Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Summary Strip: Full width on mobile/tablet, right column top on desktop? Better: Top summary strip across 12 cols on mobile/tablet OR 4-col right rail on desktop --}}
        <div class="lg:col-span-8 space-y-6 min-w-0">
            {{-- Live Order Tracker (Shown when an order is in progress) --}}
            <section id="active-order-spotlight" class="hidden" aria-label="Active order progress"></section>

            {{-- Recent Orders --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="recent-requests-heading">
                <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <h2 id="recent-requests-heading" class="text-base font-bold text-slate-900 tracking-tight">Recent Orders</h2>

                    <div class="flex items-center gap-2">
                        <div class="inline-flex items-center p-1 rounded-full bg-slate-100" role="group" aria-label="Filter recent orders">
                            <button type="button" data-order-filter="all" aria-pressed="true" class="order-filter-btn px-3 min-h-[34px] rounded-full text-xs font-semibold transition-colors bg-white text-slate-900 shadow-xs cursor-pointer">
                                All
                            </button>
                            <button type="button" data-order-filter="active" aria-pressed="false" class="order-filter-btn px-3 min-h-[34px] rounded-full text-xs font-semibold transition-colors text-slate-600 hover:text-slate-900 cursor-pointer">
                                Active
                            </button>
                            <button type="button" data-order-filter="completed" aria-pressed="false" class="order-filter-btn px-3 min-h-[34px] rounded-full text-xs font-semibold transition-colors text-slate-600 hover:text-slate-900 cursor-pointer">
                                Done
                            </button>
                        </div>

                        <a href="{{ route('customer.requests.index') }}"
                           title="View all orders"
                           aria-label="View all orders"
                           class="w-9 h-9 rounded-full text-slate-500 hover:bg-slate-100 hover:text-brand-700 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <div id="recent-requests"></div>
            </section>
        </div>

        {{-- Right 4-Col Rail on Desktop (1024px–1920px), Clean Top/Bottom Grid on Tablet & Mobile --}}
        <aside class="lg:col-span-4 space-y-6 min-w-0 order-first lg:order-last" aria-label="Account summary">
            <section aria-label="Order summary">
                <div id="customer-stats" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-1 gap-3 sm:gap-4"></div>
            </section>

            {{-- Compact Account Info Card (Desktop/Tablet) --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 space-y-4" aria-labelledby="account-card-heading">
                <div class="flex items-center justify-between gap-2">
                    <h2 id="account-card-heading" class="text-sm font-bold text-slate-900">Account</h2>
                    <a href="{{ route('customer.profile') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800 hover:underline">Manage</a>
                </div>
                <dl class="space-y-2.5 text-xs">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Email</dt>
                        <dd class="font-medium text-slate-800 truncate">{{ auth()->user()->email }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Pickup City</dt>
                        <dd class="font-medium text-slate-800 truncate">{{ auth()->user()->city ?? 'Not set' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Items Recycled</dt>
                        <dd class="font-semibold text-brand-700 tabular-nums" data-bind="total-items">0</dd>
                    </div>
                </dl>
            </section>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/customer-dashboard.js') }}" defer></script>
@endpush
