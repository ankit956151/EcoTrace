@extends('layouts.admin')

@section('title', 'Admin Dashboard â€” EcoTrace')
@section('page_title', 'Administrative Overview')

@section('content')
<div class="space-y-6">
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
            <p class="font-bold">Please fix the following:</p>
            <ul class="list-disc list-inside mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- Compact KPI Matrix (8 metrics) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
        <x-stat-card
            title="Total Customers"
            :value="$stats['total_users'] ?? 0"
            subtitle="Registered generators"
            icon='<svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>'
        />

        <x-stat-card
            title="Collection Partners"
            :value="$stats['total_partners'] ?? 0"
            subtitle="Authorized logistics units"
            icon='<svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>'
        />

        <x-stat-card
            title="Pending Verification"
            :value="$stats['pending_partners'] ?? 0"
            subtitle="License queue"
            changeType="neutral"
            icon='<svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>'
        />

        <x-stat-card
            title="Total Requests"
            :value="$stats['total_requests'] ?? 0"
            subtitle="Logged bookings"
            icon='<svg class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>'
        />

        <x-stat-card
            title="Pending Requests"
            :value="$stats['pending_requests'] ?? 0"
            subtitle="Needs partner dispatch"
            changeType="neutral"
            icon='<svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
        />

        <x-stat-card
            title="Active Collections"
            :value="$stats['assigned_requests'] ?? 0"
            subtitle="In Transit / Scheduled"
            changeType="positive"
            icon='<svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>'
        />

        <x-stat-card
            title="Completed Recycled"
            :value="$stats['completed_requests'] ?? 0"
            subtitle="Certificate generated"
            changeType="positive"
            icon='<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
        />

        <x-stat-card
            title="Collected Weight"
            :value="$stats['collected_weight_kg'] >= 1000 ? number_format($stats['collected_weight_kg'] / 1000, 2) . ' MT' : number_format($stats['collected_weight_kg'], 1) . ' kg'"
            subtitle="From recorded pickup events"
            changeType="positive"
            icon='<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>'
        />
    </div>

    <!-- Charts & Analytics (computed from the database) -->
    @php
        $chartTotal = max(1, (int) ($stats['total_requests'] ?? 0));
        $pendingPct = (int) round((($stats['pending_requests'] ?? 0) / $chartTotal) * 100);
        $assignedPct = (int) round((($stats['assigned_requests'] ?? 0) / $chartTotal) * 100);
        $completedPct = (int) round((($stats['completed_requests'] ?? 0) / $chartTotal) * 100);
        $maxMonthly = max(1, (int) collect($monthlyRequests)->max('count'));
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Chart 1: Request Status Breakdown -->
        <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Request Pipeline Distribution</h3>
                    <p class="text-[11px] text-slate-500">Share of all logged requests by current state</p>
                </div>
                <span class="badge-neutral badge text-[10px]">From database</span>
            </div>

            <!-- Visual Bar Distribution Chart -->
            <div class="space-y-3 pt-2 text-xs">
                <div>
                    <div class="flex justify-between gap-3 font-semibold mb-1">
                        <span class="text-slate-700">Submitted &amp; Under Review</span>
                        <span class="text-slate-900 font-bold whitespace-nowrap">{{ $stats['pending_requests'] ?? 0 }} ({{ $pendingPct }}%)</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-full transition-all duration-500" style="width: {{ $pendingPct }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between gap-3 font-semibold mb-1">
                        <span class="text-slate-700">Assigned / In Transit</span>
                        <span class="text-slate-900 font-bold whitespace-nowrap">{{ $stats['assigned_requests'] ?? 0 }} ({{ $assignedPct }}%)</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full transition-all duration-500" style="width: {{ $assignedPct }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between gap-3 font-semibold mb-1">
                        <span class="text-slate-700">Successfully Recycled &amp; Certified</span>
                        <span class="text-slate-900 font-bold whitespace-nowrap">{{ $stats['completed_requests'] ?? 0 }} ({{ $completedPct }}%)</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-brand-500 rounded-full transition-all duration-500" style="width: {{ $completedPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart 2: Requests received per month (last 6 months) -->
        <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Requests — Last 6 Months</h3>
                    <p class="text-[11px] text-slate-500">New pickup requests logged per calendar month</p>
                </div>
            </div>

            <div class="h-32 flex items-end justify-between pt-4 gap-2 text-[10px] font-bold text-slate-500">
                @foreach($monthlyRequests as $month)
                    @php
                        $barPct = $month['count'] > 0 ? max(6, (int) round(($month['count'] / $maxMonthly) * 100)) : 0;
                    @endphp
                    <div class="flex-1 min-w-0 flex flex-col items-center gap-1.5 h-full justify-end">
                        <span class="text-slate-700 tabular-nums">{{ $month['count'] }}</span>
                        <div class="w-full transition rounded-t-lg hover:bg-brand-500 {{ $month['count'] > 0 ? 'bg-emerald-300' : 'bg-slate-100' }}" style="height: {{ $barPct }}%" role="img" aria-label="{{ $month['count'] }} requests in {{ $month['label'] }}"></div>
                        <span>{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Operational Tables: Recent Requests & Verification Queue -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Recent Requests -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Recent E-Waste Requests</h3>
                    <p class="text-[11px] text-slate-500">Pickups requiring review, partner dispatch, or audit</p>
                </div>
                <a href="{{ route('admin.requests.index') }}" class="text-xs font-bold text-brand-700 hover:underline">
                    All Requests &rarr;
                </a>
            </div>

            @if(isset($recentRequests) && $recentRequests->count() > 0)
                <div class="overflow-x-auto">
                    <table class="eco-table">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Customer</th>
                                <th>Scheduled</th>
                                <th>Partner</th>
                                <th>Status</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @foreach($recentRequests as $req)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="font-bold text-slate-900">
                                        <a href="{{ route('admin.requests.show', $req) }}" class="text-brand-700 hover:underline">
                                            {{ $req->reference_no }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="font-semibold text-slate-800">{{ $req->user->name ?? 'Customer' }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $req->pickup_city }}</div>
                                    </td>
                                    <td>
                                        <div class="text-slate-700">{{ \Carbon\Carbon::parse($req->preferred_date)->format('M d') }}</div>
                                    </td>
                                    <td>
                                        @if($req->activeAssignment && $req->activeAssignment->partner)
                                            <span class="font-semibold text-slate-800">{{ $req->activeAssignment->partner->company_name }}</span>
                                        @else
                                            <a href="{{ route('admin.requests.show', $req) }}" class="text-[11px] font-bold text-amber-600 hover:underline">
                                                Assign Partner
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <x-badge :status="$req->current_status" />
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.requests.show', $req) }}" class="btn-secondary btn-sm text-[11px]">
                                            Inspect
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center text-xs text-slate-400">
                    No requests currently pending.
                </div>
            @endif
        </div>

        <!-- Pending Partner Verification Queue -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Verification Queue</h3>
                    <p class="text-[11px] text-slate-500">Partners awaiting license check</p>
                </div>
                <a href="{{ route('admin.verifications.index') }}" class="text-xs font-bold text-brand-700 hover:underline">
                    View ({{ $stats['pending_partners'] ?? 0 }})
                </a>
            </div>

            @if(isset($pendingPartners) && $pendingPartners->count() > 0)
                <div class="space-y-3">
                    @foreach($pendingPartners as $partner)
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 space-y-1.5 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h5 class="font-bold text-slate-900 min-w-0 break-words">{{ $partner->company_name }}</h5>
                                <span class="badge-warning badge text-[9px] flex-shrink-0">Pending</span>
                            </div>
                            <p class="text-slate-500 text-[11px]">Contact: {{ $partner->user->name ?? 'Rep' }} &bull; Reg: {{ $partner->registration_number ?? 'In review' }}</p>
                            <div class="pt-1 flex items-center space-x-2">
                                <form action="{{ route('admin.verifications.verify', $partner) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-primary btn-sm text-[10px] min-h-[36px]">Approve</button>
                                </form>
                                <a href="{{ route('admin.partners.show', $partner) }}" class="btn-outline btn-sm text-[10px] min-h-[36px]">Review Docs</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-xs text-slate-400 space-y-2">
                    <svg class="w-8 h-8 mx-auto text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="font-semibold text-slate-700">Verification Queue Clear</p>
                    <p class="text-[11px]">All collection partners are currently verified and active.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
