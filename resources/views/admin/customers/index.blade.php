@extends('layouts.admin')

@section('title', 'Manage Customers — EcoTrace Admin')
@section('page_title', 'Customer Directory & Accounts')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Registered E-Waste Customers / Generators"
        subtitle="Manage residential households, commercial businesses, and institutional accounts."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Customers' => null
        ]"
    />

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <h2 class="text-base font-bold text-slate-900 tracking-tight">Customer Records</h2>
            <span class="badge-neutral badge text-[10px]">Total: {{ $customers->total() ?? $customers->count() }}</span>
        </div>

        @if(isset($customers) && $customers->count() > 0)
            <div data-ajax-region id="region-admin-customers">
                {{-- Mobile / Tablet Stacked Cards (< md) --}}
                <ul class="md:hidden divide-y divide-slate-100">
                    @foreach($customers as $cust)
                        <li class="p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.customers.show', $cust) }}" class="text-xs font-bold text-brand-800 hover:underline truncate">{{ $cust->name }}</a>
                                    <x-badge :status="$cust->status ?? 'active'" />
                                </div>
                                <p class="text-xs text-slate-600 truncate">{{ $cust->email }}</p>
                                <p class="text-[11px] text-slate-500 truncate">
                                    {{ $cust->phone ?? 'N/A' }} &middot; {{ $cust->city ?? 'Not provided' }} &middot; Joined {{ $cust->created_at->format('M d, Y') }}
                                </p>
                            </div>
                            <a href="{{ route('admin.customers.show', $cust) }}"
                               title="View customer {{ $cust->name }}"
                               aria-label="View customer {{ $cust->name }}"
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
                            <th class="py-3 px-4">Customer</th>
                            <th class="py-3 px-4">Contact</th>
                            <th class="py-3 px-4">Location</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($customers as $cust)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('admin.customers.show', $cust) }}" class="font-bold text-brand-800 hover:underline block">
                                        {{ $cust->name }}
                                    </a>
                                    <span class="text-[11px] text-slate-500">Joined {{ $cust->created_at->format('M d, Y') }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="text-slate-800 font-medium">{{ $cust->email }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $cust->phone ?? 'N/A' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $cust->city ?? 'Not provided' }}@if($cust->postal_code) ({{ $cust->postal_code }})@endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <x-badge :status="$cust->status ?? 'active'" />
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('admin.customers.show', $cust) }}"
                                       title="View customer {{ $cust->name }}"
                                       aria-label="View customer {{ $cust->name }}"
                                       class="inline-flex w-9 h-9 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 hover:bg-emerald-50/50 items-center justify-center transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if(method_exists($customers, 'links'))
                    <div class="p-4 border-t border-slate-100">
                        {{ $customers->links() }}
                    </div>
                @endif
            </div>
        @else
            <x-empty-state
                title="No customers registered"
                message="Registered customer accounts will appear here."
            />
        @endif
    </div>
</div>
@endsection
