@extends('layouts.admin')

@section('title', 'Assignments Management — EcoTrace Admin')
@section('page_title', 'Partner Logistics & Dispatch Allocation')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Field Partner Assignments"
        subtitle="Supervise collection dispatch offers, partner acceptances, and fulfillment efficiency."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Assignments' => null
        ]"
    />

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Active & Historical Dispatch Allocations</h3>
            <span class="badge-neutral badge text-[10px]">Total: {{ $assignments->total() ?? $assignments->count() }}</span>
        </div>

        @if(isset($assignments) && $assignments->count() > 0)
            <div data-ajax-region id="region-admin-assignments">
            <div class="overflow-x-auto">
                <table class="eco-table">
                    <thead>
                        <tr>
                            <th>Request Ref</th>
                            <th>Partner Organization</th>
                            <th>Customer & City</th>
                            <th>Pickup Date</th>
                            <th>Dispatch Status</th>
                            <th>Assigned At</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($assignments as $asg)
                            @php $req = $asg->pickupRequest; @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="font-bold text-slate-900">
                                    <a href="{{ $req ? route('admin.requests.show', $req) : '#' }}" class="text-brand-700 hover:underline">
                                        {{ $req->reference_no ?? 'REQ' }}
                                    </a>
                                </td>
                                <td>
                                    <span class="font-semibold text-slate-900">{{ $asg->partner->company_name ?? 'Partner' }}</span>
                                </td>
                                <td>
                                    <div class="text-slate-800 font-medium">{{ $req->user->name ?? 'Customer' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $req->pickup_city ?? 'Mumbai' }}</div>
                                </td>
                                <td>
                                    <span class="text-slate-700">{{ $req->preferred_date ? \Carbon\Carbon::parse($req->preferred_date)->format('M d, Y') : 'N/A' }}</span>
                                </td>
                                <td>
                                    <x-badge :status="$asg->status" />
                                </td>
                                <td class="text-slate-500">{{ $asg->created_at->format('M d, H:i') }}</td>
                                <td class="text-right">
                                    <a href="{{ $req ? route('admin.requests.show', $req) : '#' }}" class="btn-secondary btn-sm text-[11px]">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(method_exists($assignments, 'links'))
                <div class="p-4 border-t border-slate-100">
                    {{ $assignments->links() }}
                </div>
            @endif
            </div>
        @else
            <x-empty-state
                title="No dispatch records found"
                message="Partner assignment records will populate here as collection jobs are allocated."
            />
        @endif
    </div>
</div>
@endsection
