@extends('layouts.admin')

@section('title', 'Reports & Analytics — EcoTrace Admin')
@section('page_title', 'Regulatory Analytics, Compliance Audits & KPI Reporting')

@section('content')
@php
    $totalReq = (int) ($metrics['total_requests'] ?? 0);
    $completedReq = (int) ($metrics['completed_collections'] ?? 0);
    $scheduledReq = (int) ($metrics['scheduled_collections'] ?? 0);
    $pendingReq = (int) ($metrics['pending_requests'] ?? 0);
    $cancelledReq = (int) ($metrics['cancelled_requests'] ?? 0);

    $donutTotal = max(1, $completedReq + $scheduledReq + $pendingReq + $cancelledReq);
    $completionRate = $totalReq > 0 ? (int) round(($completedReq / $totalReq) * 100) : 0;

    $circumference = 2 * pi() * 42; // r = 42 -> ~263.89
    $segments = [
        ['label' => 'Completed', 'count' => $completedReq, 'color' => '#15803D', 'dot' => 'bg-brand-700'],
        ['label' => 'In Logistics', 'count' => $scheduledReq, 'color' => '#0EA5E9', 'dot' => 'bg-sky-500'],
        ['label' => 'Pending Review', 'count' => $pendingReq, 'color' => '#F59E0B', 'dot' => 'bg-amber-500'],
        ['label' => 'Cancelled', 'count' => $cancelledReq, 'color' => '#94A3B8', 'dot' => 'bg-slate-400'],
    ];

    $categoriesList = collect($categoriesBreakdown ?? []);
    $maxCatItems = max(1, (int) $categoriesList->max('items_count'));
    $totalCatItems = max(1, (int) $categoriesList->sum('items_count'));
@endphp

<div class="space-y-6">
    <x-page-header
        title="Regulatory Reports & Operational Analytics"
        subtitle="Live metrics, statutory CPCB compliance audits, and CSV export streaming directly from database records."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Reports' => null
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.reports.export-csv') }}" class="btn-primary btn-sm rounded-full px-5 inline-flex items-center gap-2 shadow-xs">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Export Audit CSV</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    {{-- Real DB Metrics --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card
            title="Total Requests"
            value="{{ number_format($totalReq) }}"
            subtitle="{{ $completedReq }} Completed"
            icon='<svg class="w-5 h-5 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>'
        />
        <x-stat-card
            title="Pending Review"
            value="{{ number_format($pendingReq) }}"
            subtitle="Needs action"
            icon='<svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
        />
        <x-stat-card
            title="In Logistics Cycle"
            value="{{ number_format($scheduledReq) }}"
            subtitle="Assigned & in-transit"
            icon='<svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>'
        />
        <x-stat-card
            title="Total Items Processed"
            value="{{ number_format($metrics['items_collected_count'] ?? 0) }}"
            subtitle="~{{ number_format($metrics['total_weight_kg'] ?? 0, 1) }} kg diverted"
            icon='<svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>'
        />
    </div>

    {{-- Animated Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left (5 cols): Request Lifecycle Donut Chart --}}
        <section class="lg:col-span-5 bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900 tracking-tight">Request Lifecycle Mix</h2>
                <p class="text-xs text-slate-500 mt-0.5">Distribution across completion and dispatch states</p>
            </div>

            <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row items-center gap-6 py-2">
                <div class="relative w-40 h-40 shrink-0 chart-ring-segment">
                    <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90" role="img" aria-label="Request lifecycle distribution donut chart">
                        <circle cx="50" cy="50" r="42" fill="none" stroke="#F1F5F9" stroke-width="12" />
                        @php $offset = 0; @endphp
                        @foreach($segments as $seg)
                            @if($seg['count'] > 0)
                                @php
                                    $segLen = ($seg['count'] / $donutTotal) * $circumference;
                                @endphp
                                <circle cx="50" cy="50" r="42"
                                        fill="none"
                                        stroke="{{ $seg['color'] }}"
                                        stroke-width="12"
                                        stroke-dasharray="{{ number_format($segLen, 2, '.', '') }} {{ number_format($circumference, 2, '.', '') }}"
                                        stroke-dashoffset="{{ number_format(-$offset, 2, '.', '') }}" />
                                @php $offset += $segLen; @endphp
                            @endif
                        @endforeach
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-2xl font-extrabold font-heading text-slate-900 tabular-nums">{{ $completionRate }}%</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Completed</span>
                    </div>
                </div>

                <dl class="grid grid-cols-2 sm:grid-cols-1 gap-3 flex-1 w-full text-xs">
                    @foreach($segments as $seg)
                        <div class="flex items-center justify-between gap-3">
                            <dt class="flex items-center gap-2 text-slate-600 font-medium">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $seg['dot'] }}" aria-hidden="true"></span>
                                <span>{{ $seg['label'] }}</span>
                            </dt>
                            <dd class="font-bold text-slate-900 tabular-nums">{{ number_format($seg['count']) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        {{-- Right (7 cols): Animated E-Waste Streams Breakdown --}}
        <section class="lg:col-span-7 bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900 tracking-tight">E-Waste Streams Breakdown</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Live item volume by regulatory category</p>
                </div>
                <span class="badge-neutral badge text-[10px] shrink-0">{{ $categoriesList->count() }} Categories</span>
            </div>

            @if($categoriesList->isNotEmpty())
                <div class="space-y-4 pt-1">
                    @foreach($categoriesList as $idx => $category)
                        @php
                            $count = (int) ($category->items_count ?? 0);
                            $barPct = $count > 0 ? max(4, (int) round(($count / $maxCatItems) * 100)) : 0;
                            $sharePct = (int) round(($count / $totalCatItems) * 100);
                            $hazard = strtolower((string) ($category->hazardous_level ?? 'normal'));
                            $barColor = match($hazard) {
                                'high', 'critical' => 'bg-rose-500',
                                'moderate', 'medium' => 'bg-amber-500',
                                default => 'bg-brand-600',
                            };
                        @endphp
                        <div class="space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0 flex items-center gap-2">
                                    <span class="font-bold text-slate-800 truncate">{{ $category->name }}</span>
                                    <span class="font-mono text-[10px] text-slate-500 shrink-0">{{ $category->code }}</span>
                                </div>
                                <div class="shrink-0 text-right tabular-nums">
                                    <span class="font-bold text-slate-900">{{ number_format($count) }}</span>
                                    <span class="text-slate-500">({{ $sharePct }}%)</span>
                                </div>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full chart-bar-x {{ $barColor }}" style="width: {{ $barPct }}%; --bar-delay: {{ $idx * 60 }}ms;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 py-8 text-center">No category data recorded yet.</p>
            @endif
        </section>
    </div>

    {{-- Compliance Statutory Packs (Balanced 3-Column Row) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
        <section class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold text-slate-900">CPCB Form-2 Return</h3>
                    <span class="badge badge-success text-[10px]">Statutory</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">Annual submission template complying with E-Waste Management Rules 2022.</p>
            </div>
            <a href="{{ route('admin.reports.export-csv') }}" class="btn-outline-brand btn-sm rounded-full w-full justify-center">
                Download CPCB Audit Data
            </a>
        </section>

        <section class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold text-slate-900">EPR Credit Ledger</h3>
                    <span class="badge badge-info text-[10px]">Audited</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">Verified producer responsibility transaction ledger for electronics importers.</p>
            </div>
            <a href="{{ route('admin.reports.export-csv') }}" class="btn-outline-brand btn-sm rounded-full w-full justify-center">
                Download EPR Ledger CSV
            </a>
        </section>

        <section class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold text-slate-900">TSDF Manifests</h3>
                    <span class="badge badge-warning text-[10px]">Disposal</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">Manifest chain verifying safe neutralization and TSDF disposal records.</p>
            </div>
            <a href="{{ route('admin.reports.export-csv') }}" class="btn-outline-brand btn-sm rounded-full w-full justify-center">
                Download Manifest Log
            </a>
        </section>
    </div>
</div>
@endsection
