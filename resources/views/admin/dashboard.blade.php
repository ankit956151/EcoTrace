@extends('layouts.admin')

@section('page_title', 'Administrative Overview')

@section('content')
<div class="space-y-6">
    <!-- Top KPI Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Users -->
        <div class="card-stat">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Users</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_users'] }}</p>
                </div>
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3"><span class="text-emerald-600 font-semibold">Active</span> across all roles</p>
        </div>

        <!-- Collection Partners -->
        <div class="card-stat">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Partners</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_partners'] }}</p>
                </div>
                <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3"><span class="text-amber-600 font-semibold">{{ $stats['pending_partners'] }}</span> verification pending</p>
        </div>

        <!-- Pickup Requests -->
        <div class="card-stat">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pickup Requests</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_requests'] }}</p>
                </div>
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3"><span class="text-emerald-600 font-semibold">{{ $stats['pending_requests'] }}</span> awaiting assignment</p>
        </div>

        <!-- Completed Recycle Cycles -->
        <div class="card-stat">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Completed</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['completed_requests'] }}</p>
                </div>
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3">Full chain-of-custody recorded</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Requests Section -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900">Recent E-Waste Pickup Requests</h3>
                <span class="text-xs font-medium text-slate-500">Auto-synced</span>
            </div>

            @if($recentRequests->isEmpty())
                <div class="text-center py-8 text-slate-400 text-sm">
                    No pickup requests recorded yet.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-3">Reference</th>
                                <th class="py-3 px-3">Generator</th>
                                <th class="py-3 px-3">Items</th>
                                <th class="py-3 px-3">City</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach($recentRequests as $req)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3 px-3 font-semibold text-slate-900">{{ $req->reference_no }}</td>
                                    <td class="py-3 px-3">{{ $req->user->name }}</td>
                                    <td class="py-3 px-3">{{ $req->items->sum('quantity') }} pcs</td>
                                    <td class="py-3 px-3">{{ $req->pickup_city }}</td>
                                    <td class="py-3 px-3">
                                        @php
                                            $statusColors = [
                                                'submitted' => 'bg-amber-100 text-amber-800',
                                                'under_review' => 'bg-blue-100 text-blue-800',
                                                'assigned' => 'bg-indigo-100 text-indigo-800',
                                                'completed' => 'bg-emerald-100 text-emerald-800',
                                            ];
                                        @endphp
                                        <span class="badge-status {{ $statusColors[$req->current_status] ?? 'bg-slate-100 text-slate-800' }}">
                                            {{ ucfirst(str_replace('_', ' ', $req->current_status)) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-400">{{ $req->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Pending Partner Review Queue -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-base font-bold text-slate-900 mb-4">Partner Verification Queue</h3>
            @if($pendingPartners->isEmpty())
                <div class="text-center py-8 text-slate-400 text-xs">
                    No partner approvals pending at this time.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($pendingPartners as $partner)
                        <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">{{ $partner->company_name }}</h4>
                                <p class="text-xs text-slate-500">{{ $partner->user->email }}</p>
                                <span class="badge-status bg-amber-100 text-amber-700 mt-1">Pending Review</span>
                            </div>
                            <span class="text-xs text-slate-400">{{ $partner->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
