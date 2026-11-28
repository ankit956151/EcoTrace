@extends('layouts.base')

@section('title', 'Recycling Certificate — EcoTrace')

@section('body')
<div class="min-h-screen bg-[#EEF3F0] py-6 sm:py-10 px-3 sm:px-6 print:bg-white print:p-0" data-page="customer-certificate" data-uuid="{{ request()->route('id') }}">

    <!-- Top Action Bar (Hidden in Print) -->
    <div class="max-w-4xl mx-auto mb-5 sm:mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 print:hidden">
        <a href="{{ route('customer.history') }}" class="btn-outline btn-sm rounded-full bg-white justify-center sm:justify-start">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span>Back to History</span>
        </a>

        <button type="button" id="download-certificate-pdf" class="btn-primary rounded-full px-6 w-full sm:w-auto shadow-md shadow-emerald-900/15">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            <span id="download-pdf-label">Download PDF</span>
        </button>
    </div>

    <!-- Certificate Sheet -->
    <div class="certificate-sheet max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl shadow-emerald-950/15 p-2 sm:p-3.5 border border-emerald-700/30 relative overflow-hidden print:shadow-none print:rounded-none">
        <!-- Outer Forest Frame with Subtle Shimmer Accent -->
        <div class="relative border-[3px] border-[#06130D] rounded-xl p-1.5 sm:p-2 bg-gradient-to-br from-[#F2F9F4] via-white to-[#F6FAE8]">
            <!-- Inner Emerald Frame -->
            <div class="relative border-2 border-emerald-700/60 rounded-lg p-4 sm:p-9 lg:p-11 overflow-hidden">

                <!-- Subtle Architectural Grid Backdrop -->
                <div class="absolute inset-0 pointer-events-none opacity-35" aria-hidden="true"
                     style="background-image: linear-gradient(to right, rgb(21 128 61 / 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgb(21 128 61 / 0.05) 1px, transparent 1px); background-size: 32px 32px;"></div>

                <!-- 4 Corner Ornaments -->
                <svg class="absolute top-2 left-2 w-7 h-7 text-emerald-800/75 pointer-events-none" viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M2 20V2h18" stroke="currentColor" stroke-width="2"/><path d="M6 16V6h10" stroke="currentColor" stroke-width="1"/></svg>
                <svg class="absolute top-2 right-2 w-7 h-7 text-emerald-800/75 pointer-events-none" viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M30 20V2H12" stroke="currentColor" stroke-width="2"/><path d="M26 16V6H16" stroke="currentColor" stroke-width="1"/></svg>
                <svg class="absolute bottom-2 left-2 w-7 h-7 text-emerald-800/75 pointer-events-none" viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M2 12v18h18" stroke="currentColor" stroke-width="2"/><path d="M6 16v10h10" stroke="currentColor" stroke-width="1"/></svg>
                <svg class="absolute bottom-2 right-2 w-7 h-7 text-emerald-800/75 pointer-events-none" viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M30 12v18H12" stroke="currentColor" stroke-width="2"/><path d="M26 16v10H16" stroke="currentColor" stroke-width="1"/></svg>

                <!-- Center Watermark Emblem -->
                <div class="absolute inset-0 flex items-center justify-center opacity-[0.04] pointer-events-none select-none overflow-hidden" aria-hidden="true">
                    <svg class="w-72 sm:w-[26rem] h-auto text-emerald-900" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>

                <!-- Foreground Content -->
                <div class="relative z-10 space-y-6 sm:space-y-7">

                    <!-- Header + Certified Ink Stamp -->
                    <div class="relative text-center space-y-2.5 border-b border-emerald-800/20 pb-6">
                        <!-- Tilted Official Certified Stamp (Top-Right Desktop) -->
                        <div class="hidden sm:flex absolute top-0 right-0 -rotate-12 border-2 border-emerald-700/80 rounded-xl px-3 py-1.5 text-emerald-800 bg-emerald-50/80 shadow-xs flex-col items-center pointer-events-none select-none">
                            <span class="text-[9px] font-extrabold uppercase tracking-[0.2em]">Certified</span>
                            <span class="text-[8px] font-mono font-bold text-emerald-700">ZERO LANDFILL</span>
                        </div>

                        <div class="flex items-center justify-center">
                            <img src="{{ asset('images/brand/ecotrace-logo.png') }}" alt="EcoTrace" class="h-11 sm:h-14 w-auto object-contain">
                        </div>
                        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-emerald-700">
                            Official Chain-of-Custody &amp; Recovery Record
                        </p>
                        <h1 class="text-lg sm:text-2xl lg:text-3xl font-extrabold uppercase tracking-wide text-[#06130D] font-heading leading-snug text-balance">
                            Certificate of E-Waste Recycling &amp; Safe Disposal
                        </h1>
                    </div>

                    <!-- 4-Cell Metadata Strip -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 p-4 sm:p-5 rounded-xl bg-emerald-50/75 border border-emerald-200/80 text-xs">
                        <div class="min-w-0">
                            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-500 block">Certificate No.</span>
                            <span id="certificate-number" class="font-mono font-bold text-slate-900 break-all mt-0.5 block">—</span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-500 block">Request Reference</span>
                            <span id="certificate-reference" class="font-mono font-bold text-slate-900 break-all mt-0.5 block">—</span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-500 block">Completion Date</span>
                            <span id="certificate-date" class="font-bold text-slate-900 mt-0.5 block">—</span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-500 block">Verification Status</span>
                            <span class="inline-flex items-center gap-1.5 font-bold text-emerald-800 mt-0.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse print:animate-none" aria-hidden="true"></span>
                                <span>Outcome Recorded</span>
                            </span>
                        </div>
                    </div>

                    <!-- Formal Attestation -->
                    <div class="text-xs sm:text-sm text-slate-700 leading-relaxed text-center max-w-2xl mx-auto px-1">
                        This document certifies that the electronic equipment listed below, submitted by
                        <strong id="certificate-customer" class="text-slate-950 font-bold underline decoration-emerald-600/60 underline-offset-4">—</strong>
                        located at <span id="certificate-address" class="text-slate-900 font-semibold">—</span>,
                        was collected, transferred through an auditable chain of custody, and processed for circular material recovery in accordance with Environmental (Protection) guidelines.
                    </div>

                    <!-- Certified Items: Zero-Scroll Responsive Layout -->
                    <!-- Mobile Cards (< sm, hidden in print) -->
                    <div id="certificate-items-mobile" class="sm:hidden print:hidden space-y-2.5">
                        <div class="p-4 rounded-xl border border-slate-200 bg-white text-center text-xs text-slate-400">
                            Loading certified items…
                        </div>
                    </div>

                    <!-- Tablet / Desktop / Print Full-Width Table (No Horizontal Scroll) -->
                    <div class="hidden sm:block print:block border border-slate-200 rounded-xl overflow-hidden bg-white">
                        <table class="w-full table-fixed text-left border-collapse">
                            <thead>
                                <tr class="bg-[#06130D] text-white text-[11px] uppercase tracking-wider">
                                    <th class="py-3 px-3.5 w-[24%]">Category</th>
                                    <th class="py-3 px-3.5 w-[28%]">Item Description</th>
                                    <th class="py-3 px-3.5 w-[14%]">Quantity</th>
                                    <th class="py-3 px-3.5 w-[34%]">Processing Outcome</th>
                                </tr>
                            </thead>
                            <tbody id="certificate-items" class="divide-y divide-slate-100 text-xs">
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400">Loading certified items…</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Environmental & Compliance Insights Strip -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-[11px]">
                        <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-200/70 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-emerald-700 text-white flex items-center justify-center shrink-0">
                                <x-icon name="shield-check" class="w-4 h-4" />
                            </span>
                            <div>
                                <p class="font-bold text-slate-900 leading-tight">NIST SP 800-88 Safe</p>
                                <p class="text-[10px] text-slate-500">Data media sanitized</p>
                            </div>
                        </div>
                        <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-200/70 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-emerald-700 text-white flex items-center justify-center shrink-0">
                                <x-icon name="recycle" class="w-4 h-4" />
                            </span>
                            <div>
                                <p class="font-bold text-slate-900 leading-tight">Zero-Landfill Policy</p>
                                <p class="text-[10px] text-slate-500">Circular material recovery</p>
                            </div>
                        </div>
                        <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-200/70 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-emerald-700 text-white flex items-center justify-center shrink-0">
                                <x-icon name="file-text" class="w-4 h-4" />
                            </span>
                            <div>
                                <p class="font-bold text-slate-900 leading-tight">CPCB / SPCB Aligned</p>
                                <p class="text-[10px] text-slate-500">Auditable custody trail</p>
                            </div>
                        </div>
                    </div>

                    <!-- Signatory & Official Seal Footer -->
                    <div class="pt-6 border-t border-emerald-800/20 grid grid-cols-1 sm:grid-cols-3 gap-6 items-center text-xs">
                        <div class="space-y-1.5 min-w-0 text-center sm:text-left">
                            <div class="h-8 border-b border-slate-300 w-44 mx-auto sm:mx-0"></div>
                            <p id="certificate-partner" class="font-bold text-slate-900 break-words pt-1">EcoTrace Authorized Collection Partner</p>
                            <p class="text-[11px] text-slate-500">Authorized Collection &amp; Dismantling Partner</p>
                            <p class="font-mono text-[10px] text-emerald-800">ISSUED BY ECOTRACE</p>
                        </div>

                        <!-- Official Circular Stamp SVG -->
                        <div class="flex justify-center" aria-hidden="true">
                            <svg class="w-24 h-24 text-emerald-800" viewBox="0 0 100 100" fill="none">
                                <circle cx="50" cy="50" r="44" stroke="currentColor" stroke-width="2" stroke-dasharray="3 2"/>
                                <circle cx="50" cy="50" r="36" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M36 51l9 9 19-19" stroke="#15803D" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <text x="50" y="24" text-anchor="middle" fill="currentColor" font-size="7" font-weight="bold" letter-spacing="1.2">ECOTRACE</text>
                                <text x="50" y="81" text-anchor="middle" fill="currentColor" font-size="6.5" font-weight="bold" letter-spacing="1">CERTIFIED</text>
                            </svg>
                        </div>

                        <div class="space-y-1.5 min-w-0 text-center sm:text-right">
                            <div class="h-8 border-b border-slate-300 w-44 mx-auto sm:ml-auto sm:mr-0"></div>
                            <p class="font-bold text-slate-900 pt-1">EcoTrace Quality &amp; Compliance Desk</p>
                            <p class="text-[11px] text-slate-500 break-words">E-Waste (Management) Rules, 2022</p>
                            <p class="font-mono text-[10px] text-emerald-800">DIGITAL CUSTODY VERIFIED</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
<script src="{{ asset('js/pages/customer-certificate.js') }}" defer></script>
@endpush
