@extends('layouts.customer')

@section('title', 'Profile & Settings — EcoTrace')
@section('account-section', 'Profile & Address')

@section('content')
<div class="space-y-5" data-page="customer-profile">
    <div class="min-w-0">
        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">Account</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Account Profile &amp; Settings</h1>
        <p class="mt-1 text-sm text-slate-500">Manage your contact information, default collection address, and account security.</p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5 items-start">
        <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5" aria-labelledby="personal-info-heading">
            <div class="border-b border-slate-100 pb-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Contact Details</p>
                <h2 id="personal-info-heading" class="mt-1 text-base font-bold text-slate-900 tracking-tight">Personal &amp; Pickup Information</h2>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Keep your default address and phone current so dispatch can reach you on pickup day.</p>
            </div>

            <form id="customer-profile-form" novalidate class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input label="Full Name" name="name" required />
                    <x-input label="Email Address" name="email" type="email" required />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input label="Phone Number" name="phone" placeholder="+91 98765 43210" />
                    <x-input label="Default City" name="city" placeholder="e.g. Mumbai" />
                </div>
                <x-textarea label="Default Doorstep Pickup Address" name="address" rows="3" placeholder="Apartment, building, street, area..."></x-textarea>
                <div class="pt-1 flex justify-end">
                    <button type="submit" class="btn-primary">Update Profile Details</button>
                </div>
            </form>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5" aria-labelledby="security-heading">
            <div class="border-b border-slate-100 pb-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Security</p>
                <h2 id="security-heading" class="mt-1 text-base font-bold text-slate-900 tracking-tight">Password &amp; Sign-In</h2>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Rotate your password to keep your account and recycling records protected.</p>
            </div>

            <form id="customer-password-form" novalidate class="space-y-4">
                <x-input label="Current Password" name="current_password" type="password" autocomplete="current-password" required />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input label="New Password" name="password" type="password" autocomplete="new-password" required />
                    <x-input label="Confirm New Password" name="password_confirmation" type="password" autocomplete="new-password" required />
                </div>
                <div class="pt-1 flex justify-end">
                    <button type="submit" class="btn-outline">Change Password</button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/customer-profile.js') }}" defer></script>
@endpush
