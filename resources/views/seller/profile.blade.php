@extends('layouts.seller')

@section('title', 'Partner Profile — EcoTrace')
@section('page_title', 'Partner Business Profile & Logistics Settings')

@section('content')
<div class="space-y-5 sm:space-y-6" data-page="seller-profile">
    <div class="min-w-0">
        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Organization</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Partner profile</h1>
        <p class="mt-1 text-sm text-slate-500">Company registration, dispatch contacts and facility details used for pickup routing.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">
        <section class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 space-y-5" aria-labelledby="summary-heading">
            <div class="text-center pb-5 border-b border-slate-100">
                <div id="profile-monogram" class="w-20 h-20 mx-auto rounded-2xl bg-emerald-100 text-brand-700 flex items-center justify-center font-bold text-2xl border-2 border-emerald-200 shadow-sm mb-3" aria-hidden="true">—</div>
                <h2 id="summary-heading" class="text-base font-bold text-slate-900 tracking-tight">Loading…</h2>
                <p id="profile-email" class="text-xs text-slate-500 mt-0.5 break-all">—</p>
                <div id="profile-badge" class="mt-3"></div>
            </div>

            <dl class="space-y-3 text-xs">
                <div>
                    <dt class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Registration number</dt>
                    <dd id="profile-registration" class="font-mono font-semibold text-slate-800 break-all mt-0.5">—</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Service territory</dt>
                    <dd id="profile-areas" class="mt-1 text-slate-500">—</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Member since</dt>
                    <dd id="profile-since" class="text-slate-600 mt-0.5">—</dd>
                </div>
            </dl>

            <div class="pt-2 border-t border-slate-100">
                <a href="{{ route('seller.documents') }}" class="btn-outline w-full justify-center text-xs">Manage compliance documents</a>
            </div>
        </section>

        <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-8 space-y-6" aria-labelledby="settings-heading">
            <div class="border-b border-slate-100 pb-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Settings</p>
                <h2 id="settings-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Organization &amp; dispatch credentials</h2>
                <p class="mt-1 text-xs text-slate-500">Keep contact and facility information current so central dispatch can route pickups correctly.</p>
            </div>

            <form id="seller-profile-form" class="space-y-5" novalidate>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div data-field>
                        <label for="company_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Company / enterprise legal name</label>
                        <input id="company_name" name="company_name" required class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm">
                    </div>
                    <div data-field>
                        <label for="registration_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Pollution Control Board reg. no.</label>
                        <input id="registration_number" name="registration_number" placeholder="e.g. MPCB/EW/2026/089" class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div data-field>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Authorized contact person</label>
                        <input id="name" name="name" required class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm">
                    </div>
                    <div data-field>
                        <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Dispatch helpline phone</label>
                        <input id="phone" name="phone" required placeholder="+91 98765 43210" class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div data-field>
                        <label for="city" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Primary operating city</label>
                        <input id="city" name="city" placeholder="e.g. Mumbai" class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm">
                    </div>
                    <div data-field>
                        <label for="address" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Facility / depot address</label>
                        <textarea id="address" name="address" rows="3" placeholder="Physical recycling depot or aggregation warehouse address" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center sm:justify-end gap-2.5">
                    <a href="{{ route('seller.dashboard') }}" class="btn-outline justify-center">Cancel</a>
                    <button type="submit" class="btn-primary justify-center">Save profile updates</button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-profile.js') }}" defer></script>
@endpush
