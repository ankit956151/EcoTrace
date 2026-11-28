@extends('layouts.admin')

@section('title', 'Reports & Analytics — EcoTrace Admin')
@section('page_title', 'Regulatory Analytics, Compliance Audits & KPI Reporting')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Regulatory Reports & Operational Analytics"
        subtitle="Live metrics, statutory CPCB compliance audits, and CSV export streaming directly from database records."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Reports' => null
        ]"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.reports.export-csv') }}" class="btn-primary btn-sm flex items-center space-x-1.5 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Export Audit CSV</span>
            </a>
        </x-slot>
    </x-page-header>

    <!-- Real DB Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <x-stat-card
            title="Total Requests"
            value="{{ number_format($metrics['total_requests'] ?? 0) }}"
            subtitle="{{ $metrics['completed_collections'] ?? 0 }} Completed"
            icon='<svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>'
        />
        <x-stat-card
            title="Pending Review"
            value="{{ number_format($metrics['pending_requests'] ?? 0) }}"
            subtitle="Needs action"
            icon='<svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
        />
        <x-stat-card
            title="In Logistics Cycle"
            value="{{ number_format($metrics['scheduled_collections'] ?? 0) }}"
            subtitle="Assigned & in-transit"
            icon='<svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>'
        />
        <x-stat-card
            title="Total Items Processed"
            value="{{ number_format($metrics['items_collected_count'] ?? 0) }}"
            subtitle="~{{ number_format($metrics['total_weight_kg'] ?? 0, 1) }} kg diverted"
            icon='<svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>'
        />
    </div>

    <!-- Category Distribution & Compliance Packs -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Category Breakdown -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 flex items-center justify-between">
                <span>E-Waste Streams Breakdown (Live Registry)</span>
                <span class="text-xs font-normal text-slate-500">{{ count($categoriesBreakdown ?? []) }} Categories</span>
            </h3>

            <div class="divide-y divide-slate-100">
                @forelse(($categoriesBreakdown ?? []) as $category)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="space-y-0.5">
                            <span class="font-bold text-slate-800">{{ $category->name }}</span>
                            <p class="text-slate-400 text-[11px]">{{ $category->code }} &bull; Hazard: {{ ucwords(str_replace('_', ' ', $category->hazardous_level ?? 'Normal')) }}</p>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-slate-900">{{ number_format($category->items_count ?? 0) }} items</span>
                            <p class="text-slate-400 text-[10px]">registered</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">No category data recorded yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Compliance Statutory Packs -->
        <div class="space-y-4">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">CPCB Form-2 Return</h4>
                    <span class="badge badge-success text-[10px]">Statutory</span>
                </div>
                <p class="text-xs text-slate-500">Official annual submission template complying with E-Waste Management Rules 2022.</p>
                <div class="pt-2">
                    <a href="{{ route('admin.reports.export-csv') }}" class="btn-outline-brand btn-sm w-full text-center block">
                        Download CPCB Audit Data
                    </a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">EPR Credit Ledger</h4>
                    <span class="badge badge-info text-[10px]">Audited</span>
                </div>
                <p class="text-xs text-slate-500">Verified producer responsibility transaction ledger for corporate electronics importers.</p>
                <div class="pt-2">
                    <a href="{{ route('admin.reports.export-csv') }}" class="btn-outline-brand btn-sm w-full text-center block">
                        Download EPR Ledger CSV
                    </a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">TSDF Manifests</h4>
                    <span class="badge badge-warning text-[10px]">Disposal</span>
                </div>
                <p class="text-xs text-slate-500">Manifest chain verifying safe neutralization and TSDF landfill disposal records.</p>
                <div class="pt-2">
                    <a href="{{ route('admin.reports.export-csv') }}" class="btn-outline-brand btn-sm w-full text-center block">
                        Download Manifest Log
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
