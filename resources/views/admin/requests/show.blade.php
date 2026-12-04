@extends('layouts.admin')

@section('title', 'Request Dossier — ' . $request->reference_no)
@section('page_title', 'E-Waste Request Dossier & Logistics Allocation')

@section('content')
<div class="space-y-6 min-w-0">
    <x-page-header
        :title="'Dossier: ' . $request->reference_no"
        subtitle="Logged on {{ $request->created_at->format('M d, Y h:i A') }}"
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Requests' => route('admin.requests.index'),
            $request->reference_no => null
        ]"
    >
        <x-slot name="actions">
            <div class="flex flex-wrap items-center gap-2">
                @if($request->current_status === 'submitted')
                    <form action="{{ route('admin.requests.approve', $request) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary btn-sm">&check; Approve</button>
                    </form>
                @endif
                @if(in_array($request->current_status, ['submitted', 'under_review'], true))
                    <form action="{{ route('admin.requests.reject', $request) }}" method="POST" onsubmit="return confirm('Reject this collection request?')">
                        @csrf
                        <button type="submit" class="btn-danger btn-sm">&times; Reject</button>
                    </form>
                @endif
                <x-badge :status="$request->current_status" class="text-xs" />
            </div>
        </x-slot>
    </x-page-header>

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
            <p class="font-bold">Please fix the following:</p>
            <ul class="list-disc list-inside mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Partner Assignment / Dispatch Box -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm min-w-0">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800 mb-3">Partner Dispatch Allocation</h3>

        @if($request->activeAssignment && $request->activeAssignment->partner)
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-brand-900 text-sm break-words">Assigned To: {{ $request->activeAssignment->partner->company_name }}</span>
                        <x-badge :status="$request->activeAssignment->status" />
                    </div>
                    <p class="text-slate-600 mt-1 break-words">Dispatched on {{ $request->activeAssignment->created_at->format('M d, Y') }} &bull; Regional Lead: {{ $request->activeAssignment->partner->user->name ?? 'Representative' }}</p>
                </div>
                <div class="sm:text-right shrink-0">
                    <span class="text-[11px] text-slate-500 block">Need re-dispatch?</span>
                    <button type="button" onclick="document.getElementById('reassign-form-box').classList.toggle('hidden')" class="btn-outline btn-sm text-[11px] mt-1 w-full sm:w-auto">
                        Change Assigned Partner
                    </button>
                </div>
            </div>
        @else
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 mb-4">
                <strong>Attention:</strong> This collection request has not been assigned to a field collection partner yet. Select an authorized partner below to initiate dispatch.
            </div>
        @endif

        <div id="reassign-form-box" class="{{ $request->activeAssignment ? 'hidden' : '' }} mt-4 pt-4 border-t border-slate-100">
            <form action="{{ route('admin.requests.assign', $request) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                @csrf
                <div class="flex-1 min-w-0">
                    <label for="partner_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Select Verified Collection Partner *</label>
                    @if($verifiedPartners->isEmpty())
                        <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">No verified partners available. Verify a partner before dispatching.</p>
                    @else
                    <select name="partner_id" id="partner_id" class="form-select w-full min-w-0 text-xs" required>
                        @foreach($verifiedPartners as $partner)
                            <option value="{{ $partner->uuid }}" {{ ($request->activeAssignment?->partner_id === $partner->id) ? 'selected' : '' }}>
                                {{ $partner->company_name }} ({{ implode(', ', $partner->service_areas ?? ['Mumbai']) }})
                            </option>
                        @endforeach
                    </select>
                    @endif
                </div>
                <div class="shrink-0">
                    <button type="submit" class="btn-primary btn-md w-full sm:w-auto font-bold shadow-sm" {{ $verifiedPartners->isEmpty() ? 'disabled' : '' }}>
                        &check; Confirm &amp; Dispatch Partner
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Main Dossier Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 min-w-0">
        <!-- Customer & Pickup Location -->
        <div class="lg:col-span-5 space-y-6 min-w-0">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm text-xs space-y-4">
                <h4 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Customer &amp; Generator Information</h4>
                <div class="min-w-0">
                    <p class="font-bold text-sm text-slate-900 break-words">{{ $request->user->name ?? 'Customer' }}</p>
                    <p class="text-slate-600 mt-0.5 break-all">{{ $request->user->email ?? 'N/A' }}</p>
                    <p class="text-brand-700 font-bold mt-1">Phone: {{ $request->user->phone ?? 'Not provided' }}</p>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <span class="text-slate-500 block text-[11px] uppercase font-bold">Pickup Address:</span>
                    <p class="text-slate-800 font-semibold mt-0.5 break-words">{{ $request->pickup_address }}</p>
                    <p class="text-slate-500">{{ $request->pickup_city }} - {{ $request->pickup_postal_code }}</p>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <span class="text-slate-500 block text-[11px] uppercase font-bold">Preferred Schedule Slot:</span>
                    <p class="text-slate-800 font-bold mt-0.5">
                        {{ $request->preferred_date ? \Carbon\Carbon::parse($request->preferred_date)->format('l, F j, Y') : 'Pending' }}
                    </p>
                    <p class="text-slate-600">{{ $request->preferred_time_slot ?? 'Flexible' }}</p>
                </div>

                @if($request->special_instructions)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-600">
                        <strong class="text-slate-800 block">Customer Instructions:</strong>
                        {{ $request->special_instructions }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Items Manifest & Audit Log -->
        <div class="lg:col-span-7 space-y-6 min-w-0">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm space-y-4 min-w-0">
                <h4 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Electronic Equipment Manifest</h4>
                {{-- Mobile Cards (no horizontal scroll or text overlap) --}}
                <div class="space-y-2.5 md:hidden">
                    @foreach($request->items as $item)
                        <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/70 text-xs space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-900">{{ $item->category->name ?? 'Device' }}</span>
                                <span class="font-bold text-slate-900 shrink-0">{{ $item->quantity }} unit(s)</span>
                            </div>
                            <p class="text-slate-700 break-words">{{ $item->item_name }}</p>
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] bg-white border border-slate-200 text-slate-700 capitalize">
                                {{ $item->condition }}
                            </span>
                        </div>
                    @endforeach
                </div>

                {{-- Desktop Table --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="eco-table w-full">
                        <thead>
                            <tr>
                                <th class="!whitespace-normal">Category</th>
                                <th class="!whitespace-normal">Item Model / Description</th>
                                <th class="whitespace-nowrap">Quantity</th>
                                <th class="!whitespace-normal">Reported Condition</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @foreach($request->items as $item)
                                <tr class="align-top">
                                    <td class="font-bold text-slate-900 !whitespace-normal break-words">{{ $item->category->name ?? 'Device' }}</td>
                                    <td class="text-slate-800 !whitespace-normal break-words">{{ $item->item_name }}</td>
                                    <td class="font-bold whitespace-nowrap">{{ $item->quantity }} unit(s)</td>
                                    <td class="whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] bg-slate-100 text-slate-700 capitalize">
                                            {{ $item->condition }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Transition Audit Trail -->
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm space-y-3 min-w-0">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-2">Status Audit Trail</h4>
                <div class="space-y-2 text-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-slate-600 p-2.5 rounded-lg bg-slate-50">
                        <div class="flex items-center space-x-2 min-w-0">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <span class="break-words">Created: Initial request submission by customer</span>
                        </div>
                        <span class="text-slate-500 text-[11px] shrink-0">{{ $request->created_at->format('M d, H:i') }}</span>
                    </div>
                    @if($request->activeAssignment)
                        <div class="flex flex-wrap items-center justify-between gap-2 text-slate-600 p-2.5 rounded-lg bg-slate-50">
                            <div class="flex items-center space-x-2 min-w-0">
                                <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                                <span class="break-words">Assigned to partner {{ $request->activeAssignment->partner->company_name ?? '' }}</span>
                            </div>
                            <span class="text-slate-500 text-[11px] shrink-0">{{ $request->activeAssignment->created_at->format('M d, H:i') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
