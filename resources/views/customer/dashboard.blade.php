@extends('layouts.customer')

@section('title', 'My Account — EcoTrace')
@section('account-section', 'Overview')

@section('content')
<div class="space-y-5 sm:space-y-6" data-page="customer-dashboard">
    <section class="relative overflow-hidden rounded-2xl bg-brand-950 text-white shadow-sm" aria-labelledby="welcome-heading">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true"
             style="background-image: linear-gradient(to right, rgb(163 230 53 / 0.06) 1px, transparent 1px), linear-gradient(to bottom, rgb(163 230 53 / 0.06) 1px, transparent 1px); background-size: 40px 40px;"></div>
        <div class="relative px-6 py-7 sm:px-8 sm:py-9 grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
            <div class="md:col-span-7 space-y-3.5">
                <p class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-lime-300">
                    <span class="inline-flex w-2 h-2 rounded-full bg-lime-400" aria-hidden="true"></span>
                    Generator Dashboard
                </p>
                <h1 id="welcome-heading" class="text-2xl sm:text-4xl font-extrabold tracking-tight font-heading text-white text-balance leading-[1.15]">
                    Welcome back, <span data-bind="customer-name">…</span>
                </h1>
                <p class="text-sm sm:text-base text-emerald-100/80 leading-relaxed max-w-md">
                    Track your pickups, download recycling certificates, and manage everything from one place.
                </p>
                <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                    <a href="{{ route('customer.requests.create') }}" class="btn-accent justify-center">Request Collection</a>
                    <a href="{{ route('customer.history') }}" class="inline-flex items-center justify-center gap-2 px-4 min-h-[44px] rounded-lg text-sm font-semibold text-emerald-100 border border-emerald-800 hover:bg-emerald-900 hover:text-white transition-colors">History &amp; Certificates</a>
                </div>
            </div>
            <div class="md:col-span-5">
                <div class="rounded-xl bg-white/[0.06] border border-white/10 backdrop-blur-sm p-5 sm:p-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-400">Account Snapshot</p>
                    <dl class="mt-4 grid grid-cols-3 gap-3 divide-x divide-white/10">
                        <div class="pr-3">
                            <dt class="text-[10px] sm:text-[11px] font-semibold text-emerald-200/70 leading-tight">Total<br>Requests</dt>
                            <dd class="mt-1.5 text-2xl sm:text-3xl font-extrabold font-heading tabular-nums text-white" data-bind="total-requests">0</dd>
                        </div>
                        <div class="px-3">
                            <dt class="text-[10px] sm:text-[11px] font-semibold text-emerald-200/70 leading-tight">In<br>Progress</dt>
                            <dd class="mt-1.5 text-2xl sm:text-3xl font-extrabold font-heading tabular-nums text-lime-300" data-bind="active-requests">0</dd>
                        </div>
                        <div class="pl-3">
                            <dt class="text-[10px] sm:text-[11px] font-semibold text-emerald-200/70 leading-tight">Completed</dt>
                            <dd class="mt-1.5 text-2xl sm:text-3xl font-extrabold font-heading tabular-nums text-emerald-300" data-bind="completed-requests">0</dd>
                        </div>
                    </dl>
                    <a href="{{ route('customer.requests.index') }}" class="mt-4 pt-4 border-t border-white/10 flex items-center justify-between gap-2 text-xs font-semibold text-emerald-200 hover:text-white transition-colors">
                        View all my requests
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div id="customer-stats" class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4"></div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5 sm:gap-6 items-start">
        <section class="xl:col-span-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="recent-requests-heading">
            <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Recent Orders</p>
                    <h2 id="recent-requests-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Your Latest Pickups</h2>
                </div>
                <a href="{{ route('customer.requests.index') }}" class="shrink-0 inline-flex items-center gap-1 text-xs font-bold text-brand-700 hover:text-brand-800 min-h-[44px] px-2">View All</a>
            </div>
            <div id="recent-requests"></div>
        </section>

        <div class="space-y-5">
            <section id="certificates-banner" class="hidden rounded-2xl border border-lime-300 bg-lime-50 p-5" aria-labelledby="certificates-heading">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 shrink-0 rounded-xl bg-lime-200 text-lime-900 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </span>
                    <div class="min-w-0">
                        <h2 id="certificates-heading" class="text-sm font-bold text-lime-950 tracking-tight">Certificates Available</h2>
                        <p class="mt-1 text-xs text-lime-900/90 leading-relaxed"><span data-bind="completed-requests">0</span> completed collection(s) — your recycling certificate is ready to view and print.</p>
                        <a href="{{ route('customer.history') }}" class="mt-2.5 inline-flex items-center gap-1 text-xs font-bold text-lime-900 hover:text-lime-950 underline underline-offset-2">Open Collection History</a>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5" aria-labelledby="quick-actions-heading">
                <h2 id="quick-actions-heading" class="text-sm font-bold text-slate-900 tracking-tight">Quick Actions</h2>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('customer.requests.create') }}" class="group flex flex-col items-start gap-2 p-3 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/50 transition-colors">
                        <span class="w-9 h-9 rounded-lg bg-emerald-100 text-brand-700 flex items-center justify-center">+</span>
                        <span class="text-xs font-bold text-slate-800 leading-snug">New Pickup</span>
                    </a>
                    <a href="{{ route('customer.requests.index') }}" class="group flex flex-col items-start gap-2 p-3 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/50 transition-colors">
                        <span class="w-9 h-9 rounded-lg bg-emerald-100 text-brand-700 flex items-center justify-center">≡</span>
                        <span class="text-xs font-bold text-slate-800 leading-snug">My Requests</span>
                    </a>
                    <a href="{{ route('customer.history') }}" class="group flex flex-col items-start gap-2 p-3 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/50 transition-colors">
                        <span class="w-9 h-9 rounded-lg bg-emerald-100 text-brand-700 flex items-center justify-center">✓</span>
                        <span class="text-xs font-bold text-slate-800 leading-snug">History</span>
                    </a>
                    <a href="{{ route('customer.notifications') }}" class="group flex flex-col items-start gap-2 p-3 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/50 transition-colors">
                        <span class="w-9 h-9 rounded-lg bg-emerald-100 text-brand-700 flex items-center justify-center">!</span>
                        <span class="text-xs font-bold text-slate-800 leading-snug">Notifications</span>
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/customer-dashboard.js') }}" defer></script>
@endpush
