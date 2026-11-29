@extends('layouts.admin')

@section('title', 'E-Waste Requests — EcoTrace Admin')
@section('page_title', 'Master E-Waste Collection Registry')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="All E-Waste Collection Requests"
        subtitle="Master log of all electronic equipment registered across households, corporations, and institutions."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Requests' => null
        ]"
    />

    @include('admin.partials.operations-tabs')

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <!-- Filter Toolbar -->
        <div class="p-4 sm:px-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                <span class="font-bold text-slate-700 shrink-0">Status:</span>
                <a href="{{ route('admin.requests.index') }}" class="px-3 min-h-[36px] inline-flex items-center rounded-full whitespace-nowrap shrink-0 transition-colors {{ !request('status') ? 'bg-brand-700 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">All</a>
                <a href="{{ route('admin.requests.index', ['status' => 'submitted']) }}" class="px-3 min-h-[36px] inline-flex items-center rounded-full whitespace-nowrap shrink-0 transition-colors {{ request('status') === 'submitted' ? 'bg-brand-700 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Submitted</a>
                <a href="{{ route('admin.requests.index', ['status' => 'assigned']) }}" class="px-3 min-h-[36px] inline-flex items-center rounded-full whitespace-nowrap shrink-0 transition-colors {{ request('status') === 'assigned' ? 'bg-brand-700 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Assigned</a>
                <a href="{{ route('admin.requests.index', ['status' => 'completed']) }}" class="px-3 min-h-[36px] inline-flex items-center rounded-full whitespace-nowrap shrink-0 transition-colors {{ request('status') === 'completed' ? 'bg-brand-700 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Completed</a>
            </div>
            <span class="badge-neutral badge text-[10px] self-start sm:self-center shrink-0">Total: {{ $requests->total() ?? $requests->count() }}</span>
        </div>

        @if(isset($requests) && $requests->count() > 0)
            <div data-ajax-region id="region-admin-requests">
                {{-- Mobile / Tablet Stacked Cards (< md, zero horizontal scroll) --}}
                <ul class="md:hidden divide-y divide-slate-100">
                    @foreach($requests as $req)
                        <li class="p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.requests.show', $req) }}" class="font-mono text-xs font-bold text-brand-800 hover:underline">{{ $req->reference_no }}</a>
                                    <x-badge :status="$req->current_status" />
                                </div>
                                <p class="text-xs font-semibold text-slate-800 truncate">
                                    {{ $req->user->name ?? 'Customer' }} &middot; {{ $req->items?->count() ?? 0 }} items
                                </p>
                                <p class="text-[11px] text-slate-500 truncate">
                                    {{ \Carbon\Carbon::parse($req->preferred_date)->format('M d, Y') }} &middot; {{ $req->pickup_city }}
                                </p>
                                <p class="text-[11px] truncate">
                                    @if($req->activeAssignment && $req->activeAssignment->partner)
                                        <span class="font-medium text-slate-700">{{ $req->activeAssignment->partner->company_name }}</span>
                                    @else
                                        <span class="text-amber-700 font-semibold">Unassigned</span>
                                    @endif
                                </p>
                            </div>
                            <a href="{{ route('admin.requests.show', $req) }}"
                               title="Inspect request {{ $req->reference_no }}"
                               aria-label="Inspect request {{ $req->reference_no }}"
                               class="w-11 h-11 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </li>
                    @endforeach
                </ul>

                {{-- Desktop Full-Fit Table (Zero horizontal scroll) --}}
                <table class="hidden md:table w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                            <th class="py-3 px-4">Request</th>
                            <th class="py-3 px-4">Customer &amp; Location</th>
                            <th class="py-3 px-4">Partner</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($requests as $req)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('admin.requests.show', $req) }}" class="font-mono font-bold text-brand-800 hover:underline block">
                                        {{ $req->reference_no }}
                                    </a>
                                    <span class="text-[11px] text-slate-500">
                                        {{ \Carbon\Carbon::parse($req->preferred_date)->format('M d, Y') }} &middot; {{ $req->items?->count() ?? 0 }} items
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800">{{ $req->user->name ?? 'Customer' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $req->pickup_city }}@if($req->pickup_postal_code) ({{ $req->pickup_postal_code }})@endif</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($req->activeAssignment && $req->activeAssignment->partner)
                                        <span class="font-semibold text-slate-800">{{ $req->activeAssignment->partner->company_name }}</span>
                                    @else
                                        <span class="text-amber-700 font-semibold">Unassigned</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <x-badge :status="$req->current_status" />
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('admin.requests.show', $req) }}"
                                       title="Inspect / Assign {{ $req->reference_no }}"
                                       aria-label="Inspect and assign {{ $req->reference_no }}"
                                       class="inline-flex w-9 h-9 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 hover:bg-emerald-50/50 items-center justify-center transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if(method_exists($requests, 'links'))
                    <div class="p-4 border-t border-slate-100">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>
        @else
            <x-empty-state
                title="No collection requests found"
                message="No collection requests matched the search or status filter."
            />
        @endif
    </div>
</div>
@endsection
