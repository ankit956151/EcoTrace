@extends('layouts.seller')

@section('page_title', 'Collection Partner Operations')

@section('content')
<div class="space-y-6">
    <!-- Partner Verification Alert -->
    @if($partnerProfile->verification_status === 'pending')
        <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-lg shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-semibold text-amber-800">Partner Documents Under Administrative Review</p>
                    <p class="text-xs text-amber-700 mt-0.5">Your partner organization account is currently undergoing authorization checks. You can view assignments once administrator approves your profile.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="card-stat">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Offered Pickups</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['pending_offers'] }}</p>
            <p class="text-xs text-slate-500 mt-2">Awaiting your acceptance</p>
        </div>
        <div class="card-stat">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Active Operations</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['active_pickups'] }}</p>
            <p class="text-xs text-slate-500 mt-2">Scheduled or in-transit</p>
        </div>
        <div class="card-stat">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Completed Pickups</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['completed_pickups'] }}</p>
            <p class="text-xs text-slate-500 mt-2">Full custody documented</p>
        </div>
    </div>

    <!-- Assigned Pickups Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Your Assigned Collection Requests</h3>
            <span class="text-xs text-slate-500">Authorized View Only</span>
        </div>

        @if($assignedRequests->isEmpty())
            <div class="text-center py-10 bg-slate-50 rounded-lg border border-dashed border-slate-300">
                <svg class="mx-auto h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <p class="mt-2 text-sm font-semibold text-slate-700">No active pickup assignments yet</p>
                <p class="text-xs text-slate-500 mt-1">When an administrator allocates an e-waste request in your coverage zone, it will appear here.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-3">Reference</th>
                            <th class="py-3 px-3">Pickup Address</th>
                            <th class="py-3 px-3">Slot</th>
                            <th class="py-3 px-3">Items</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($assignedRequests as $assignment)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $assignment->pickupRequest->reference_no }}</td>
                                <td class="py-3 px-3">{{ $assignment->pickupRequest->pickup_address }}, {{ $assignment->pickupRequest->pickup_city }}</td>
                                <td class="py-3 px-3">{{ $assignment->pickupRequest->preferred_date->format('d M') }} ({{ $assignment->pickupRequest->preferred_time_slot }})</td>
                                <td class="py-3 px-3">{{ $assignment->pickupRequest->items->sum('quantity') }} items</td>
                                <td class="py-3 px-3">
                                    <span class="badge-status bg-blue-100 text-blue-800">{{ ucfirst($assignment->status) }}</span>
                                </td>
                                <td class="py-3 px-3 space-x-1">
                                    @if($assignment->status === 'offered')
                                        <button class="px-2 py-1 bg-emerald-600 text-white rounded text-xs hover:bg-emerald-700 transition">Accept</button>
                                        <button class="px-2 py-1 bg-slate-200 text-slate-700 rounded text-xs hover:bg-slate-300 transition">Decline</button>
                                    @else
                                        <button class="px-2 py-1 bg-slate-800 text-white rounded text-xs hover:bg-slate-900 transition">Record Handover</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
