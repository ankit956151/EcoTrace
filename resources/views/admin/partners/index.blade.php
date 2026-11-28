@extends('layouts.admin')

@section('title', 'Collection Partners — EcoTrace Admin')
@section('page_title', 'Collection Partner Organizations')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Collection Partner Fleet & Recyclers"
        subtitle="Manage licensed e-waste aggregators, logistics fleets, and authorized dismantling partners."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Partners' => null
        ]"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.verifications.index') }}" class="btn-primary btn-sm flex items-center space-x-1.5 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <span>Verification Queue</span>
            </a>
        </x-slot>
    </x-page-header>

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Partner Directory</h3>
            <span class="badge-neutral badge text-[10px]">Total: {{ $partners->total() ?? $partners->count() }}</span>
        </div>

        @if(isset($partners) && $partners->count() > 0)
            <div data-ajax-region id="region-admin-partners">
            <div class="overflow-x-auto">
                <table class="eco-table">
                    <thead>
                        <tr>
                            <th>Company / Partner Name</th>
                            <th>Registration / Permit No</th>
                            <th>Contact Rep</th>
                            <th>Territory</th>
                            <th>Compliance</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($partners as $p)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="font-bold text-slate-900">
                                    <a href="{{ route('admin.partners.show', $p) }}" class="text-brand-700 hover:underline">
                                        {{ $p->company_name }}
                                    </a>
                                </td>
                                <td class="text-slate-600 font-mono">{{ $p->registration_number ?? 'In review' }}</td>
                                <td>
                                    <div class="font-semibold text-slate-800">{{ $p->user->name ?? 'Rep' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $p->user->email ?? '' }}</div>
                                </td>
                                <td>
                                    <span class="text-slate-700 font-medium">{{ implode(', ', $p->service_areas ?? ['Mumbai']) }}</span>
                                </td>
                                <td>
                                    <x-badge :status="$p->verification_status" />
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.partners.show', $p) }}" class="btn-secondary btn-sm text-[11px]">
                                        Inspect Partner
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(method_exists($partners, 'links'))
                <div class="p-4 border-t border-slate-100">
                    {{ $partners->links() }}
                </div>
            @endif
            </div>
        @else
            <x-empty-state
                title="No collection partners registered"
                message="Registered collection partners will be cataloged here."
            />
        @endif
    </div>
</div>
@endsection
