@extends('layouts.seller')

@section('title', 'Partner Profile — EcoTrace')
@section('page_title', 'Partner Business Profile & Logistics Settings')

@section('content')
<div class="space-y-6" data-page="seller-profile">
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Partner profile</h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Company registration, dispatch contacts, and facility details.</p>
        </div>

        <a href="{{ route('seller.dashboard') }}"
           class="inline-flex items-center justify-center gap-2 px-4 min-h-[44px] sm:min-h-[40px] rounded-full bg-white border border-slate-200/90 text-xs sm:text-sm font-semibold text-slate-700 hover:border-brand-600 hover:text-brand-700 shadow-xs transition-colors self-start sm:self-center shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span>Dashboard</span>
        </a>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6 space-y-5" aria-labelledby="summary-heading">
            <div class="text-center pb-5 border-b border-slate-100">
                <div id="profile-monogram" class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 text-brand-700 flex items-center justify-center font-bold text-xl border border-emerald-200 mb-3" aria-hidden="true">—</div>
                <h2 id="summary-heading" class="text-base font-bold text-slate-900 tracking-tight">Loading…</h2>
                <p id="profile-email" class="text-xs text-slate-500 mt-0.5 break-all">—</p>
                <div id="profile-badge" class="mt-3"></div>
            </div>

            <dl class="space-y-3 text-xs">
                <div>
                    <dt class="text-[11px] uppercase font-bold text-slate-500 tracking-wider">Registration number</dt>
                    <dd id="profile-registration" class="font-mono font-semibold text-slate-800 break-all mt-0.5">—</dd>
                </div>
                <div>
                    <dt class="text-[11px] uppercase font-bold text-slate-500 tracking-wider">Service territory</dt>
                    <dd id="profile-areas" class="mt-1 text-slate-600">—</dd>
                </div>
                <div>
                    <dt class="text-[11px] uppercase font-bold text-slate-500 tracking-wider">Member since</dt>
                    <dd id="profile-since" class="text-slate-700 font-medium mt-0.5">—</dd>
                </div>
            </dl>

            <div class="pt-3 border-t border-slate-100">
                <a href="{{ route('seller.documents') }}" class="btn-outline rounded-full w-full justify-center text-xs">Manage Compliance Documents</a>
            </div>
        </section>

        <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="settings-heading">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100">
                <h2 id="settings-heading" class="text-base font-bold text-slate-900 tracking-tight">Organization &amp; Dispatch Details</h2>
                <p class="mt-0.5 text-xs text-slate-500">Keep contact and facility details current for accurate pickup routing.</p>
            </div>

            <form id="seller-profile-form" class="p-4 sm:p-6 space-y-4" novalidate>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div data-field>
                        <label for="company_name" class="form-label">Company / enterprise legal name</label>
                        <input id="company_name" name="company_name" required class="form-input">
                    </div>
                    <div data-field>
                        <label for="registration_number" class="form-label">Pollution Control Board reg. no.</label>
                        <input id="registration_number" name="registration_number" placeholder="e.g. MPCB/EW/2026/089" class="form-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div data-field>
                        <label for="name" class="form-label">Authorized contact person</label>
                        <input id="name" name="name" required class="form-input">
                    </div>
                    <div data-field>
                        <label for="phone" class="form-label">Dispatch helpline phone</label>
                        <input id="phone" name="phone" type="tel" required minlength="10" maxlength="10" pattern="[0-9]{10}" inputmode="numeric" placeholder="9876543210" class="form-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div data-field>
                        <label for="city" class="form-label">Primary operating city</label>
                        <input id="city" name="city" placeholder="e.g. Mumbai" class="form-input">
                    </div>
                    <div data-field>
                        <label for="address" class="form-label">Facility / depot address</label>
                        <textarea id="address" name="address" rows="3" placeholder="Physical recycling depot or aggregation warehouse address" class="form-input"></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-3">
                    <a href="{{ route('seller.dashboard') }}" class="btn-outline rounded-full px-5 justify-center">Cancel</a>
                    <button type="submit" class="btn-primary rounded-full px-6 justify-center">Save Changes</button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-profile.js') }}" defer></script>
@endpush
