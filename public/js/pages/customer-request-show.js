(function () {
    'use strict';

    const root = document.querySelector('[data-page="customer-request"], [data-page="customer-track"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const uuid = root.getAttribute('data-uuid');
    const isTrack = root.getAttribute('data-page') === 'customer-track';
    const steps = [
        { key: 'submitted', title: 'Request Submitted', desc: 'Submitted into the regional allocation queue.' },
        { key: 'assigned', title: 'Partner Allocated', desc: 'Authorized collection partner allocated to the job.' },
        { key: 'collected', title: 'Doorstep Collected', desc: 'Hardware weighed and signed over to the partner.' },
        { key: 'received', title: 'Received at Facility', desc: 'Hardware delivered to the certified recovery plant.' },
        { key: 'completed', title: 'Recycled & Certified', desc: 'Materials recovered with zero direct landfill.' },
    ];

    function stepIndex(status) {
        if (status === 'in_transit') return 1;
        if (status === 'scheduled') return 1;
        if (status === 'under_review') return 0;
        const index = steps.findIndex(function (step) { return step.key === status; });
        return index === -1 ? 0 : index;
    }

    function timeline(request) {
        const current = stepIndex(request.current_status);
        if (!isTrack) {
            return steps.map(function (step, index) {
                const passed = index <= current;
                const active = index === current;
                return '<div class="text-center space-y-2 relative">' +
                    '<div class="w-9 h-9 rounded-full mx-auto flex items-center justify-center font-bold text-xs border-2 ' +
                        (active ? 'bg-brand-700 text-white border-brand-700 shadow-md ring-4 ring-emerald-100' : (passed ? 'bg-emerald-100 text-brand-900 border-brand-500' : 'bg-slate-50 text-slate-400 border-slate-200')) + '">' +
                        (passed && !active ? '✓' : (index + 1)) + '</div>' +
                    '<p class="text-xs font-bold ' + (active ? 'text-brand-900' : (passed ? 'text-slate-800' : 'text-slate-400')) + '">' + ui.esc(step.title) + '</p></div>';
            }).join('');
        }

        return '<div class="absolute inset-0 left-4 h-full w-0.5 bg-slate-200" aria-hidden="true"></div>' + steps.map(function (step, index) {
            const passed = index <= current;
            const active = index === current;
            return '<div class="relative flex items-start gap-4 pl-1">' +
                '<div class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs z-10 flex-shrink-0 ' +
                    (active ? 'bg-brand-700 text-white ring-4 ring-emerald-100 shadow' : (passed ? 'bg-emerald-100 text-brand-900 border-2 border-brand-700' : 'bg-slate-100 text-slate-400 border border-slate-300')) + '">' +
                    (passed && !active ? '✓' : (index + 1)) + '</div>' +
                '<div class="flex-1 pt-0.5"><div class="flex flex-wrap items-center gap-2">' +
                    '<h3 class="text-xs font-bold ' + (active ? 'text-brand-900 text-sm' : (passed ? 'text-slate-800' : 'text-slate-400')) + '">' + ui.esc(step.title) + '</h3>' +
                    (active ? '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">Current stage</span>' : '') +
                '</div><p class="text-xs text-slate-500 mt-0.5 leading-relaxed">' + ui.esc(step.desc) + '</p></div></div>';
        }).join('');
    }

    function itemsTable(items) {
        if (!items.length) return '<p class="text-xs text-slate-400 py-4">No items on this request.</p>';
        return '<table class="eco-table"><thead><tr><th>Category</th><th>Item Name / Model</th><th>Quantity</th><th>Condition</th></tr></thead>' +
            '<tbody class="divide-y divide-slate-100 text-xs">' + items.map(function (item) {
                return '<tr><td class="font-bold text-slate-900">' + ui.esc((item.category && item.category.name) || 'Standard') + '</td>' +
                    '<td class="text-slate-800">' + ui.esc(item.item_name) + '</td>' +
                    '<td class="font-bold">' + ui.esc(item.quantity) + ' unit(s)</td>' +
                    '<td><span class="inline-block px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700 capitalize">' + ui.esc(item.condition) + '</span></td></tr>';
            }).join('') + '</tbody></table>';
    }

    function partnerBlock(request) {
        const assignment = request.active_assignment;
        if (!assignment || !assignment.partner) {
            return '<p class="text-slate-400 italic">Regional partner will be dispatched shortly.</p>';
        }
        const partner = assignment.partner;
        return '<p class="font-bold text-brand-900 text-sm">' + ui.esc(partner.company_name) + '</p>' +
            '<p class="text-slate-500">Reg: ' + ui.esc(partner.registration_number || 'Certified Collector') + '</p>' +
            '<div class="mt-2">' + ui.badge(partner.verification_status || 'verified') + '</div>';
    }

    function render(request) {
        const status = request.current_status;
        const canCancel = status === 'submitted' || status === 'under_review';
        const items = request.items || [];

        if (isTrack) {
            document.getElementById('track-reference').textContent = request.reference_no;
            document.getElementById('track-status').innerHTML = ui.badge(status);
            document.getElementById('track-back').href = '/customer/requests/' + encodeURIComponent(uuid);
            document.getElementById('track-timeline').innerHTML = timeline(request);
            document.getElementById('track-location').innerHTML =
                '<p class="font-semibold text-slate-800">' + ui.esc(request.pickup_address || 'Address pending') + '</p>' +
                '<p class="text-slate-500">' + ui.esc((request.pickup_city || 'City not provided') + (request.pickup_postal_code ? ' - ' + request.pickup_postal_code : '')) + '</p>' +
                '<p class="text-brand-700 font-bold pt-1">Slot: ' + ui.formatDate(request.preferred_date) + ' (' + ui.esc(request.preferred_time_slot || 'Anytime') + ')</p>';
            document.getElementById('track-partner').innerHTML = partnerBlock(request);
            return;
        }

        document.getElementById('request-reference').textContent = request.reference_no;
        document.getElementById('request-status').innerHTML = ui.badge(status);
        document.getElementById('request-submitted').textContent = 'Submitted on ' + ui.formatDateTime(request.created_at);

        let actions = '<a href="/customer/requests/' + encodeURIComponent(uuid) + '/track" class="btn-outline">Live Tracker</a>';
        if (canCancel) {
            actions += '<button type="button" id="cancel-request" class="btn-outline text-rose-600 hover:bg-rose-50 border-rose-200">Cancel Request</button>';
        }
        if (status === 'completed') {
            actions += '<a href="/customer/history/' + encodeURIComponent(uuid) + '/certificate" class="btn-primary">View Certificate</a>';
        }
        document.getElementById('request-actions').innerHTML = actions;

        document.getElementById('request-timeline').innerHTML = timeline(request);
        document.getElementById('request-items').innerHTML = itemsTable(items);

        if (request.special_instructions) {
            const instructions = document.getElementById('request-instructions');
            instructions.classList.remove('hidden');
            instructions.innerHTML = '<span class="font-bold text-slate-700 block mb-0.5">Special Instructions:</span>' + ui.esc(request.special_instructions);
        }

        document.getElementById('request-location').innerHTML =
            '<p class="font-semibold text-slate-900">' + ui.esc(request.pickup_address || 'Address pending') + '</p>' +
            '<p class="text-slate-500">' + ui.esc((request.pickup_city || 'City not provided') + (request.pickup_postal_code ? ' - ' + request.pickup_postal_code : '')) + '</p>';
        document.getElementById('request-schedule').innerHTML =
            '<span class="text-slate-400 block text-[11px]">Scheduled Slot:</span>' +
            '<span class="font-bold text-slate-800">' + ui.formatDate(request.preferred_date) + ' (' + ui.esc(request.preferred_time_slot || 'Anytime') + ')</span>';
        document.getElementById('request-partner').innerHTML = partnerBlock(request);

        const cancel = document.getElementById('cancel-request');
        if (cancel) {
            cancel.addEventListener('click', function () {
                if (cancel.disabled) return;
                if (!window.confirm('Are you sure you want to cancel this e-waste pickup request?')) return;
                cancel.disabled = true;
                api.post('/customer/requests/' + encodeURIComponent(uuid) + '/cancel').then(function () {
                    window.EcoTrace.toast('Request cancelled.', 'success');
                    load();
                }).catch(function (error) {
                    window.EcoTrace.toast(error.message, 'error');
                }).finally(function () {
                    cancel.disabled = false;
                });
            });
        }
    }

    function load() {
        const target = isTrack ? '/customer/requests/' + encodeURIComponent(uuid) + '/track' : '/customer/requests/' + encodeURIComponent(uuid);
        api.get(target).then(function (response) {
            render(response.data || {});
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
            const timelineEl = document.getElementById(isTrack ? 'track-timeline' : 'request-timeline');
            if (timelineEl) ui.error(timelineEl, error, load);
        });
    }

    load();
})();
