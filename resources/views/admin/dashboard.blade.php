@extends('layouts.admin')

@section('title', 'Admin Dashboard — EcoTrace')
@section('page_title', 'Administrative Overview')

@section('content')
<div class="space-y-6">
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800" role="alert">
            <p class="font-bold">Please fix the following:</p>
            <ul class="list-disc list-inside mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Compact Page Header --}}
    <x-page-header
        title="Administrative Overview"
        subtitle="Platform activity, partner verifications, and collection dispatch."
    >
        <x-slot:actions>
            <a href="{{ route('admin.requests.index') }}" class="inline-flex items-center justify-center h-9 px-3.5 rounded-md border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:border-slate-300 text-xs font-medium transition-colors">Requests</a>
            <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center justify-center h-9 px-3.5 rounded-md bg-brand-700 text-white hover:bg-brand-800 text-xs font-medium transition-colors">Reports</a>
        </x-slot:actions>
    </x-page-header>

    {{-- KPI Matrix (8 metrics) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card
            title="Total Customers"
            :value="$stats['total_users'] ?? 0"
            subtitle="Registered generators"
            icon='<svg class="w-5 h-5 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>'
        />

        <x-stat-card
            title="Collection Partners"
            :value="$stats['total_partners'] ?? 0"
            subtitle="Authorized logistics units"
            icon='<svg class="w-5 h-5 text-sky-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>'
        />

        <x-stat-card
            title="Pending Verification"
            :value="$stats['pending_partners'] ?? 0"
            subtitle="License queue"
            changeType="neutral"
            icon='<svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>'
        />

        <x-stat-card
            title="Total Requests"
            :value="$stats['total_requests'] ?? 0"
            subtitle="Logged bookings"
            icon='<svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>'
        />

        <x-stat-card
            title="Pending Requests"
            :value="$stats['pending_requests'] ?? 0"
            subtitle="Needs partner dispatch"
            changeType="neutral"
            icon='<svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
        />

        <x-stat-card
            title="Active Collections"
            :value="$stats['assigned_requests'] ?? 0"
            subtitle="In transit / scheduled"
            changeType="positive"
            icon='<svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>'
        />

        <x-stat-card
            title="Completed Recycled"
            :value="$stats['completed_requests'] ?? 0"
            subtitle="Certificate generated"
            changeType="positive"
            icon='<svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
        />

        <x-stat-card
            title="Collected Weight"
            :value="$stats['collected_weight_kg'] >= 1000 ? number_format($stats['collected_weight_kg'] / 1000, 2) . ' MT' : number_format($stats['collected_weight_kg'], 1) . ' kg'"
            subtitle="From recorded pickup events"
            changeType="positive"
            icon='<svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>'
        />
    </div>

    {{-- Charts & Analytics --}}
    @php
        $chartTotal = max(1, (int) ($stats['total_requests'] ?? 0));
        $pendingPct = (int) round((($stats['pending_requests'] ?? 0) / $chartTotal) * 100);
        $assignedPct = (int) round((($stats['assigned_requests'] ?? 0) / $chartTotal) * 100);
        $completedPct = (int) round((($stats['completed_requests'] ?? 0) / $chartTotal) * 100);
        $maxMonthly = max(1, (int) collect($monthlyRequests)->max('count'));
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Chart 1: Request Pipeline Distribution --}}
        <section class="lg:col-span-6 bg-white p-5 rounded-lg border border-slate-200 space-y-5">
            <div class="border-b border-slate-100 pb-3.5 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Request Pipeline Distribution</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Share of all logged requests by current state</p>
                </div>
                <span class="text-xs font-medium text-slate-500 tabular-nums">{{ $stats['total_requests'] ?? 0 }} total</span>
            </div>

            @php
                $dashCirc = 2 * pi() * 38;
                $dashSegs = [
                    ['count' => (int) ($stats['pending_requests'] ?? 0), 'color' => '#F59E0B'],
                    ['count' => (int) ($stats['assigned_requests'] ?? 0), 'color' => '#0EA5E9'],
                    ['count' => (int) ($stats['completed_requests'] ?? 0), 'color' => '#16A34A'],
                ];
                $dashOffset = 0;
            @endphp

            <div class="flex flex-col sm:flex-row items-center gap-6 pt-1">
                <div class="relative w-32 h-32 shrink-0">
                    <svg viewBox="0 0 92 92" class="w-full h-full -rotate-90" role="img" aria-label="Pipeline distribution chart">
                        <circle cx="46" cy="46" r="38" fill="none" stroke="#F1F5F9" stroke-width="10" />
                        @foreach($dashSegs as $seg)
                            @if($seg['count'] > 0)
                                @php $len = ($seg['count'] / $chartTotal) * $dashCirc; @endphp
                                <circle cx="46" cy="46" r="38" fill="none" stroke="{{ $seg['color'] }}" stroke-width="10"
                                        stroke-dasharray="{{ number_format($len, 2, '.', '') }} {{ number_format($dashCirc, 2, '.', '') }}"
                                        stroke-dashoffset="{{ number_format(-$dashOffset, 2, '.', '') }}" />
                                @php $dashOffset += $len; @endphp
                            @endif
                        @endforeach
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-xl font-semibold font-heading text-slate-900 tabular-nums">{{ $stats['total_requests'] ?? 0 }}</span>
                        <span class="text-[11px] font-medium text-slate-500">Total</span>
                    </div>
                </div>

                <div class="space-y-3.5 flex-1 w-full text-xs">
                    <div>
                        <div class="flex justify-between gap-3 font-medium mb-1.5">
                            <span class="text-slate-700 inline-flex items-center gap-2"><span class="w-2 h-2 rounded-xs bg-amber-500"></span>Submitted &amp; Under Review</span>
                            <span class="text-slate-900 font-semibold tabular-nums whitespace-nowrap">{{ $stats['pending_requests'] ?? 0 }} <span class="text-slate-400 font-normal">({{ $pendingPct }}%)</span></span>
                        </div>
                        <div class="w-full h-2 rounded-sm bg-slate-100 overflow-hidden">
                            <div class="h-full bg-amber-500 rounded-sm" style="width: {{ $pendingPct }}%;"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between gap-3 font-medium mb-1.5">
                            <span class="text-slate-700 inline-flex items-center gap-2"><span class="w-2 h-2 rounded-xs bg-sky-500"></span>Assigned / In Transit</span>
                            <span class="text-slate-900 font-semibold tabular-nums whitespace-nowrap">{{ $stats['assigned_requests'] ?? 0 }} <span class="text-slate-400 font-normal">({{ $assignedPct }}%)</span></span>
                        </div>
                        <div class="w-full h-2 rounded-sm bg-slate-100 overflow-hidden">
                            <div class="h-full bg-sky-500 rounded-sm" style="width: {{ $assignedPct }}%;"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between gap-3 font-medium mb-1.5">
                            <span class="text-slate-700 inline-flex items-center gap-2"><span class="w-2 h-2 rounded-xs bg-brand-600"></span>Recycled &amp; Certified</span>
                            <span class="text-slate-900 font-semibold tabular-nums whitespace-nowrap">{{ $stats['completed_requests'] ?? 0 }} <span class="text-slate-400 font-normal">({{ $completedPct }}%)</span></span>
                        </div>
                        <div class="w-full h-2 rounded-sm bg-slate-100 overflow-hidden">
                            <div class="h-full bg-brand-600 rounded-sm" style="width: {{ $completedPct }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Chart 2: Requests received per month --}}
        <section class="lg:col-span-6 bg-white p-5 rounded-lg border border-slate-200 flex flex-col justify-between space-y-4">
            <div class="border-b border-slate-100 pb-3.5">
                <h2 class="text-sm font-semibold text-slate-900">Requests — Last 6 Months</h2>
                <p class="text-xs text-slate-500 mt-0.5">New pickup requests logged per calendar month</p>
            </div>

            <div class="relative h-44 flex items-end justify-between pt-4 gap-3 text-xs text-slate-500">
                {{-- Subtle horizontal reference gridlines --}}
                <div class="absolute inset-x-0 top-4 bottom-6 flex flex-col justify-between pointer-events-none" aria-hidden="true">
                    <div class="border-b border-dashed border-slate-200/70 w-full"></div>
                    <div class="border-b border-dashed border-slate-200/70 w-full"></div>
                    <div class="border-b border-slate-200 w-full"></div>
                </div>
                @foreach($monthlyRequests as $idx => $month)
                    @php
                        $barPct = $month['count'] > 0 ? max(8, (int) round(($month['count'] / $maxMonthly) * 100)) : 4;
                    @endphp
                    <div class="relative z-10 flex-1 min-w-0 flex flex-col items-center gap-1.5 h-full justify-end group">
                        <span class="text-slate-800 font-semibold tabular-nums text-[11px]">{{ $month['count'] }}</span>
                        <div class="w-full max-w-[36px] transition-colors rounded-t-sm {{ $month['count'] > 0 ? 'bg-brand-600 group-hover:bg-brand-700' : 'bg-slate-200' }}" style="height: {{ $barPct }}%;" role="img" aria-label="{{ $month['count'] }} requests in {{ $month['label'] }}"></div>
                        <span class="text-[11px] font-medium text-slate-500">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Operational Tables: Recent Requests & Verification Queue --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Recent Requests --}}
        <section class="lg:col-span-8 bg-white rounded-lg border border-slate-200 overflow-hidden min-w-0">
            <div class="px-5 py-4 border-b border-slate-200/80 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900">Recent E-Waste Requests</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pickups requiring review, dispatch, or audit</p>
                </div>
                <a href="{{ route('admin.requests.index') }}"
                   title="All requests"
                   aria-label="All requests"
                   class="inline-flex items-center gap-1 px-2.5 h-8 rounded-md border border-slate-200 bg-white text-xs font-medium text-slate-600 hover:text-slate-900 hover:border-slate-300 transition-colors shrink-0">
                    <span>View all</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            @if(isset($recentRequests) && $recentRequests->count() > 0)
                {{-- Mobile stacked list (< md) --}}
                <ul class="md:hidden divide-y divide-slate-100">
                    @foreach($recentRequests as $req)
                        <li class="p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.requests.show', $req) }}" class="font-mono text-xs font-bold text-brand-800 hover:underline">{{ $req->reference_no }}</a>
                                    <x-badge :status="$req->current_status" />
                                </div>
                                <p class="text-xs font-semibold text-slate-800 truncate">{{ $req->user->name ?? 'Customer' }} &middot; {{ $req->pickup_city }}</p>
                                <p class="text-[11px] text-slate-500 truncate">
                                    {{ \Carbon\Carbon::parse($req->preferred_date)->format('M d') }}
                                    &middot;
                                    @if($req->activeAssignment && $req->activeAssignment->partner)
                                        {{ $req->activeAssignment->partner->company_name }}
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

                {{-- Desktop full-fit table (zero horizontal scroll) --}}
                <table class="hidden md:table w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-medium uppercase tracking-wider text-slate-500">
                            <th class="py-2.5 px-4">Request</th>
                            <th class="py-2.5 px-4">Customer</th>
                            <th class="py-2.5 px-4">Partner</th>
                            <th class="py-2.5 px-4">Status</th>
                            <th class="py-2.5 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($recentRequests as $req)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3 px-4">
                                    <a href="{{ route('admin.requests.show', $req) }}" class="font-mono font-semibold text-brand-800 hover:underline block">
                                        {{ $req->reference_no }}
                                    </a>
                                    <span class="text-[11px] text-slate-500 tabular-nums">{{ \Carbon\Carbon::parse($req->preferred_date)->format('M d') }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-medium text-slate-900">{{ $req->user->name ?? 'Customer' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $req->pickup_city }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    @if($req->activeAssignment && $req->activeAssignment->partner)
                                        <span class="font-medium text-slate-800">{{ $req->activeAssignment->partner->company_name }}</span>
                                    @else
                                        <a href="{{ route('admin.requests.show', $req) }}" class="text-xs font-medium text-amber-700 hover:underline">
                                            Assign Partner
                                        </a>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <x-badge :status="$req->current_status" />
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('admin.requests.show', $req) }}"
                                       title="Inspect request {{ $req->reference_no }}"
                                       aria-label="Inspect request {{ $req->reference_no }}"
                                       class="inline-flex items-center gap-1 px-2.5 h-7 rounded-md border border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:text-slate-900 text-xs font-medium transition-colors">
                                        <span>Inspect</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-6 text-center text-xs text-slate-500">
                    No requests currently pending.
                </div>
            @endif
        </section>

        {{-- Pending Partner Verification Queue --}}
        <section class="lg:col-span-4 bg-white rounded-lg border border-slate-200 p-5 space-y-4 min-w-0">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900">Verification Queue</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Partners awaiting license check</p>
                </div>
                <a href="{{ route('admin.verifications.index') }}" class="text-xs font-medium text-brand-700 hover:underline shrink-0 tabular-nums">
                    View ({{ $stats['pending_partners'] ?? 0 }})
                </a>
            </div>

            @if(isset($pendingPartners) && $pendingPartners->count() > 0)
                <div class="space-y-3">
                    @foreach($pendingPartners as $partner)
                        <div class="p-3.5 rounded-md border border-slate-200 bg-slate-50/50 space-y-2 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="font-semibold text-slate-900 min-w-0 break-words">{{ $partner->company_name }}</h3>
                                <span class="badge-warning badge text-[10px] shrink-0">Pending</span>
                            </div>
                            <p class="text-slate-600 text-xs">Contact: {{ $partner->user->name ?? 'Rep' }} &bull; Reg: <span class="font-mono">{{ $partner->registration_number ?? 'In review' }}</span></p>
                            <div class="pt-1 flex items-center gap-2">
                                <form action="{{ route('admin.verifications.verify', $partner) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center h-8 px-3 rounded-md bg-brand-700 text-white hover:bg-brand-800 text-xs font-medium transition-colors cursor-pointer">Approve</button>
                                </form>
                                <a href="{{ route('admin.partners.show', $partner) }}" class="inline-flex items-center justify-center h-8 px-3 rounded-md border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-medium transition-colors">Review Docs</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-xs text-slate-500 space-y-2">
                    <svg class="w-7 h-7 mx-auto text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="font-medium text-slate-800">Verification Queue Clear</p>
                    <p>All collection partners are currently verified and active.</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
