@extends('layouts.admin')

@section('title', 'Admin Notifications — EcoTrace')
@section('page_title', 'Platform Activity Notifications')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Platform Activity & Audit Trail"
        subtitle="Real audit log entries recorded by the platform (latest 20)."
        :breadcrumbs="[
            'Dashboard' => route('admin.dashboard'),
            'Notifications' => null
        ]"
    />

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Audit Log Stream</h3>
            <span class="badge-success badge text-[10px]">{{ $recentLogs->count() }} recent entries</span>
        </div>

        @if($recentLogs->count() > 0)
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($recentLogs as $log)
                    <div class="p-5 hover:bg-slate-50/80 transition flex items-start space-x-3.5">
                        <span class="w-9 h-9 rounded-xl bg-slate-50 text-slate-600 flex items-center justify-center flex-shrink-0 mt-0.5 border border-slate-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="font-bold text-slate-900 text-sm">{{ str_replace('_', ' ', $log->action) }}</h4>
                                <span class="text-slate-400 text-[11px] flex-shrink-0" title="{{ $log->created_at }}">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-slate-600 mt-1 leading-relaxed">
                                By {{ $log->user->name ?? 'System' }}
                                @if($log->target_type)
                                    on {{ $log->target_type }} #{{ $log->target_id }}
                                @endif
                                @if(!empty($log->metadata))
                                    <span class="text-slate-400">&bull; {{ json_encode($log->metadata) }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state
                title="No activity recorded yet"
                message="Administrative actions such as approvals, dispatches, and verification decisions will appear here as they happen."
            />
        @endif
    </div>
</div>
@endsection
