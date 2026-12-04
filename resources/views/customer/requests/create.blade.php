@extends('layouts.customer')

@section('title', 'Schedule E-Waste Pickup — EcoTrace')
@section('account-section', 'New Request')

@section('content')
<div class="space-y-5" data-page="customer-request-create">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-brand-700">New pickup</p>
            <h1 class="mt-1 text-xl sm:text-2xl font-semibold tracking-tight font-heading text-slate-900">New E-Waste Collection Request</h1>
            <p class="mt-1 text-sm text-slate-500">Complete the 4-step wizard to arrange doorstep pickup and certified recycling.</p>
        </div>
        <a href="{{ route('customer.requests.index') }}" class="btn-outline text-xs shrink-0 self-start sm:self-auto">My requests</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm">
        <div class="grid grid-cols-4 gap-2 text-center text-xs font-bold">
            <div id="step-tab-1" class="py-2.5 px-2 rounded-xl bg-brand-50 border border-brand-200 text-brand-900 flex items-center justify-center gap-1.5">
                <span data-step-badge class="w-5 h-5 rounded-full bg-brand-700 text-white flex items-center justify-center text-[10px] shrink-0">1</span>
                <svg class="hidden sm:block w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span class="hidden sm:inline">Items</span>
            </div>
            <div id="step-tab-2" class="py-2.5 px-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 flex items-center justify-center gap-1.5">
                <span data-step-badge class="w-5 h-5 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center text-[10px] shrink-0">2</span>
                <svg class="hidden sm:block w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="hidden sm:inline">Location</span>
            </div>
            <div id="step-tab-3" class="py-2.5 px-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 flex items-center justify-center gap-1.5">
                <span data-step-badge class="w-5 h-5 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center text-[10px] shrink-0">3</span>
                <svg class="hidden sm:block w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span class="hidden sm:inline">Schedule</span>
            </div>
            <div id="step-tab-4" class="py-2.5 px-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 flex items-center justify-center gap-1.5">
                <span data-step-badge class="w-5 h-5 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center text-[10px] shrink-0">4</span>
                <svg class="hidden sm:block w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                <span class="hidden sm:inline">Review</span>
            </div>
        </div>
    </div>

    <form id="pickup-form" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6" novalidate>
        <div id="step-1" class="space-y-6">
            <div class="border-b border-slate-100 pb-4 flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="text-base font-bold text-slate-900 tracking-tight">Step 1: What are you recycling?</h2>
                    <p class="mt-1 text-xs text-slate-500">Pick a category using the icons below, then set the item name, quantity and condition. Add as many items as you need.</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span id="items-summary" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-[11px] font-bold uppercase tracking-wider text-brand-800">0 items</span>
                    <button type="button" id="add-item" class="btn-outline-brand btn-sm">+ Add item</button>
                </div>
            </div>

            <section aria-labelledby="category-picker-heading" class="space-y-3">
                <div class="flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <h3 id="category-picker-heading" class="text-sm font-bold text-slate-900">1. Choose a category</h3>
                        <p class="text-xs text-slate-500">Tap a category to add it to your pickup.</p>
                    </div>
                    <div class="relative w-full sm:w-64">
                        <span class="absolute inset-y-0 left-3 flex items-center text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                        </span>
                        <input id="category-search" type="search" placeholder="Search categories" aria-label="Search categories" class="form-input pl-9 min-h-[40px] text-sm">
                    </div>
                </div>
                <div id="category-picker" class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-2.5" aria-busy="true">
                    <p class="col-span-full text-xs text-slate-400 py-3">Loading categories…</p>
                </div>
            </section>

            <section aria-labelledby="items-heading" class="space-y-3">
                <div>
                    <h3 id="items-heading" class="text-sm font-bold text-slate-900">2. Item details</h3>
                    <p class="text-xs text-slate-500">Edit quantity and working condition for each item. Remove anything you added by mistake.</p>
                </div>
                <div id="items-container" class="space-y-3"></div>
                <div id="items-empty" class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 px-4 py-10 text-center">
                    <span class="mx-auto w-12 h-12 rounded-2xl bg-white border border-slate-200 text-slate-400 flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m7.5 4.27 9 5.15M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16ZM3.3 7l8.7 5 8.7-5M12 22V12"/></svg>
                    </span>
                    <p class="mt-2 text-sm font-semibold text-slate-700">No items added yet</p>
                    <p class="text-xs text-slate-500">Pick a category above to start your request.</p>
                </div>
            </section>

            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <p class="text-xs text-slate-500">All fields marked * are required.</p>
                <button type="button" data-next="2" class="btn-primary btn-md w-full sm:w-auto">Continue to Location &rarr;</button>
            </div>
        </div>

        <div id="step-2" class="hidden space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900 tracking-tight">Step 2: Pickup Location & Contact</h2>
                <p class="text-xs text-slate-500">Provide the precise address where our logistics partner will collect the items.</p>
            </div>
            <div class="space-y-4">
                <div data-field>
                    <label for="pickup_address" class="form-label">Complete street address <span class="text-rose-600">*</span></label>
                    <input id="pickup_address" name="pickup_address" required minlength="5" placeholder="Apartment/Office number, building name, street" class="form-input">
                    <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div data-field>
                        <label for="pickup_city" class="form-label">City <span class="text-rose-600">*</span></label>
                        <input id="pickup_city" name="pickup_city" required minlength="2" placeholder="e.g. Mumbai" class="form-input">
                        <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                    </div>
                    <div data-field>
                        <label for="pickup_postal_code" class="form-label">Postal / PIN code <span class="text-rose-600">*</span></label>
                        <input id="pickup_postal_code" name="pickup_postal_code" required minlength="6" maxlength="6" pattern="[1-9][0-9]{5}" inputmode="numeric" placeholder="e.g. 400001" class="form-input">
                        <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                    </div>
                </div>
                <div data-field>
                    <label for="special_instructions" class="form-label">Special instructions / gate security code (optional)</label>
                    <textarea id="special_instructions" name="special_instructions" rows="2" placeholder="e.g. Bring a hand-cart; call upon reaching gate 2." class="form-input"></textarea>
                    <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                </div>
            </div>
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <button type="button" data-back="1" class="btn-outline btn-md w-full sm:w-auto">&larr; Back to Items</button>
                <button type="button" data-next="3" class="btn-primary btn-md w-full sm:w-auto">Continue to Schedule &rarr;</button>
            </div>
        </div>

        <div id="step-3" class="hidden space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900 tracking-tight">Step 3: Preferred Collection Schedule</h2>
                <p class="text-xs text-slate-500">Choose a convenient date and arrival time window for doorstep collection.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div data-field>
                    <label for="preferred_date" class="form-label">Preferred pickup date <span class="text-rose-600">*</span></label>
                    <input id="preferred_date" name="preferred_date" type="date" required class="form-input">
                    <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                </div>
                <div data-field>
                    <label for="preferred_time_slot" class="form-label">Preferred time slot <span class="text-rose-600">*</span></label>
                    <select id="preferred_time_slot" name="preferred_time_slot" required class="form-select">
                        <option value="09:00 - 12:00">Morning (09:00 AM - 12:00 PM)</option>
                        <option value="12:00 - 15:00">Afternoon (12:00 PM - 03:00 PM)</option>
                        <option value="15:00 - 18:00">Evening (03:00 PM - 06:00 PM)</option>
                    </select>
                    <p class="field-error hidden text-[11px] text-rose-600 mt-1" role="alert"></p>
                </div>
            </div>
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-brand-900">
                <strong>Schedule guarantee:</strong> Our assigned certified partner will contact you 30 minutes before arrival to confirm driver dispatch.
            </div>
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <button type="button" data-back="2" class="btn-outline btn-md w-full sm:w-auto">&larr; Back to Location</button>
                <button type="button" data-next="4" class="btn-primary btn-md w-full sm:w-auto">Review &amp; Confirm &rarr;</button>
            </div>
        </div>

        <div id="step-4" class="hidden space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900 tracking-tight">Step 4: Review Your Collection Request</h2>
                <p class="text-xs text-slate-500">Please verify all request information before submitting into the allocation system.</p>
            </div>
            <div class="space-y-4 text-xs">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <span class="font-bold text-slate-700 block uppercase tracking-wider text-[11px]">Selected pickup address:</span>
                    <p id="review-address" class="text-slate-800 font-semibold"></p>
                    <p id="review-city-pin" class="text-slate-500"></p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <span class="font-bold text-slate-700 block uppercase tracking-wider text-[11px]">Selected schedule window:</span>
                    <p id="review-schedule" class="text-slate-800 font-semibold"></p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <span class="font-bold text-slate-700 block uppercase tracking-wider text-[11px]">E-waste items configured:</span>
                    <div id="review-items" class="space-y-2"></div>
                </div>
            </div>
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <button type="button" data-back="3" class="btn-outline btn-md w-full sm:w-auto">&larr; Back to Schedule</button>
                <button type="submit" class="btn-primary btn-lg font-bold shadow-lg shadow-brand-700/25 w-full sm:w-auto">Confirm &amp; Submit Request</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/customer-request-create.js') }}" defer></script>
@endpush
