@extends('layouts.admin')

@section('title', 'Assignments Management — EcoTrace Admin')
@section('page_title', 'Partner Logistics & Dispatch Allocation')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Field Partner Assignments"
        subtitle="Supervise collection dispatch offers, partner acceptances, and fulfillment efficiency."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Requests' => route('admin.requests.index'),
            'Assignments' => null
        ]"
    />

    @include('admin.partials.operations-tabs')

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <h2 class="text-base font-bold text-slate-900 tracking-tight">Active &amp; Historical Dispatch Allocations</h2>
            <span class="badge-neutral badge text-[10px]">Total: {{ $assignments->total() ?? $assignments->count() }}</span>
        </div>

        @if(isset($assignments) && $assignments->count() > 0)
            <div data-ajax-region id="region-admin-assignments">
                {{-- Mobile / Tablet Stacked Cards (< md) --}}
                <ul class="md:hidden divide-y divide-slate-100">
                    @foreach($assignments as $asg)
                        @php $req = $asg->pickupRequest; @endphp
                        <li class="p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ $req ? route('admin.requests.show', $req) : '#' }}" class="font-mono text-xs font-bold text-brand-800 hover:underline">{{ $req->reference_no ?? 'REQ' }}</a>
                                    <x-badge :status="$asg->status" />
                                </div>
                                <p class="text-xs font-semibold text-slate-900 truncate">{{ $asg->partner->company_name ?? 'Partner' }}</p>
                                <p class="text-[11px] text-slate-500 truncate">
                                    {{ $req->user->name ?? 'Customer' }} &middot; {{ $req->pickup_city ?? 'Mumbai' }} &middot; {{ $req?->preferred_date ? \Carbon\Carbon::parse($req->preferred_date)->format('M d') : 'N/A' }}
                                </p>
                            </div>
                            <a href="{{ $req ? route('admin.requests.show', $req) : '#' }}"
                               title="Inspect assignment"
                               aria-label="Inspect assignment {{ $req->reference_no ?? '' }}"
                               class="w-11 h-11 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </li>
                    @endforeach
                </ul>

                {{-- Desktop Full-Fit Table --}}
                <table class="hidden md:table w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                            <th class="py-3 px-4">Request</th>
                            <th class="py-3 px-4">Partner Organization</th>
                            <th class="py-3 px-4">Customer &amp; City</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($assignments as $asg)
                            @php $req = $asg->pickupRequest; @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4">
                                    <a href="{{ $req ? route('admin.requests.show', $req) : '#' }}" class="font-mono font-bold text-brand-800 hover:underline block">
                                        {{ $req->reference_no ?? 'REQ' }}
                                    </a>
                                    <span class="text-[11px] text-slate-500">
                                        {{ $req?->preferred_date ? \Carbon\Carbon::parse($req->preferred_date)->format('M d, Y') : 'N/A' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-semibold text-slate-900 block">{{ $asg->partner->company_name ?? 'Partner' }}</span>
                                    <span class="text-[11px] text-slate-500">Assigned {{ $asg->created_at->format('M d, H:i') }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="text-slate-800 font-medium">{{ $req->user->name ?? 'Customer' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $req->pickup_city ?? 'Mumbai' }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <x-badge :status="$asg->status" />
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ $req ? route('admin.requests.show', $req) : '#' }}"
                                       title="Inspect assignment"
                                       aria-label="Inspect assignment {{ $req->reference_no ?? '' }}"
                                       class="inline-flex w-9 h-9 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 hover:bg-emerald-50/50 items-center justify-center transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if(method_exists($assignments, 'links'))
                    <div class="p-4 border-t border-slate-100">
                        {{ $assignments->links() }}
                    </div>
                @endif
            </div>
        @else
            <x-empty-state
                title="No dispatch records found"
                message="Partner assignment records will populate here as collection jobs are allocated."
            />
        @endif
    </div>
</div>
@endsection
