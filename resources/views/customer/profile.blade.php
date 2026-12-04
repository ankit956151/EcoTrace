@extends('layouts.customer')

@section('title', 'Profile & Settings — EcoTrace')
@section('account-section', 'Profile & Address')

@section('content')
@php
    $user = auth()->user();
    $initials = strtoupper(substr($user->name, 0, 2));
@endphp

<div class="space-y-6" data-page="customer-profile">
    {{-- Page Header (matches Dashboard structure) --}}
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4" aria-labelledby="profile-heading">
        <div class="min-w-0">
            <h1 id="profile-heading" class="text-2xl sm:text-3xl font-extrabold font-heading tracking-tight text-slate-900">
                Account Profile &amp; Settings
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                Manage your contact details, default pickup address, and account security.
            </p>
        </div>

        <a href="{{ route('customer.dashboard') }}"
           class="inline-flex items-center justify-center gap-2 px-4 min-h-[44px] rounded-full bg-white border border-slate-200/90 text-xs sm:text-sm font-semibold text-slate-700 hover:border-brand-600 hover:text-brand-700 shadow-xs transition-colors self-start sm:self-center shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span>Overview</span>
        </a>
    </section>

    {{-- 12-Column Responsive Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left 7 Cols: Personal & Pickup Information --}}
        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="personal-info-heading">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-emerald-50 text-brand-700 flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h2 id="personal-info-heading" class="text-base font-bold text-slate-900 tracking-tight">Personal &amp; Pickup Address</h2>
                    <p class="text-xs text-slate-500">Used by collection partners on pickup day.</p>
                </div>
            </div>

            <form id="customer-profile-form" novalidate class="p-4 sm:p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input label="Full Name" name="name" required />
                    <x-input label="Email Address" name="email" type="email" required />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input label="Phone Number" name="phone" type="tel" minlength="10" maxlength="10" pattern="[0-9]{10}" inputmode="numeric" placeholder="9876543210" />
                    <x-input label="Default City" name="city" placeholder="e.g. Mumbai" />
                </div>

                <x-textarea label="Default Doorstep Pickup Address" name="address" rows="3" placeholder="Apartment, building, street, area..."></x-textarea>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="btn-primary rounded-full px-6 w-full sm:w-auto">Save Changes</button>
                </div>
            </form>
        </section>

        {{-- Right 5 Cols: Account Summary + Security --}}
        <div class="lg:col-span-5 space-y-6 min-w-0">
            {{-- Account Identity Card --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-6" aria-label="Account summary">
                <div class="flex items-center gap-4">
                    <span class="w-12 h-12 rounded-full bg-brand-700 text-white font-bold text-base flex items-center justify-center shrink-0" data-bind="profile-initials" aria-hidden="true">
                        {{ $initials }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-900 truncate" data-bind="profile-name">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500 truncate" data-bind="profile-email">{{ $user->email }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-[11px]">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                Generator
                            </span>
                            <span class="text-slate-500">Member since {{ $user->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Password & Sign-In Card --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="security-heading">
                <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h2 id="security-heading" class="text-base font-bold text-slate-900 tracking-tight">Password &amp; Security</h2>
                        <p class="text-xs text-slate-500">Update your sign-in password.</p>
                    </div>
                </div>

                <form id="customer-password-form" novalidate class="p-4 sm:p-6 space-y-4">
                    <x-input label="Current Password" name="current_password" type="password" autocomplete="current-password" required />
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-4">
                        <x-input label="New Password" name="password" type="password" autocomplete="new-password" required />
                        <x-input label="Confirm Password" name="password_confirmation" type="password" autocomplete="new-password" required />
                    </div>
                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="btn-outline rounded-full px-6 w-full sm:w-auto">Update Password</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/customer-profile.js') }}" defer></script>
@endpush
