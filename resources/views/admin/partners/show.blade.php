@extends('layouts.admin')

@section('title', 'Partner Dossier — ' . $partner->company_name)
@section('page_title', 'Partner Organization Dossier & Compliance')

@section('content')
<div class="space-y-6 min-w-0">
    <x-page-header
        :title="$partner->company_name"
        subtitle="Registration No: {{ $partner->registration_number ?? 'Pending' }}"
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Partners' => route('admin.partners.index'),
            $partner->company_name => null
        ]"
    >
        <x-slot name="actions">
            @if($partner->verification_status !== 'verified')
                <form action="{{ route('admin.verifications.verify', $partner) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary btn-sm">&check; Approve & Verify Partner</button>
                </form>
            @endif
            <x-badge :status="$partner->verification_status" class="text-xs" />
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 min-w-0">
        <!-- Partner Meta -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm space-y-4 text-xs min-w-0">
            <h4 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Accreditation Profile</h4>
            <div class="min-w-0">
                <span class="text-slate-500 block text-[11px] uppercase font-bold">Authorized Representative:</span>
                <p class="font-semibold text-slate-800 break-words">{{ $partner->user->name ?? 'Representative' }}</p>
                <p class="text-slate-500 break-all">{{ $partner->user->email ?? '' }} &bull; {{ $partner->user->phone ?? '+91 N/A' }}</p>
            </div>
            <div class="min-w-0">
                <span class="text-slate-500 block text-[11px] uppercase font-bold">Logistics Coverage Areas:</span>
                <p class="font-semibold text-brand-900 break-words">{{ implode(', ', $partner->service_areas ?? ['Mumbai']) }}</p>
            </div>
            <div>
                <span class="text-slate-500 block text-[11px] uppercase font-bold">Verification Timestamp:</span>
                <p class="text-slate-700">{{ $partner->verified_at ? $partner->verified_at->format('M d, Y') : 'Pending verification review' }}</p>
            </div>

            <!-- Uploaded Compliance Documents -->
            <div class="pt-4 border-t border-slate-100">
                <span class="text-slate-500 block text-[11px] uppercase font-bold mb-2">Compliance Licenses & Permits:</span>
                @if($partner->documents && $partner->documents->count() > 0)
                    <div class="space-y-2">
                        @foreach($partner->documents as $doc)
                            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 min-w-0">
                                <div class="min-w-0 flex-1">
                                    <p class="font-bold text-slate-900 truncate">{{ $doc->original_filename ?: ucwords(str_replace('_', ' ', $doc->document_type)) }}</p>
                                    <p class="text-[10px] text-slate-500 break-words">
                                        {{ ucwords(str_replace('_', ' ', $doc->document_type)) }} &bull;
                                        Exp: {{ $doc->expiry_date ? $doc->expiry_date->format('M Y') : 'N/A' }}
                                    </p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <span class="badge text-[10px] {{ $doc->verification_status === 'verified' || $doc->verification_status === 'approved' ? 'badge-success' : 'badge-warning' }}">
                                        {{ ucfirst($doc->verification_status) }}
                                    </span>
                                    <a href="{{ route('admin.documents.download', $doc) }}" class="btn-outline btn-sm text-[11px] min-h-[36px] flex items-center gap-1" title="Download Document">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        <span>Download</span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-500 italic">No compliance documents uploaded yet.</p>
                @endif
            </div>
        </div>

        <!-- Assignments Handled by this Partner -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-6 space-y-4 min-w-0">
            <h4 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Assigned Pickup Jobs</h4>
            @if($partner->assignments && $partner->assignments->count() > 0)
                {{-- Mobile Cards (no horizontal scroll or text overlap) --}}
                <div class="space-y-2.5 md:hidden">
                    @foreach($partner->assignments as $asg)
                        <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/70 text-xs flex items-center justify-between gap-3">
                            <div class="min-w-0 space-y-1">
                                <p class="font-bold text-slate-900 truncate">{{ $asg->pickupRequest->reference_no ?? 'REQ' }}</p>
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-badge :status="$asg->status" />
                                    <span class="text-[11px] text-slate-500">{{ $asg->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                            <a href="{{ $asg->pickupRequest ? route('admin.requests.show', $asg->pickupRequest) : '#' }}" class="btn-secondary btn-sm text-[11px] shrink-0">Inspect</a>
                        </div>
                    @endforeach
                </div>

                {{-- Desktop Table --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="eco-table w-full">
                        <thead>
                            <tr>
                                <th class="!whitespace-normal">Reference</th>
                                <th class="whitespace-nowrap">Status</th>
                                <th class="whitespace-nowrap">Assigned Date</th>
                                <th class="text-right whitespace-nowrap">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @foreach($partner->assignments as $asg)
                                <tr class="align-middle">
                                    <td class="font-bold text-slate-900 !whitespace-normal break-words">{{ $asg->pickupRequest->reference_no ?? 'REQ' }}</td>
                                    <td class="whitespace-nowrap"><x-badge :status="$asg->status" /></td>
                                    <td class="whitespace-nowrap">{{ $asg->created_at->format('M d, Y') }}</td>
                                    <td class="text-right whitespace-nowrap">
                                        <a href="{{ $asg->pickupRequest ? route('admin.requests.show', $asg->pickupRequest) : '#' }}" class="btn-secondary btn-sm text-[11px]">Inspect</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-slate-500 py-4 text-xs">No jobs assigned yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
