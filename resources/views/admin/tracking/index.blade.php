@extends('layouts.admin')

@section('title', 'Collection Tracking — EcoTrace Admin')
@section('page_title', 'Collection Tracking & Chain-of-Custody')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Collection Tracking & Custody Handover"
        subtitle="End-to-end auditability: driver dispatch, doorstep weighment, and dismantling facility receiving logs."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Requests' => route('admin.requests.index'),
            'Tracking' => null
        ]"
    />

    @include('admin.partials.operations-tabs')

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card
            title="Active Pickups"
            :value="$activeAssignments->count()"
            subtitle="Accepted, in transit or collected"
            icon='<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>'
        />
        <x-stat-card
            title="Recent Custody Events"
            :value="$events->count()"
            subtitle="Latest recorded field activity"
            icon='<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
        />
        <x-stat-card
            title="In Transit Now"
            :value="$activeAssignments->where('status', 'in_transit')->count()"
            subtitle="Vehicles currently on route"
            icon='<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>'
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Active assignments -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-900">Active Dispatches</h3>
                <span class="badge-info badge text-[10px]">{{ $activeAssignments->count() }} open</span>
            </div>
            <div class="p-4 sm:p-6">
                @if($activeAssignments->isNotEmpty())
                    <div class="space-y-3 text-xs">
                        @foreach($activeAssignments as $assignment)
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 break-words">
                                        {{ $assignment->pickupRequest?->reference_no ?? 'Request' }} &bull; {{ $assignment->partner?->company_name ?? 'Partner' }}
                                    </p>
                                    <p class="text-slate-500 text-[11px] mt-0.5">
                                        {{ $assignment->pickupRequest?->pickup_city ?? '—' }} &bull; {{ str_replace('_', ' ', ucfirst($assignment->status)) }}
                                    </p>
                                </div>
                                <a href="{{ route('admin.requests.show', $assignment->pickupRequest) }}" class="btn-outline btn-sm text-[11px] min-h-[36px] self-start sm:self-center flex-shrink-0">View Job</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state
                        title="No active dispatches"
                        message="Assigned pickups that partners are executing will appear here."
                    />
                @endif
            </div>
        </div>

        <!-- Recent custody events -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-900">Recent Custody Handover Events</h3>
                <span class="badge-neutral badge text-[10px]">Latest {{ $events->count() }}</span>
            </div>
            <div class="p-4 sm:p-6">
                @if($events->isNotEmpty())
                    <div class="space-y-3 text-xs">
                        @foreach($events as $event)
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="flex items-start space-x-3 min-w-0">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-100 text-brand-700 flex items-center justify-center flex-shrink-0">
                                        <x-icon name="truck" class="w-4 h-4 text-brand-700" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 break-words">
                                            {{ $event->pickupRequest?->reference_no ?? 'Request' }} &bull; {{ str_replace('_', ' ', ucfirst($event->event_type)) }}
                                        </p>
                                        <p class="text-slate-500 text-[11px] mt-0.5">
                                            {{ $event->actor?->name ?? 'System' }} &bull; {{ $event->event_time?->format('M d, Y H:i') }}
                                            @if($event->actual_weight_kg)
                                                &bull; {{ number_format($event->actual_weight_kg, 2) }} kg
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                @if($event->customer_acknowledgement)
                                    <span class="badge-success badge text-[10px] self-start sm:self-center flex-shrink-0">Acknowledged</span>
                                @else
                                    <span class="badge-neutral badge text-[10px] self-start sm:self-center flex-shrink-0">Logged</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state
                        title="No custody events yet"
                        message="Pickup and handover events recorded by partners will appear here."
                    />
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
