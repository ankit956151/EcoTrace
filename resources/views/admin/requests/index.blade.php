@extends('layouts.admin')

@section('title', 'E-Waste Requests — EcoTrace Admin')
@section('page_title', 'Master E-Waste Collection Registry')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="All E-Waste Collection Requests"
        subtitle="Master log of all electronic equipment registered across households, corporations, and institutions."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Requests' => null
        ]"
    />

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <!-- Filter Toolbar -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-bold text-slate-700">Filter By Status:</span>
                <a href="{{ route('admin.requests.index') }}" class="px-2.5 min-h-[36px] inline-flex items-center rounded-lg {{ !request('status') ? 'bg-brand-700 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">All</a>
                <a href="{{ route('admin.requests.index', ['status' => 'submitted']) }}" class="px-2.5 min-h-[36px] inline-flex items-center rounded-lg {{ request('status') === 'submitted' ? 'bg-brand-700 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Submitted</a>
                <a href="{{ route('admin.requests.index', ['status' => 'assigned']) }}" class="px-2.5 min-h-[36px] inline-flex items-center rounded-lg {{ request('status') === 'assigned' ? 'bg-brand-700 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Assigned</a>
                <a href="{{ route('admin.requests.index', ['status' => 'completed']) }}" class="px-2.5 min-h-[36px] inline-flex items-center rounded-lg {{ request('status') === 'completed' ? 'bg-brand-700 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Completed</a>
            </div>
            <span class="badge-neutral badge text-[10px]">Total: {{ $requests->total() ?? $requests->count() }}</span>
        </div>

        @if(isset($requests) && $requests->count() > 0)
            <div data-ajax-region id="region-admin-requests">
            <div class="overflow-x-auto">
                <table class="eco-table">
                    <thead>
                        <tr>
                            <th>Reference No</th>
                            <th>Customer Name</th>
                            <th>Pickup Date</th>
                            <th>Location</th>
                            <th>Item Count</th>
                            <th>Assigned Partner</th>
                            <th>Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($requests as $req)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="font-bold text-slate-900">
                                    <a href="{{ route('admin.requests.show', $req) }}" class="text-brand-700 hover:underline">
                                        {{ $req->reference_no }}
                                    </a>
                                </td>
                                <td>
                                    <div class="font-semibold text-slate-800">{{ $req->user->name ?? 'Customer' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $req->user->phone ?? 'No phone' }}</div>
                                </td>
                                <td>
                                    <div class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($req->preferred_date)->format('M d, Y') }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $req->preferred_time_slot }}</div>
                                </td>
                                <td class="text-slate-600">
                                    {{ $req->pickup_city }} ({{ $req->pickup_postal_code }})
                                </td>
                                <td class="font-bold text-slate-800">
                                    {{ $req->items?->count() ?? 0 }} items
                                </td>
                                <td>
                                    @if($req->activeAssignment && $req->activeAssignment->partner)
                                        <span class="font-semibold text-slate-800">{{ $req->activeAssignment->partner->company_name }}</span>
                                    @else
                                        <span class="text-amber-600 font-semibold text-[11px]">&bull; Unassigned</span>
                                    @endif
                                </td>
                                <td>
                                    <x-badge :status="$req->current_status" />
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.requests.show', $req) }}" class="btn-primary btn-sm text-[11px]">
                                        Inspect / Assign &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(method_exists($requests, 'links'))
                <div class="p-4 border-t border-slate-100">
                    {{ $requests->links() }}
                </div>
            @endif
            </div>
        @else
            <x-empty-state
                title="No collection requests found"
                message="No collection requests matched the search or status filter."
            />
        @endif
    </div>
</div>
@endsection
