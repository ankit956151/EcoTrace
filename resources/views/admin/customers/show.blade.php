@extends('layouts.admin')

@section('title', 'Customer Details â€” ' . $customer->name)
@section('page_title', 'Customer Profile & Booking History')

@section('content')
<div class="space-y-6">
    <x-page-header
        :title="$customer->name"
        subtitle="Customer ID #{{ $customer->id }} &bull; Registered {{ $customer->created_at->format('M d, Y') }}"
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Customers' => route('admin.customers.index'),
            $customer->name => null
        ]"
    >
        <x-slot name="actions">
            <x-badge :status="$customer->status ?? 'active'" />
        </x-slot>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Contact Meta -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 text-xs">
            <h4 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Profile Details</h4>
            <div>
                <span class="text-slate-400 block text-[11px] uppercase font-bold">Email Address:</span>
                <p class="font-semibold text-slate-800 break-all">{{ $customer->email }}</p>
            </div>
            <div>
                <span class="text-slate-400 block text-[11px] uppercase font-bold">Phone:</span>
                <p class="font-semibold text-slate-800">{{ $customer->phone ?? 'Not provided' }}</p>
            </div>
            <div>
                <span class="text-slate-400 block text-[11px] uppercase font-bold">Default Address:</span>
                <p class="text-slate-700">{{ $customer->address ?? 'Not provided' }}</p>
                <p class="text-slate-500">{{ $customer->city ?? 'Mumbai' }} ({{ $customer->postal_code ?? '' }})</p>
            </div>
        </div>

        <!-- Requests by this Customer -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <h4 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Collection Requests by Customer</h4>
            <div class="overflow-x-auto">
                <table class="eco-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Pickup Date</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @if($customer->pickupRequests && $customer->pickupRequests->count() > 0)
                            @foreach($customer->pickupRequests as $req)
                                <tr>
                                    <td class="font-bold text-slate-900">{{ $req->reference_no }}</td>
                                    <td>{{ \Carbon\Carbon::parse($req->preferred_date)->format('M d, Y') }}</td>
                                    <td>{{ $req->items?->count() ?? 0 }} items</td>
                                    <td><x-badge :status="$req->current_status" /></td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.requests.show', $req) }}" class="btn-secondary btn-sm text-[11px]">Inspect</a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="text-center text-slate-400 py-4">No collection requests created by this customer.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
