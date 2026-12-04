@extends('layouts.base')

@section('title', 'Create Account — EcoTrace')
@section('meta_description', 'Create your EcoTrace account to schedule certified e-waste pickups or join as an authorized collection partner.')

@section('body')
@php
    $initialRole = old('role', 'customer') === 'seller' ? 'seller' : 'customer';
@endphp

<div class="min-h-[100dvh] lg:h-[100dvh] lg:overflow-hidden flex flex-col lg:flex-row bg-white">

    <!-- =====================================================================
         LEFT PANEL (Desktop PC View: Brand Details, Workflow & Security Info)
         ===================================================================== -->
    <aside class="hidden lg:flex lg:w-[40%] xl:w-[38%] bg-[#06130D] text-white flex-col justify-between p-8 xl:p-12 relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true"
             style="background-image: radial-gradient(circle at 15% 15%, rgba(16, 185, 129, 0.22), transparent 45%), radial-gradient(circle at 85% 85%, rgba(163, 230, 53, 0.12), transparent 45%);"></div>

        <!-- Top: High-Contrast Logo & Back Link -->
        <div class="relative z-10 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center bg-white/95 px-3.5 py-2 rounded-xl shadow-sm focus-visible:outline-emerald-400" aria-label="EcoTrace Home">
                <img src="{{ asset('images/brand/ecotrace-logo.png') }}" alt="EcoTrace" width="150" height="34" class="h-7 w-auto object-contain">
            </a>
            <a href="{{ route('home') }}" class="text-xs font-semibold text-emerald-300 hover:text-white transition inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Back to Home</span>
            </a>
        </div>

        <!-- Middle: Value Proposition & Role Highlights -->
        <div class="relative z-10 space-y-6 my-auto">
            <div class="space-y-2.5">
                <h1 class="text-2xl xl:text-3xl font-extrabold tracking-tight text-white font-heading leading-[1.15]">
                    Join the EcoTrace Network
                </h1>
                <p class="text-xs xl:text-sm text-slate-300 leading-relaxed max-w-md">
                    Create your verified account in under two minutes to schedule doorstep e-waste pickups or manage certified collections.
                </p>
            </div>

            <!-- Dynamic Role Highlights -->
            <div id="role-info-customer" class="{{ $initialRole === 'customer' ? '' : 'hidden' }} space-y-3">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-lime-400">For Households &amp; Enterprises</p>
                <ul class="space-y-3 text-sm text-slate-200">
                    @foreach([
                        ['Free Doorstep Pickup', 'Schedule collection slots for laptops, phones, appliances, and IT fleets.'],
                        ['Live Chain-of-Custody', 'Track every milestone from pickup to certified dismantling in real time.'],
                        ['Official Green Certificate', 'Download serialized recycling & NIST 800-88 data wipe proof.'],
                    ] as [$title, $desc])
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-md bg-emerald-900/90 border border-emerald-700/70 text-lime-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </span>
                            <div>
                                <p class="font-bold text-white text-xs xl:text-sm">{{ $title }}</p>
                                <p class="text-[11px] text-slate-400 leading-snug mt-0.5">{{ $desc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div id="role-info-seller" class="{{ $initialRole === 'seller' ? '' : 'hidden' }} space-y-3">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-lime-400">For Authorized Collection Partners</p>
                <ul class="space-y-3 text-sm text-slate-200">
                    @foreach([
                        ['Verified Dispatch Orders', 'Receive assigned doorstep & corporate pickup requests in your territory.'],
                        ['Digital Weighment & Manifests', 'Log intake weights, photos, and custody handoffs directly from the field.'],
                        ['Statutory Compliance Ready', 'Fast onboarding with CPCB / SPCB authorization verification.'],
                    ] as [$title, $desc])
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-md bg-emerald-900/90 border border-emerald-700/70 text-lime-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </span>
                            <div>
                                <p class="font-bold text-white text-xs xl:text-sm">{{ $title }}</p>
                                <p class="text-[11px] text-slate-400 leading-snug mt-0.5">{{ $desc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Bottom: Security & Compliance Footer -->
        <div class="relative z-10 pt-5 border-t border-emerald-900/70 space-y-2.5">
            <div class="flex flex-wrap gap-2">
                @foreach(['CPCB Authorized', 'ISO 14001', 'NIST SP 800-88'] as $badge)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-950/90 border border-emerald-800/60 text-[10px] font-semibold uppercase tracking-wider text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-lime-400" aria-hidden="true"></span>
                        {{ $badge }}
                    </span>
                @endforeach
            </div>
            <p class="text-[11px] text-slate-400">
                Protected with encrypted sessions, rate-limited authentication, and strict data privacy.
            </p>
        </div>
    </aside>

    <!-- =====================================================================
         RIGHT PANEL (No Outer Card — Clean Grid Form, Zero Page Scroll on PC)
         ===================================================================== -->
    <main id="main-content" class="flex-1 flex flex-col justify-center bg-white py-6 px-5 sm:px-10 lg:px-12 xl:px-16 lg:overflow-y-auto">
        <div class="w-full max-w-2xl mx-auto">

            <!-- Mobile / Tablet Header -->
            <div class="lg:hidden mb-5 flex items-center justify-between gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center rounded-lg" aria-label="EcoTrace Home">
                    <img src="{{ asset('images/brand/ecotrace-logo.png') }}" alt="EcoTrace" width="150" height="36" class="h-8 w-auto object-contain">
                </a>
                <a href="{{ route('login') }}" class="text-xs font-bold text-emerald-700 hover:underline">Sign In &rarr;</a>
            </div>

            <!-- Form Heading -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 font-heading tracking-tight">
                        Create your account
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Fields marked <span class="text-rose-600 font-semibold">*</span> are required.
                    </p>
                </div>
                <p class="hidden lg:block text-xs text-slate-600">
                    Already registered?
                    <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:underline">Sign In &rarr;</a>
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs" role="alert">
                    <p class="font-bold">Please fix the following:</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="register-form" class="space-y-3.5" action="{{ route('register') }}" method="POST" novalidate>
                @csrf

                <!-- Honeypot anti-bot field -->
                <div class="hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                </div>

                <!-- 1. Role Selector (Compact 2-Col Grid) -->
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="customer" id="role-customer" class="peer sr-only" {{ $initialRole === 'customer' ? 'checked' : '' }}>
                        <div class="px-3.5 py-2.5 rounded-xl border-2 border-slate-200 bg-slate-50/50 peer-checked:border-emerald-700 peer-checked:bg-emerald-50/60 transition flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-xs font-bold text-slate-900 truncate">E-Waste Generator</span>
                                <span class="block text-[10px] text-slate-500 truncate">Household &amp; IT</span>
                            </span>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="seller" id="role-seller" class="peer sr-only" {{ $initialRole === 'seller' ? 'checked' : '' }}>
                        <div class="px-3.5 py-2.5 rounded-xl border-2 border-slate-200 bg-slate-50/50 peer-checked:border-emerald-700 peer-checked:bg-emerald-50/60 transition flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-xs font-bold text-slate-900 truncate">Collection Partner</span>
                                <span class="block text-[10px] text-slate-500 truncate">CPCB / SPCB Authorized</span>
                            </span>
                        </div>
                    </label>
                </div>

                <!-- 2. Grid Inputs: Personal & Contact (3-Col on Desktop) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div data-field>
                        <label for="name" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Full Name <span class="text-rose-600">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="120" autocomplete="name" placeholder="Ankit Sharma" class="form-input !py-2 @error('name') border-rose-400 @enderror">
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>
                    <div data-field>
                        <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Email <span class="text-rose-600">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="user@example.com" class="form-input !py-2 @error('email') border-rose-400 @enderror">
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>
                    <div data-field>
                        <label for="phone" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Mobile Phone <span class="text-rose-600">*</span></label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required minlength="10" maxlength="10" pattern="[0-9]{10}" autocomplete="tel" inputmode="numeric" placeholder="9876543210" class="form-input !py-2 @error('phone') border-rose-400 @enderror">
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>
                </div>

                <!-- 3. Partner-Specific Fields (2-Col Grid, Conditional) -->
                <div id="partner-specific-fields" class="{{ $initialRole === 'seller' ? '' : 'hidden' }} grid grid-cols-1 sm:grid-cols-2 gap-3 p-3 rounded-xl bg-emerald-50/70 border border-emerald-200">
                    <div data-field>
                        <label for="company_name" class="block text-[11px] font-bold uppercase tracking-wider text-emerald-900 mb-1">Company Name <span class="text-rose-600">*</span></label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" placeholder="GreenLogix Services Pvt Ltd" class="form-input !py-2 @error('company_name') border-rose-400 @enderror">
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>
                    <div data-field>
                        <label for="registration_number" class="block text-[11px] font-bold uppercase tracking-wider text-emerald-900 mb-1">SPCB / CPCB Reg. No. <span class="text-rose-600">*</span></label>
                        <input type="text" id="registration_number" name="registration_number" value="{{ old('registration_number') }}" placeholder="MPCB/EW/REG/2026/089" class="form-input !py-2 @error('registration_number') border-rose-400 @enderror">
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>
                </div>

                <!-- 4. Grid Inputs: Address (4-Col Grid: City 1, PIN 1, Street 2) -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    <div data-field>
                        <label for="city" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">City <span class="text-rose-600">*</span></label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}" required autocomplete="address-level2" placeholder="Mumbai" class="form-input !py-2 @error('city') border-rose-400 @enderror">
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>
                    <div data-field>
                        <label for="postal_code" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">PIN Code <span class="text-rose-600">*</span></label>
                        <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" required minlength="6" maxlength="6" pattern="[1-9][0-9]{5}" autocomplete="postal-code" inputmode="numeric" placeholder="400001" class="form-input !py-2 @error('postal_code') border-rose-400 @enderror">
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>
                    <div data-field class="sm:col-span-2">
                        <label for="address" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Street / Facility Address <span class="text-rose-600">*</span></label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" required autocomplete="street-address" placeholder="Flat / Plot No., Street, Area" class="form-input !py-2 @error('address') border-rose-400 @enderror">
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>
                </div>

                <!-- 5. Grid Inputs: Passwords (2-Col) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div data-field>
                        <label for="password" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Password <span class="text-rose-600">*</span></label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Min. 8 characters" class="form-input !py-2 pr-10 @error('password') border-rose-400 @enderror">
                            <button type="button" data-toggle-password="password" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700" aria-label="Show password">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>

                    <div data-field>
                        <label for="password_confirmation" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Confirm Password <span class="text-rose-600">*</span></label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter password" class="form-input !py-2 pr-10">
                            <button type="button" data-toggle-password="password_confirmation" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700" aria-label="Show confirm password">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>
                </div>

                <!-- Compact Inline Password Checklist -->
                <div class="px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200/80 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-slate-500">
                        <span id="rule-len" class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span><span>8+ chars</span></span>
                        <span id="rule-case" class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span><span>Upper &amp; lower</span></span>
                        <span id="rule-num" class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span><span>Number</span></span>
                        <span id="rule-sym" class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span><span>Symbol (@#!)</span></span>
                    </div>
                    <span id="pw-strength-label" class="font-semibold text-slate-400">Password strength</span>
                </div>

                <!-- 6. Terms + Submit Row -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                    <div data-field class="flex-1">
                        <label class="flex items-start gap-2 cursor-pointer text-xs text-slate-600">
                            <input type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                            <span>
                                I agree to <a href="{{ route('terms') }}" target="_blank" class="font-semibold text-emerald-700 hover:underline">Terms</a> &amp; <a href="{{ route('privacy') }}" target="_blank" class="font-semibold text-emerald-700 hover:underline">Privacy Policy</a>.
                            </span>
                        </label>
                        <p class="field-error hidden mt-0.5 text-[11px] text-rose-600 font-medium" aria-live="polite"></p>
                    </div>

                    <button type="submit" id="register-submit" class="btn-primary rounded-full px-8 font-bold shadow-md shadow-emerald-900/15 shrink-0">
                        <span>Create Account</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('register-form');
    var roleCustomer = document.getElementById('role-customer');
    var roleSeller = document.getElementById('role-seller');
    var partnerFields = document.getElementById('partner-specific-fields');
    var infoCustomer = document.getElementById('role-info-customer');
    var infoSeller = document.getElementById('role-info-seller');
    var companyInput = document.getElementById('company_name');
    var regInput = document.getElementById('registration_number');
    var pwInput = document.getElementById('password');
    var confirmInput = document.getElementById('password_confirmation');
    var strengthLabel = document.getElementById('pw-strength-label');

    function syncRole() {
        var isSeller = roleSeller && roleSeller.checked;
        if (partnerFields) partnerFields.classList.toggle('hidden', !isSeller);
        if (infoCustomer) infoCustomer.classList.toggle('hidden', isSeller);
        if (infoSeller) infoSeller.classList.toggle('hidden', !isSeller);
        if (companyInput) {
            companyInput.required = isSeller;
            if (!isSeller) setFieldError(companyInput, '');
        }
        if (regInput) {
            regInput.required = isSeller;
            if (!isSeller) setFieldError(regInput, '');
        }
    }

    if (roleCustomer) roleCustomer.addEventListener('change', syncRole);
    if (roleSeller) roleSeller.addEventListener('change', syncRole);
    syncRole();

    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.getElementById(btn.getAttribute('data-toggle-password'));
            if (!target) return;
            var isPassword = target.type === 'password';
            target.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    });

    function setRule(id, ok) {
        var el = document.getElementById(id);
        if (!el) return;
        var dot = el.querySelector('span:first-child');
        el.classList.toggle('text-emerald-700', ok);
        el.classList.toggle('font-semibold', ok);
        el.classList.toggle('text-slate-500', !ok);
        if (dot) {
            dot.classList.toggle('bg-emerald-600', ok);
            dot.classList.toggle('bg-slate-300', !ok);
        }
    }

    function evaluatePassword(val) {
        var len = val.length >= 8;
        var mixed = /[a-z]/.test(val) && /[A-Z]/.test(val);
        var num = /\d/.test(val);
        var sym = /[^A-Za-z0-9]/.test(val);
        setRule('rule-len', len);
        setRule('rule-case', mixed);
        setRule('rule-num', num);
        setRule('rule-sym', sym);
        var score = [len, mixed, num, sym].filter(Boolean).length;
        if (strengthLabel) {
            if (!val) {
                strengthLabel.textContent = 'Password strength';
                strengthLabel.className = 'font-semibold text-slate-400';
            } else if (score <= 2) {
                strengthLabel.textContent = 'Weak';
                strengthLabel.className = 'font-bold text-rose-600';
            } else if (score === 3) {
                strengthLabel.textContent = 'Good';
                strengthLabel.className = 'font-bold text-amber-600';
            } else {
                strengthLabel.textContent = 'Strong';
                strengthLabel.className = 'font-bold text-emerald-700';
            }
        }
        return score === 4;
    }

    if (pwInput) {
        pwInput.addEventListener('input', function () {
            evaluatePassword(pwInput.value);
            if (confirmInput && confirmInput.value) validateField(confirmInput);
        });
    }

    function setFieldError(input, message) {
        var wrap = input.closest('[data-field]');
        if (!wrap) return;
        var err = wrap.querySelector('.field-error');
        if (message) {
            input.classList.add('border-rose-400');
            input.setAttribute('aria-invalid', 'true');
            if (err) {
                err.textContent = message;
                err.classList.remove('hidden');
            }
        } else {
            input.classList.remove('border-rose-400');
            input.removeAttribute('aria-invalid');
            if (err) {
                err.textContent = '';
                err.classList.add('hidden');
            }
        }
    }

    function validateField(input) {
        var name = input.name;
        var val = (input.value || '').trim();

        if (name === 'terms') {
            var ok = input.checked;
            setFieldError(input, ok ? '' : 'Please accept Terms & Privacy Policy.');
            return ok;
        }
        if (input.required && !val) {
            setFieldError(input, 'Required.');
            return false;
        }
        if (name === 'name' && val.length < 2) {
            setFieldError(input, 'Min 2 characters.');
            return false;
        }
        if (name === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
            setFieldError(input, 'Invalid email.');
            return false;
        }
        if (name === 'phone') {
            if (!/^[0-9]{10}$/.test(val)) {
                setFieldError(input, 'Enter a valid 10-digit mobile number.');
                return false;
            }
        }
        if (name === 'postal_code') {
            if (!/^[1-9][0-9]{5}$/.test(val)) {
                setFieldError(input, 'Enter a valid 6-digit PIN code (e.g. 400001).');
                return false;
            }
        }
        if (name === 'company_name' && input.required && val.length < 2) {
            setFieldError(input, 'Min 2 characters.');
            return false;
        }
        if (name === 'registration_number' && input.required && (val.length < 3 || !/^[A-Za-z0-9\/\-\s.]{3,100}$/.test(val))) {
            setFieldError(input, 'Enter a valid registration number (min 3 chars).');
            return false;
        }
        if (name === 'address' && val.length < 5) {
            setFieldError(input, 'Enter full address.');
            return false;
        }
        if (name === 'password' && !evaluatePassword(input.value)) {
            setFieldError(input, 'Meet all 4 password rules.');
            return false;
        }
        if (name === 'password_confirmation' && input.value !== (pwInput ? pwInput.value : '')) {
            setFieldError(input, 'Passwords do not match.');
            return false;
        }

        setFieldError(input, '');
        return true;
    }

    if (form) {
        form.querySelectorAll('input').forEach(function (input) {
            if (input.type === 'hidden' || input.type === 'radio' || input.name === 'website') return;
            input.addEventListener('blur', function () { validateField(input); });
            if (input.type === 'checkbox') {
                input.addEventListener('change', function () { validateField(input); });
            }
        });

        form.addEventListener('submit', function (e) {
            var firstInvalid = null;
            form.querySelectorAll('input').forEach(function (input) {
                if (input.type === 'hidden' || input.type === 'radio' || input.name === 'website') return;
                if (!validateField(input) && !firstInvalid) {
                    firstInvalid = input;
                }
            });
            if (firstInvalid) {
                e.preventDefault();
                firstInvalid.focus();
            }
        });
    }
});
</script>
@endpush
