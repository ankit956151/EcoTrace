@extends('layouts.admin')

@section('title', 'Recycling Outcomes — EcoTrace Admin')
@section('page_title', 'Recycling Outcomes & Material Recovery')

@section('content')
<div class="space-y-6 min-w-0">
    <x-page-header
        title="Recycling Outcomes & Material Recovery"
        subtitle="Track recovered commodities, generate green certificates, and log facility processing outcomes."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Outcomes' => null
        ]"
    />

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs" role="alert">
            <p class="font-semibold mb-1">Please fix the following errors:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Summary Metrics Strip --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 sm:p-5 rounded-lg border border-slate-200 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500">Pending Certificates</p>
                <p class="text-2xl font-semibold font-heading text-amber-700 mt-1 tabular-nums">{{ $completedRequestsWithoutOutcome->count() }}</p>
            </div>
            <span class="w-9 h-9 rounded-md bg-amber-50 border border-amber-200/80 text-amber-700 flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-lg border border-slate-200 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500">Issued Certificates</p>
                <p class="text-2xl font-semibold font-heading text-slate-900 mt-1 tabular-nums">{{ $outcomes->total() }}</p>
            </div>
            <span class="w-9 h-9 rounded-md bg-emerald-50 border border-emerald-200/80 text-brand-700 flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-lg border border-slate-200 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500">Compliance Standard</p>
                <p class="text-sm font-semibold font-heading text-emerald-800 mt-1.5">Zero Direct Landfill</p>
            </div>
            <span class="w-9 h-9 rounded-md bg-slate-50 border border-slate-200 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </span>
        </div>
    </div>

    {{-- Pending Outcome Submissions for Completed Requests --}}
    @if($completedRequestsWithoutOutcome->isNotEmpty())
        <section class="bg-white border border-amber-200 rounded-lg overflow-hidden" aria-labelledby="pending-outcomes-heading">
            <div class="px-5 py-3.5 bg-amber-50/70 border-b border-amber-200/80 flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="pending-outcomes-heading" class="text-sm font-semibold text-amber-950 font-heading">Pending Recycling Certificates &amp; Outcomes</h2>
                    <p class="text-xs text-amber-800 mt-0.5">Completed collections awaiting final facility recovery registration.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-amber-100 border border-amber-300/80 text-amber-900 text-xs font-medium tabular-nums shrink-0">
                    {{ $completedRequestsWithoutOutcome->count() }} Pending
                </span>
            </div>

            <div class="p-4 sm:p-5 grid grid-cols-1 xl:grid-cols-2 gap-4">
                @foreach($completedRequestsWithoutOutcome as $req)
                    <article class="bg-slate-50/50 p-4 rounded-lg border border-slate-200 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-slate-200/80 text-xs">
                            <span class="font-mono font-semibold text-slate-900">{{ $req->reference_no }}</span>
                            <span class="text-slate-500 tabular-nums">
                                {{ $req->pickup_city }} &middot; {{ $req->items->count() }} item line(s)
                            </span>
                        </div>

                        <form method="POST" action="{{ route('admin.outcomes.store') }}" class="space-y-3 text-xs">
                            @csrf
                            <input type="hidden" name="pickup_request_id" value="{{ $req->id }}">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Outcome Type</label>
                                    <select name="outcome_type" class="w-full h-9 px-3 text-xs rounded-md border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600/25 focus:border-emerald-700" required>
                                        <option value="recycled_materials">Recycled Materials</option>
                                        <option value="refurbished_reused">Refurbished / Reused</option>
                                        <option value="safe_disposal">Safe Disposal / Neutralized</option>
                                        <option value="scrap">Raw Shredded Scrap</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Quantity Processed</label>
                                    <input type="number" name="quantity" value="{{ $req->items->sum('quantity') ?: 1 }}" min="1" class="w-full h-9 px-3 text-xs rounded-md border border-slate-300 bg-white text-slate-800 tabular-nums focus:outline-none focus:ring-2 focus:ring-emerald-600/25 focus:border-emerald-700" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Recovered Materials Summary</label>
                                <input type="text" name="recovered_materials_summary" placeholder="e.g. Copper wire, Aluminum frame, Circuit Au" class="w-full h-9 px-3 text-xs rounded-md border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/25 focus:border-emerald-700">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Facility Processing Details <span class="text-rose-600">*</span></label>
                                <textarea name="details" rows="2" placeholder="Facility certification, smelting efficiency, and recovery ledger notes." class="w-full px-3 py-2 text-xs rounded-md border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/25 focus:border-emerald-700" required></textarea>
                            </div>

                            <button type="submit" class="inline-flex items-center justify-center w-full h-9 px-4 rounded-md bg-brand-700 hover:bg-brand-800 text-white text-xs font-medium transition-colors cursor-pointer">
                                Log Outcome &amp; Issue Green Certificate
                            </button>
                        </form>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Processing Outcomes Registry --}}
    <section class="bg-white rounded-lg border border-slate-200 overflow-hidden min-w-0" aria-labelledby="recorded-outcomes-heading">
        <div class="px-5 py-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 id="recorded-outcomes-heading" class="text-sm font-semibold text-slate-900 font-heading">Recorded Recovery Outcomes &amp; Green Certificates</h2>
                <p class="text-xs text-slate-500 mt-0.5">Immutable traceability registry of certified material recovery.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-medium shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                Zero Direct Landfill Verified
            </span>
        </div>

        @if($outcomes->isEmpty())
            <div class="p-8 sm:p-12 text-center">
                <div class="w-10 h-10 rounded-md bg-slate-50 border border-slate-200 text-slate-500 mx-auto flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">No outcomes recorded yet</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Once completed requests are processed, log recovery details to issue official Green Traceability Certificates.</p>
            </div>
        @else
            <div data-ajax-region id="region-admin-outcomes">
                {{-- Mobile / Tablet Cards (< lg) --}}
                <div class="divide-y divide-slate-100 lg:hidden">
                    @foreach($outcomes as $outcome)
                        <div class="p-4 space-y-2.5 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-mono font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                    {{ $outcome->certificate_reference ?? 'CERT-PENDING' }}
                                </span>
                                <span class="badge badge-info text-[10px]">
                                    {{ ucwords(str_replace('_', ' ', $outcome->outcome_type)) }}
                                </span>
                            </div>
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-mono font-semibold text-slate-900">{{ $outcome->pickupRequest?->reference_no ?? 'N/A' }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $outcome->pickupRequest?->user?->name ?? 'Customer' }}</p>
                                </div>
                                <span class="font-semibold text-slate-900 tabular-nums shrink-0">{{ $outcome->quantity }} units</span>
                            </div>
                            <p class="text-slate-600 break-words">
                                <span class="font-medium text-slate-700">Recovered:</span>
                                {{ $outcome->recovered_materials_summary ?: 'General commodity separation' }}
                            </p>
                            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 pt-1">
                                <span class="truncate">{{ $outcome->partner?->company_name ?? 'Accredited Facility' }}</span>
                                <span class="tabular-nums shrink-0">{{ $outcome->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Desktop Table (>= lg) --}}
                <div class="hidden lg:block overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600 border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 font-medium">
                            <tr>
                                <th class="py-2.5 px-4">Certificate / Ref</th>
                                <th class="py-2.5 px-4">Request</th>
                                <th class="py-2.5 px-4">Outcome Type</th>
                                <th class="py-2.5 px-4">Quantity</th>
                                <th class="py-2.5 px-4">Recovered Streams</th>
                                <th class="py-2.5 px-4">Partner / Facility</th>
                                <th class="py-2.5 px-4 text-right">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($outcomes as $outcome)
                                <tr class="hover:bg-slate-50/70 transition-colors align-top">
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="inline-block font-mono font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                            {{ $outcome->certificate_reference ?? 'CERT-PENDING' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-mono font-semibold text-slate-900 whitespace-nowrap">{{ $outcome->pickupRequest?->reference_no ?? 'N/A' }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $outcome->pickupRequest?->user?->name ?? 'Customer' }}</div>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="badge badge-info text-[10px]">
                                            {{ ucwords(str_replace('_', ' ', $outcome->outcome_type)) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-slate-900 whitespace-nowrap tabular-nums">
                                        {{ $outcome->quantity }} units
                                    </td>
                                    <td class="py-3 px-4 text-slate-600 max-w-[260px] break-words">
                                        {{ $outcome->recovered_materials_summary ?: 'General commodity separation' }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-700 font-medium max-w-[200px] break-words">
                                        {{ $outcome->partner?->company_name ?? 'Accredited Facility' }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-500 text-[11px] whitespace-nowrap text-right tabular-nums">
                                        {{ $outcome->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($outcomes->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $outcomes->links() }}
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
@endsection
