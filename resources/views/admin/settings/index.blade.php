@extends('layouts.admin')

@section('title', 'System Settings — EcoTrace Admin')
@section('page_title', 'System Settings & Operational Configurations')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="System Settings & Master Configurations"
        subtitle="Configure e-waste categories, hazard ratings, partner service levels, and system parameters."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Settings' => null
        ]"
    />

    <!-- 2-Column Responsive Workspace Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column: E-Waste Item Categories Configuration -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">E-Waste Item Categories</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Statutory classification available to customers and recyclers during intake booking.</p>
                </div>
                <span class="badge-success badge text-[10px]">{{ count($categories ?? []) }} Active</span>
            </div>

            <div class="space-y-3">
                @forelse($categories as $cat)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-slate-50 transition flex items-start justify-between gap-3 text-xs">
                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900">{{ $cat->name }}</span>
                                <span class="font-mono text-[10px] text-slate-500">({{ $cat->code }})</span>
                                <span class="badge {{ $cat->hazardous_level === 'high' ? 'badge-danger' : ($cat->hazardous_level === 'medium' ? 'badge-warning' : 'badge-neutral') }} text-[9px]">
                                    {{ ucfirst($cat->hazardous_level ?? 'low') }} Hazard
                                </span>
                            </div>
                            <p class="text-slate-500 text-[11px] leading-relaxed">{{ $cat->description }}</p>
                        </div>
                        <span class="badge-success badge text-[9px] flex-shrink-0 ml-3">Active</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-6 text-center">No e-waste categories configured yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Right Column: Operational SLAs & Logistics Parameters -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-900">Operational SLAs</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Enforced turnaround windows across field logistics.</p>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/60">
                        <span class="text-slate-500 uppercase font-bold text-[10px] block">Partner Dispatch SLA</span>
                        <span class="font-bold text-slate-900 text-sm">24 Hours from booking</span>
                        <p class="text-slate-500 text-[11px] mt-0.5">Maximum window for assigned fleet to accept dispatch</p>
                    </div>

                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/60">
                        <span class="text-slate-500 uppercase font-bold text-[10px] block">Booking Horizon</span>
                        <span class="font-bold text-slate-900 text-sm">14 Calendar Days</span>
                        <p class="text-slate-500 text-[11px] mt-0.5">Advance doorstep appointment reservation limit</p>
                    </div>

                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/60">
                        <span class="text-slate-500 uppercase font-bold text-[10px] block">Audit Record Retention</span>
                        <span class="font-bold text-slate-900 text-sm">7 Years (Statutory)</span>
                        <p class="text-slate-500 text-[11px] mt-0.5">Immutable chain-of-custody archive for CPCB audits</p>
                    </div>
                </div>
            </div>

            <!-- Platform Environment -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 text-xs space-y-3">
                <h4 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Environment Status</h4>
                <div class="flex items-center justify-between text-slate-600">
                    <span>Application Engine:</span>
                    <span class="font-mono font-semibold text-slate-900">Laravel v{{ app()->version() }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span>PHP Environment:</span>
                    <span class="font-mono font-semibold text-slate-900">PHP {{ phpversion() }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span>UI Architecture:</span>
                    <span class="font-semibold text-emerald-800">Tailwind Standalone CLI</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
