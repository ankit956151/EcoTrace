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
            'Partners' => route('admin.partners.index'),
            'Verifications' => null
        ]"
    />

    @include('admin.partials.partner-tabs')

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <h2 class="text-base font-bold text-slate-900 tracking-tight">Pending Verification Submissions</h2>
            <span class="badge-warning badge text-[10px]">Queue: {{ $pendingPartners->total() }}</span>
        </div>

        @if(isset($pendingPartners) && $pendingPartners->count() > 0)
            {{-- Mobile / Tablet Stacked Cards (< md) --}}
            <ul class="md:hidden divide-y divide-slate-100">
                @foreach($pendingPartners as $partner)
                    <li class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('admin.partners.show', $partner) }}" class="text-sm font-bold text-brand-800 hover:underline block truncate">{{ $partner->company_name }}</a>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $partner->user->name ?? 'Representative' }} &middot; {{ $partner->user->phone ?? 'N/A' }}</p>
                                <p class="font-mono text-[11px] text-slate-600 mt-1">Reg: {{ $partner->registration_number ?? 'In review' }}</p>
                            </div>
                            <span class="badge-warning badge text-[10px] shrink-0">Pending</span>
                        </div>

                        @if($partner->documents && $partner->documents->count() > 0)
                            <div class="flex flex-wrap gap-2">
                                @foreach($partner->documents as $doc)
                                    <a href="{{ route('admin.documents.download', $doc) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-emerald-50 text-xs font-semibold text-slate-700">
                                        <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        <span class="truncate max-w-[160px]">{{ $doc->original_filename ?: 'Compliance_Document.pdf' }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <div class="flex items-center gap-2 pt-1">
                            <form action="{{ route('admin.verifications.verify', $partner) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="btn-primary btn-sm rounded-full w-full justify-center">Approve</button>
                            </form>
                            <form action="{{ route('admin.verifications.reject', $partner) }}" method="POST" class="flex-1" onsubmit="return confirm('Reject this partner verification application?');">
                                @csrf
                                <button type="submit" class="btn-outline btn-sm rounded-full w-full justify-center text-rose-600 border-rose-200 hover:bg-rose-50">Reject</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>

            {{-- Desktop Full-Fit Table --}}
            <table class="hidden md:table w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">Company &amp; Permit</th>
                        <th class="py-3 px-4">Compliance Documents</th>
                        <th class="py-3 px-4">Territory &amp; Date</th>
                        <th class="py-3 px-4 text-right">Decision</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($pendingPartners as $partner)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4">
                                <a href="{{ route('admin.partners.show', $partner) }}" class="font-bold text-brand-800 hover:underline block">
                                    {{ $partner->company_name }}
                                </a>
                                <div class="text-[11px] text-slate-500">{{ $partner->user->name ?? 'Representative' }} ({{ $partner->user->phone ?? 'N/A' }})</div>
                                <div class="font-mono text-[11px] text-slate-600 mt-0.5">{{ $partner->registration_number ?? 'In review' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($partner->documents && $partner->documents->count() > 0)
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($partner->documents as $doc)
                                            <a href="{{ route('admin.documents.download', $doc) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-300 text-[11px] font-semibold text-slate-700 transition-colors" title="Download & verify compliance PDF">
                                                <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                <span class="truncate max-w-[140px]">{{ $doc->original_filename ?: 'Compliance_Document.pdf' }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-500 italic text-[11px]">No documents</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="text-slate-700 font-medium">{{ implode(', ', $partner->service_areas ?? ['Mumbai']) }}</div>
                                <div class="text-[11px] text-slate-500">{{ $partner->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <form action="{{ route('admin.verifications.verify', $partner) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="btn-primary btn-sm rounded-full text-xs">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.verifications.reject', $partner) }}" method="POST" class="inline" onsubmit="return confirm('Reject this partner verification application?');">
                                        @csrf
                                        <button type="submit" class="btn-outline btn-sm rounded-full text-xs text-rose-600 hover:bg-rose-50 border-rose-200">Reject</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 sm:px-6 py-4 border-t border-slate-100">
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
