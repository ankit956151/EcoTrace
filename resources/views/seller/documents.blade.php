@extends('layouts.seller')

@section('title', 'Documents & Compliance — EcoTrace')
@section('page_title', 'Partner Compliance & License Verification')

@section('content')
<div class="space-y-5 sm:space-y-6" data-page="seller-documents">
    <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="verification-heading">
        <div class="px-5 sm:px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5 min-w-0">
                <span class="w-11 h-11 rounded-xl bg-emerald-50 text-brand-700 border border-emerald-100 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Accreditation</p>
                    <h1 id="verification-heading" class="mt-0.5 text-base sm:text-lg font-extrabold tracking-tight text-slate-900">Compliance &amp; license documentation</h1>
                    <p class="mt-1 text-xs text-slate-500">Statutory permits required for authorized e-waste transport and aggregation.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <span id="org-status"></span>
                <span id="document-total" class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-700 tabular-nums">— on file</span>
            </div>
        </div>
        <div class="px-5 sm:px-6 pb-5 grid grid-cols-1 sm:grid-cols-3 gap-3" role="list" aria-label="Document review counts">
            <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 px-4 py-3" role="listitem">
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Approved</p>
                <p id="count-approved" class="mt-0.5 text-xl font-extrabold font-heading text-emerald-900 tabular-nums">0</p>
            </div>
            <div class="rounded-xl border border-amber-100 bg-amber-50/60 px-4 py-3" role="listitem">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Pending review</p>
                <p id="count-pending" class="mt-0.5 text-xl font-extrabold font-heading text-amber-900 tabular-nums">0</p>
            </div>
            <div class="rounded-xl border border-rose-100 bg-rose-50/60 px-4 py-3" role="listitem">
                <p class="text-[10px] font-bold uppercase tracking-wider text-rose-700">Rejected</p>
                <p id="count-rejected" class="mt-0.5 text-xl font-extrabold font-heading text-rose-900 tabular-nums">0</p>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">
        <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6 space-y-5" aria-labelledby="upload-heading">
            <div class="border-b border-slate-100 pb-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">New submission</p>
                <h2 id="upload-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Upload a regulatory document</h2>
                <p class="mt-1 text-xs text-slate-500">PDF, PNG or JPG &middot; up to 10 MB per file. An admin reviews every upload.</p>
            </div>

            <form id="document-upload" class="space-y-4" enctype="multipart/form-data" novalidate>
                <div data-field>
                    <label for="document_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Document type</label>
                    <select id="document_type" name="document_type" required class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm">
                        <option value="pollution_board_license">State Pollution Control Board (SPCB) authorization</option>
                        <option value="corporate_registration">Corporate registration / incorporation certificate</option>
                        <option value="hazardous_transport_permit">Hazardous materials transport permit</option>
                        <option value="gst_certificate">GST tax registration certificate</option>
                    </select>
                </div>
                <div data-field>
                    <label for="document_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Permit / registration number</label>
                    <input id="document_number" name="document_number" placeholder="e.g. MPCB/EW/2026/089" required class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm">
                </div>
                <div data-field>
                    <label for="expires_at" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Expiration date</label>
                    <input id="expires_at" name="expires_at" type="date" required class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm">
                </div>
                <div data-field>
                    <label for="document_file" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Document file</label>
                    <input type="file" id="document_file" name="document_file" required accept=".pdf,.png,.jpg,.jpeg" class="w-full text-xs text-slate-700 file:mr-3 file:px-3.5 file:py-2.5 file:rounded-lg file:border-0 file:bg-brand-700 file:text-white file:text-xs file:font-semibold hover:file:bg-brand-800 border border-slate-300 rounded-lg p-1.5">
                    <p class="mt-1 text-xs text-slate-500">Stored privately; only you and reviewing admins can open it.</p>
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Upload for review</button>
            </form>
        </section>

        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" aria-labelledby="archive-heading">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700">Compliance file</p>
                    <h2 id="archive-heading" class="mt-0.5 text-base font-bold text-slate-900 tracking-tight">Uploaded documents</h2>
                </div>
            </div>
            <div id="documents-list"></div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-documents.js') }}" defer></script>
@endpush
