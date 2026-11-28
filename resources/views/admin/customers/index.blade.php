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

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Customer Records</h3>
            <span class="badge-neutral badge text-[10px]">Total: {{ $customers->total() ?? $customers->count() }}</span>
        </div>

        @if(isset($customers) && $customers->count() > 0)
            <div data-ajax-region id="region-admin-customers">
            <div class="overflow-x-auto">
                <table class="eco-table">
                    <thead>
                        <tr>
                            <th>Name / Contact</th>
                            <th>Email Address</th>
                            <th>Phone</th>
                            <th>City / Postal</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($customers as $cust)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="font-bold text-slate-900">
                                    <a href="{{ route('admin.customers.show', $cust) }}" class="text-brand-700 hover:underline">
                                        {{ $cust->name }}
                                    </a>
                                </td>
                                <td class="text-slate-600">{{ $cust->email }}</td>
                                <td class="text-slate-700 font-medium">{{ $cust->phone ?? 'N/A' }}</td>
                                 <td class="text-slate-600">{{ $cust->city ?? 'Not provided' }}@if($cust->postal_code) ({{ $cust->postal_code }})@endif</td>
                                <td>
                                    <x-badge :status="$cust->status ?? 'active'" />
                                </td>
                                <td class="text-slate-400">{{ $cust->created_at->format('M d, Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.customers.show', $cust) }}" class="btn-secondary btn-sm text-[11px]">
                                        View Dossier
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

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
