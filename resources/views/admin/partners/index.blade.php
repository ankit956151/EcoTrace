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
    />

    @include('admin.partials.partner-tabs')

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <h2 class="text-base font-bold text-slate-900 tracking-tight">Partner Directory</h2>
            <span class="badge-neutral badge text-[10px]">Total: {{ $partners->total() ?? $partners->count() }}</span>
        </div>

        @if(isset($partners) && $partners->count() > 0)
            <div data-ajax-region id="region-admin-partners">
                {{-- Mobile / Tablet Stacked Cards (< md) --}}
                <ul class="md:hidden divide-y divide-slate-100">
                    @foreach($partners as $p)
                        <li class="p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.partners.show', $p) }}" class="text-xs font-bold text-slate-900 hover:text-brand-700 hover:underline truncate">{{ $p->company_name }}</a>
                                    <x-badge :status="$p->verification_status" />
                                </div>
                                <p class="font-mono text-[11px] text-slate-600 truncate">{{ $p->registration_number ?? 'In review' }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ $p->user->name ?? 'Rep' }} &middot; {{ implode(', ', $p->service_areas ?? ['Mumbai']) }}</p>
                            </div>
                            <a href="{{ route('admin.partners.show', $p) }}"
                               title="Inspect partner {{ $p->company_name }}"
                               aria-label="Inspect partner {{ $p->company_name }}"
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
                            <th class="py-3 px-4">Partner &amp; Permit</th>
                            <th class="py-3 px-4">Contact Rep</th>
                            <th class="py-3 px-4">Territory</th>
                            <th class="py-3 px-4">Compliance</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($partners as $p)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('admin.partners.show', $p) }}" class="font-bold text-slate-900 hover:text-brand-700 hover:underline block">
                                        {{ $p->company_name }}
                                    </a>
                                    <span class="font-mono text-[11px] text-slate-500">{{ $p->registration_number ?? 'In review' }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800">{{ $p->user->name ?? 'Rep' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $p->user->email ?? '' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-700 font-medium">
                                    {{ implode(', ', $p->service_areas ?? ['Mumbai']) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <x-badge :status="$p->verification_status" />
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('admin.partners.show', $p) }}"
                                       title="Inspect partner {{ $p->company_name }}"
                                       aria-label="Inspect partner {{ $p->company_name }}"
                                       class="inline-flex w-9 h-9 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 hover:bg-emerald-50/50 items-center justify-center transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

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
