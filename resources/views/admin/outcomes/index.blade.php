@extends('layouts.admin')

@section('title', 'Recycling Outcomes — EcoTrace Admin')
@section('page_title', 'Recycling Outcomes & Material Recovery Registry')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Recycling Outcomes & Material Recovery"
        subtitle="Track recovered commodities, generate green certificates, and log facility processing outcomes."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Outcomes' => null
        ]"
    />

    <!-- Validation errors (success flashes render in the admin layout) -->
    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Pending Outcome Submissions for Completed Requests -->
    @if($completedRequestsWithoutOutcome->isNotEmpty())
        <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-amber-900">Pending Recycling Certificates &amp; Outcomes</h3>
                    <p class="text-xs text-amber-700">Completed collections awaiting final facility recovery outcome registration.</p>
                </div>
                <span class="badge badge-warning text-xs flex-shrink-0">{{ $completedRequestsWithoutOutcome->count() }} Pending</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($completedRequestsWithoutOutcome as $req)
                    <div class="bg-white p-4 rounded-xl border border-amber-200 shadow-sm space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1 text-xs">
                            <span class="font-bold text-slate-900">{{ $req->reference_no }}</span>
                            <span class="text-slate-500">{{ $req->pickup_city }} &bull; {{ $req->items->count() }} items</span>
                        </div>

                        <form method="POST" action="{{ route('admin.outcomes.store') }}" class="space-y-3 pt-2 text-xs">
                            @csrf
                            <input type="hidden" name="pickup_request_id" value="{{ $req->id }}">

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Outcome Type</label>
                                    <select name="outcome_type" class="w-full text-xs rounded-lg border-slate-200 bg-slate-50 focus:bg-white focus:ring-emerald-500" required>
                                        <option value="recycled_materials">Recycled Materials</option>
                                        <option value="refurbished_reused">Refurbished / Reused</option>
                                        <option value="safe_disposal">Safe Disposal / Neutralized</option>
                                        <option value="scrap">Raw Shredded Scrap</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Quantity Processed</label>
                                    <input type="number" name="quantity" value="{{ $req->items->sum('quantity') ?: 1 }}" min="1" class="w-full text-xs rounded-lg border-slate-200 bg-slate-50 focus:bg-white focus:ring-emerald-500" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">Recovered Materials Summary</label>
                                <input type="text" name="recovered_materials_summary" placeholder="e.g. Copper wire, Aluminum frame, Circuit Au" class="w-full text-xs rounded-lg border-slate-200 bg-slate-50 focus:bg-white focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">Facility Processing Details</label>
                                <textarea name="details" rows="2" placeholder="Facility certification, smelting efficiency, and recovery ledger notes." class="w-full text-xs rounded-lg border-slate-200 bg-slate-50 focus:bg-white focus:ring-emerald-500" required></textarea>
                            </div>

                            <button type="submit" class="btn-primary btn-sm w-full">
                                Log Outcome & Issue Green Certificate
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Processing Outcomes Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Recorded Recovery Outcomes & Green Certificates</h3>
            <span class="badge-success badge text-[10px]">Zero Direct Landfill Verified</span>
        </div>

        @if($outcomes->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-sm font-bold text-slate-800">No outcomes recorded yet</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Once completed requests are processed, log recovery details to issue official Green Traceability Certificates.</p>
            </div>
        @else
            <div data-ajax-region id="region-admin-outcomes">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/75 border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-500 font-semibold">
                        <tr>
                            <th class="py-3 px-6">Certificate / Ref</th>
                            <th class="py-3 px-6">Request</th>
                            <th class="py-3 px-6">Outcome Type</th>
                            <th class="py-3 px-6">Quantity</th>
                            <th class="py-3 px-6">Recovered Streams</th>
                            <th class="py-3 px-6">Partner / Facility</th>
                            <th class="py-3 px-6">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($outcomes as $outcome)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-3.5 px-6">
                                    <span class="font-mono font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                        {{ $outcome->certificate_reference ?? 'CERT-PENDING' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 font-semibold text-slate-900">
                                    {{ $outcome->pickupRequest?->reference_no ?? 'N/A' }}
                                    <div class="text-[11px] text-slate-400 font-normal">{{ $outcome->pickupRequest?->user?->name ?? 'Customer' }}</div>
                                </td>
                                <td class="py-3.5 px-6">
                                    <span class="badge badge-info text-[10px]">
                                        {{ ucwords(str_replace('_', ' ', $outcome->outcome_type)) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 font-semibold text-slate-900">
                                    {{ $outcome->quantity }} units
                                </td>
                                <td class="py-3.5 px-6 text-slate-600 max-w-xs truncate" title="{{ $outcome->recovered_materials_summary }}">
                                    {{ $outcome->recovered_materials_summary ?: 'General commodity separation' }}
                                </td>
                                <td class="py-3.5 px-6 text-slate-600">
                                    {{ $outcome->partner?->company_name ?? 'Accredited Facility' }}
                                </td>
                                <td class="py-3.5 px-6 text-slate-400 text-[11px]">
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
    </div>
</div>
@endsection
