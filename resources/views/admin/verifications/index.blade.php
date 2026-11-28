@extends('layouts.admin')

@section('title', 'Partner Verifications — EcoTrace Admin')
@section('page_title', 'Regulatory Verification & Accreditation Queue')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Partner Accreditation Queue"
        subtitle="Review and authenticate Pollution Control Board licenses, transport permits, and company documents."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Verifications' => null
        ]"
    />

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Pending Verification Submissions</h3>
            <span class="badge-warning badge text-[10px]">Queue Size: {{ $pendingPartners->total() }}</span>
        </div>

        @if(isset($pendingPartners) && $pendingPartners->count() > 0)
            <div class="overflow-x-auto">
                <table class="eco-table">
                    <thead>
                        <tr>
                            <th>Company / Applicant</th>
                            <th>Permit / Reg Number</th>
                            <th>Attached Compliance PDF</th>
                            <th>Service Coverage</th>
                            <th>Registered</th>
                            <th class="text-right">Decision</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($pendingPartners as $partner)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="font-bold text-slate-900">
                                    <a href="{{ route('admin.partners.show', $partner) }}" class="text-brand-700 hover:underline">
                                        {{ $partner->company_name }}
                                    </a>
                                    <div class="text-[10px] text-slate-400 font-normal">{{ $partner->user->name ?? 'Representative' }} ({{ $partner->user->phone ?? 'N/A' }})</div>
                                </td>
                                <td class="font-mono text-slate-700 font-semibold">{{ $partner->registration_number ?? 'In review' }}</td>
                                <td>
                                    @if($partner->documents && $partner->documents->count() > 0)
                                        <div class="space-y-1">
                                            @foreach($partner->documents as $doc)
                                                <a href="{{ route('admin.documents.download', $doc) }}" class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-300 text-[11px] font-semibold text-slate-700 transition" title="Download & verify compliance PDF">
                                                    <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                    <span class="truncate max-w-[150px]">{{ $doc->original_filename ?: 'Compliance_Document.pdf' }}</span>
                                                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic text-[11px]">No documents</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-slate-700">{{ implode(', ', $partner->service_areas ?? ['Mumbai']) }}</span>
                                </td>
                                <td class="text-slate-400">{{ $partner->created_at->format('M d, Y') }}</td>
                                <td class="text-right space-x-2">
                                    <form action="{{ route('admin.verifications.verify', $partner) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="btn-primary btn-sm text-[11px] min-h-[36px]">
                                            &check; Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.verifications.reject', $partner) }}" method="POST" class="inline" onsubmit="return confirm('Reject this partner verification application?');">
                                        @csrf
                                        <button type="submit" class="btn-outline btn-sm text-[11px] min-h-[36px] text-rose-600 hover:bg-rose-50 border-rose-200">
                                            &times; Reject
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $pendingPartners->links() }}
            </div>
        @else
            <x-empty-state
                title="Verification queue is clear!"
                message="All registered collection partners are verified and accredited for e-waste logistics operations."
            />
        @endif
    </div>
</div>
@endsection
