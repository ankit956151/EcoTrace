@extends('layouts.seller')

@section('title', 'Documents & Compliance — EcoTrace')
@section('page_title', 'Partner Compliance & License Verification')

@section('content')
<div class="space-y-6" data-page="seller-documents">
    {{-- Page Header --}}
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" aria-labelledby="verification-heading">
        <div class="min-w-0">
            <h1 id="verification-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight font-heading text-slate-900">Documents &amp; Compliance</h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Statutory permits required for authorized e-waste transport and aggregation.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0 self-start sm:self-center">
            <span id="org-status"></span>
            <span id="document-total" class="inline-flex items-center px-3 py-1.5 rounded-full bg-white border border-slate-200/90 text-xs font-bold text-slate-700 tabular-nums shadow-xs">— on file</span>
        </div>
    </section>

    {{-- Document Review Counts --}}
    <div class="grid grid-cols-3 gap-3 sm:gap-4" role="list" aria-label="Document review counts">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5" role="listitem">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Approved</p>
            <p id="count-approved" class="mt-1 text-2xl font-extrabold font-heading text-slate-900 tabular-nums">0</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5" role="listitem">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Pending</p>
            <p id="count-pending" class="mt-1 text-2xl font-extrabold font-heading text-slate-900 tabular-nums">0</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5" role="listitem">
            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Rejected</p>
            <p id="count-rejected" class="mt-1 text-2xl font-extrabold font-heading text-slate-900 tabular-nums">0</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="upload-heading">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100">
                <h2 id="upload-heading" class="text-base font-bold text-slate-900 tracking-tight">Upload Document</h2>
                <p class="mt-0.5 text-xs text-slate-500">PDF, PNG or JPG &middot; max 10 MB per file.</p>
            </div>

            <form id="document-upload" class="p-4 sm:p-6 space-y-4" enctype="multipart/form-data" novalidate>
                <div data-field>
                    <label for="document_type" class="form-label">Document type</label>
                    <select id="document_type" name="document_type" required class="form-select">
                        <option value="pollution_board_license">State Pollution Control Board (SPCB) authorization</option>
                        <option value="corporate_registration">Corporate registration / incorporation certificate</option>
                        <option value="hazardous_transport_permit">Hazardous materials transport permit</option>
                        <option value="gst_certificate">GST tax registration certificate</option>
                    </select>
                </div>
                <div data-field>
                    <label for="document_number" class="form-label">Permit / registration number</label>
                    <input id="document_number" name="document_number" placeholder="e.g. MPCB/EW/2026/089" required class="form-input">
                </div>
                <div data-field>
                    <label for="expires_at" class="form-label">Expiration date</label>
                    <input id="expires_at" name="expires_at" type="date" required class="form-input">
                </div>
                <div data-field>
                    <label for="document_file" class="form-label">Document file</label>
                    <input type="file" id="document_file" name="document_file" required accept=".pdf,.png,.jpg,.jpeg" class="w-full text-xs text-slate-700 file:mr-3 file:px-3.5 file:py-2.5 file:rounded-lg file:border-0 file:bg-brand-700 file:text-white file:text-xs file:font-semibold hover:file:bg-brand-800 border border-slate-300 rounded-lg p-1.5 bg-white">
                    <p class="mt-1.5 text-xs text-slate-500">Stored privately; only you and reviewing admins can open it.</p>
                </div>
                <button type="submit" class="btn-primary rounded-full w-full justify-center">Upload Document</button>
            </form>
        </section>

        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" aria-labelledby="archive-heading">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100">
                <h2 id="archive-heading" class="text-base font-bold text-slate-900 tracking-tight">Uploaded Documents</h2>
            </div>
            <div id="documents-list"></div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/seller-documents.js') }}" defer></script>
@endpush
