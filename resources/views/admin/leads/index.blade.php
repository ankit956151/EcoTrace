@extends('layouts.admin')

@section('title', 'Chatbot Leads — EcoTrace Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 font-heading">Chatbot Inquiries &amp; Leads</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Qualified pickup and device-selling leads captured automatically from EcoTrace Assistant.</p>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Leads</p>
                <p class="text-2xl font-extrabold text-slate-900 font-heading mt-1">{{ $summary['total'] }}</p>
            </div>
            <span class="badge badge-neutral">All</span>
        </div>
        <div class="stat-card">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">New</p>
                <p class="text-2xl font-extrabold text-emerald-700 font-heading mt-1">{{ $summary['new'] }}</p>
            </div>
            <span class="badge badge-success">New</span>
        </div>
        <div class="stat-card">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Contacted</p>
                <p class="text-2xl font-extrabold text-sky-700 font-heading mt-1">{{ $summary['contacted'] }}</p>
            </div>
            <span class="badge badge-info">Active</span>
        </div>
        <div class="stat-card">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Converted</p>
                <p class="text-2xl font-extrabold text-amber-700 font-heading mt-1">{{ $summary['converted'] }}</p>
            </div>
            <span class="badge badge-warning">Won</span>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('admin.leads.index') }}" class="eco-card p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, phone, email, city, device or model…" class="form-input flex-1">
        <select name="status" class="form-select sm:w-44">
            <option value="">All Statuses</option>
            @foreach(['new' => 'New', 'contacted' => 'Contacted', 'converted' => 'Converted', 'closed' => 'Closed'] as $val => $label)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary btn-sm px-5">Filter</button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.leads.index') }}" class="btn-outline btn-sm">Reset</a>
        @endif
    </form>

    <!-- Leads Table -->
    <div class="eco-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <th class="py-3.5 px-4">Lead / Contact</th>
                        <th class="py-3.5 px-4">Device &amp; Model</th>
                        <th class="py-3.5 px-4">Qty / Condition</th>
                        <th class="py-3.5 px-4">City</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse($leads as $lead)
                        @php
                            $leadPayload = [
                                'uuid' => $lead->uuid,
                                'name' => $lead->name ?: 'Website Visitor',
                                'phone' => $lead->phone ?: 'Not provided',
                                'email' => $lead->email ?: 'Not provided',
                                'city' => $lead->city ?: 'Not provided',
                                'device_type' => $lead->device_type ?: 'Not specified',
                                'device_model' => $lead->device_model ?: 'Not specified',
                                'quantity' => $lead->quantity ?: 'Not specified',
                                'condition' => $lead->condition ?: 'Not specified',
                                'notes' => $lead->notes ?: 'No additional notes recorded.',
                                'status' => ucfirst($lead->status),
                                'created_at' => $lead->created_at->format('d M Y, h:i A'),
                                'account' => $lead->user ? ($lead->user->name . ' (' . $lead->user->email . ')') : 'Guest Visitor',
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 align-middle">
                                <p class="font-bold text-slate-900">{{ $lead->name ?: 'Website Visitor' }}</p>
                                @if($lead->phone)
                                    <p class="text-xs text-emerald-700 font-semibold mt-0.5">{{ $lead->phone }}</p>
                                @endif
                                @if($lead->email)
                                    <p class="text-xs text-slate-500">{{ $lead->email }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 align-middle">
                                <p class="font-semibold text-slate-800">{{ $lead->device_type ?: '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $lead->device_model ?: 'Model not specified' }}</p>
                            </td>
                            <td class="py-3.5 px-4 align-middle">
                                <p class="font-medium text-slate-800">{{ $lead->quantity ? $lead->quantity . ' unit(s)' : '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $lead->condition ?: 'Condition not specified' }}</p>
                            </td>
                            <td class="py-3.5 px-4 align-middle">
                                <p class="font-medium text-slate-800">{{ $lead->city ?: '—' }}</p>
                                <p class="text-[11px] text-slate-500">{{ $lead->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="py-3.5 px-4 align-middle">
                                <form method="POST" action="{{ route('admin.leads.status', $lead->uuid) }}">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="form-select !py-1.5 !px-2.5 !text-xs w-32">
                                        @foreach(['new' => 'New', 'contacted' => 'Contacted', 'converted' => 'Converted', 'closed' => 'Closed'] as $val => $label)
                                            <option value="{{ $val }}" {{ $lead->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 align-middle text-right">
                                <button type="button"
                                        data-lead-view='@json($leadPayload)'
                                        class="btn-outline btn-sm !min-h-[36px] !px-3.5 text-xs font-semibold">
                                    View Details
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-sm text-slate-500">
                                No chatbot leads captured yet. When visitors share device details &amp; contact info in chat, they appear here automatically.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $leads->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Wide Responsive Lead Details Modal -->
<div id="lead-detail-modal"
     class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4 sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-labelledby="lead-modal-title">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-3xl max-h-[90dvh] flex flex-col overflow-hidden">
        <!-- Modal Header -->
        <div class="bg-[#06130D] text-white px-6 py-4 flex items-center justify-between gap-4 shrink-0">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-lime-400">Chatbot Lead Dossier</p>
                <h2 id="lead-modal-title" class="text-lg sm:text-xl font-extrabold font-heading truncate mt-0.5">Lead Details</h2>
            </div>
            <button type="button" id="lead-modal-close" class="w-9 h-9 rounded-xl text-slate-300 hover:text-white hover:bg-emerald-900/60 flex items-center justify-center transition" aria-label="Close modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 sm:p-8 overflow-y-auto space-y-6">
            <!-- Meta Bar -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100 text-xs">
                <span class="font-mono text-slate-500">ID: <strong id="lm-uuid" class="text-slate-800">—</strong></span>
                <div class="flex items-center gap-3">
                    <span id="lm-created" class="text-slate-500">—</span>
                    <span id="lm-status" class="badge badge-success">New</span>
                </div>
            </div>

            <!-- 2-Col Responsive Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="p-4 rounded-2xl bg-[#F8FAF9] border border-slate-200/80 space-y-3">
                    <h3 class="text-[11px] font-bold uppercase tracking-[0.14em] text-emerald-700">Customer &amp; Contact</h3>
                    <dl class="space-y-2 text-xs sm:text-sm">
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Name</dt><dd id="lm-name" class="font-bold text-slate-900 text-right">—</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Phone</dt><dd id="lm-phone" class="font-semibold text-emerald-700 text-right">—</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Email</dt><dd id="lm-email" class="font-medium text-slate-800 text-right break-all">—</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">City</dt><dd id="lm-city" class="font-medium text-slate-800 text-right">—</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Account</dt><dd id="lm-account" class="font-medium text-slate-700 text-right break-all">—</dd></div>
                    </dl>
                </div>

                <div class="p-4 rounded-2xl bg-[#F8FAF9] border border-slate-200/80 space-y-3">
                    <h3 class="text-[11px] font-bold uppercase tracking-[0.14em] text-emerald-700">Device &amp; Pickup Specs</h3>
                    <dl class="space-y-2 text-xs sm:text-sm">
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Device Type</dt><dd id="lm-device-type" class="font-bold text-slate-900 text-right">—</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Model</dt><dd id="lm-device-model" class="font-semibold text-slate-800 text-right">—</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Quantity</dt><dd id="lm-quantity" class="font-semibold text-slate-800 text-right">—</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Condition</dt><dd id="lm-condition" class="font-medium text-slate-800 text-right">—</dd></div>
                    </dl>
                </div>
            </div>

            <!-- Notes / Conversation Summary -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                <h3 class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500">Conversation &amp; Inquiry Notes</h3>
                <p id="lm-notes" class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-wrap break-words">—</p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end shrink-0">
            <button type="button" id="lead-modal-done" class="btn-primary btn-sm rounded-full px-6">Close</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('lead-detail-modal');
    var closeBtn = document.getElementById('lead-modal-close');
    var doneBtn = document.getElementById('lead-modal-done');

    function setText(id, val) {
        var el = document.getElementById(id);
        if (el) el.textContent = val || '—';
    }

    function openLeadModal(data) {
        setText('lead-modal-title', data.name + ' — Lead Details');
        setText('lm-uuid', data.uuid);
        setText('lm-created', data.created_at);
        setText('lm-status', data.status);
        setText('lm-name', data.name);
        setText('lm-phone', data.phone);
        setText('lm-email', data.email);
        setText('lm-city', data.city);
        setText('lm-account', data.account);
        setText('lm-device-type', data.device_type);
        setText('lm-device-model', data.device_model);
        setText('lm-quantity', data.quantity);
        setText('lm-condition', data.condition);
        setText('lm-notes', data.notes);

        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeLeadModal() {
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    document.querySelectorAll('[data-lead-view]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            try {
                var data = JSON.parse(btn.getAttribute('data-lead-view'));
                openLeadModal(data);
            } catch (e) {}
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeLeadModal);
    if (doneBtn) doneBtn.addEventListener('click', closeLeadModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeLeadModal();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeLeadModal();
        }
    });
});
</script>
@endpush
