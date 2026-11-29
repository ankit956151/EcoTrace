(function () {
    'use strict';

    const root = document.querySelector('[data-page="seller-assignment"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const uuid = root.getAttribute('data-uuid');
    const actions = document.getElementById('assignment-actions');
    const itemsWrap = document.getElementById('assignment-items');
    const customerWrap = document.getElementById('assignment-customer');
    const evidence = document.getElementById('assignment-evidence');
    const evidenceBody = document.getElementById('assignment-evidence-body');

    let assignment = null;
    let busy = false;

    function statusUpdate(status, extra) {
        const body = Object.assign({ status: status }, extra || {});
        if (busy) return;
        busy = true;
        actions.querySelectorAll('button').forEach(function (button) { button.disabled = true; });
        api.patch('/seller/assignments/' + encodeURIComponent(uuid) + '/status', body).then(function (response) {
            window.EcoTrace.toast('Order moved to ' + status.replace(/_/g, ' ') + '.', 'success');
            assignment = response.data;
            render();
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
            if (error.errors) {
                const form = actions.querySelector('form[data-handover]');
                if (form) ui.showErrors(form, error.errors);
            }
        }).finally(function () {
            busy = false;
            actions.querySelectorAll('button').forEach(function (button) { button.disabled = false; });
        });
    }

    function actionButton(label, status, classes, icon) {
        return '<button type="button" class="' + classes + '" data-action="' + status + '">' +
            (icon || '') + ui.esc(label) + '</button>';
    }

    function handoverForm() {
        return '<form data-handover class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-4 sm:p-6 space-y-4" novalidate>' +
            '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">' +
                '<div data-field><label class="form-label" for="actual_weight_kg">Actual weight collected (kg)</label>' +
                    '<input id="actual_weight_kg" name="actual_weight_kg" type="number" step="0.1" min="0.1" placeholder="e.g. 12.5" required class="form-input"></div>' +
                '<div data-field><label class="form-label" for="collector_signature">Collector name / signature</label>' +
                    '<input id="collector_signature" name="collector_signature" placeholder="e.g. R. Sharma" required class="form-input"></div>' +
            '</div>' +
            '<div data-field><label class="flex items-start gap-2.5 text-xs text-slate-700 cursor-pointer">' +
                '<input type="checkbox" name="customer_acknowledged" value="1" class="mt-0.5 rounded border-slate-300 text-brand-700 focus:ring-brand-700/30">' +
                '<span>Customer acknowledged the doorstep handover.</span></label></div>' +
            '<div data-field><label class="form-label" for="collector_notes">Collector notes (optional)</label>' +
                '<textarea id="collector_notes" name="collector_notes" rows="2" placeholder="Condition notes, access issues…" class="form-input"></textarea></div>' +
            '<button type="submit" class="btn-primary rounded-full px-6">Record Doorstep Handover</button>' +
            '</form>';
    }

    function renderActions() {
        if (!assignment) return;
        const status = assignment.status;

        if (status === 'offered') {
            actions.innerHTML = '<p class="text-xs sm:text-sm text-slate-600">Accept to own this pickup, or decline to return it to the central dispatch pool.</p>' +
                '<div class="flex flex-wrap items-center gap-3">' +
                actionButton('Accept Assignment', 'accepted', 'btn-primary rounded-full px-5') +
                actionButton('Decline Offer', 'declined', 'btn-outline rounded-full px-5 text-rose-700 border-rose-200 hover:bg-rose-50') +
                '</div>';
        } else if (status === 'accepted') {
            actions.innerHTML = '<p class="text-xs sm:text-sm text-slate-600">Assignment accepted. Notify dispatch when the driver starts the route.</p>' +
                actionButton('Mark Driver En Route', 'in_transit', 'btn-primary rounded-full px-5');
        } else if (status === 'in_transit') {
            actions.innerHTML = '<p class="text-xs sm:text-sm text-slate-600">When the driver takes custody of the devices, record the handover evidence below.</p>' + handoverForm();
        } else if (status === 'collected') {
            actions.innerHTML = '<p class="text-xs sm:text-sm text-slate-600">Handover recorded. Confirm receipt at your recycling facility to continue.</p>' +
                actionButton('Confirm Received at Facility', 'received', 'btn-primary rounded-full px-5');
        } else if (status === 'received') {
            actions.innerHTML = '<p class="text-xs sm:text-sm text-slate-600">Devices are at the facility. Mark the order completed once processing is finished.</p>' +
                actionButton('Mark Completed & Recycled', 'completed', 'btn-primary rounded-full px-5');
        } else if (status === 'declined') {
            actions.innerHTML = '<div class="text-xs font-semibold text-slate-700 bg-slate-50 px-4 py-3 rounded-xl border border-slate-200">Offer declined. This pickup returned to the central dispatch pool.</div>';
        } else {
            actions.innerHTML = '<div class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-4 py-3 rounded-xl border border-emerald-200">Lifecycle completed — this order is archived in your collection history.</div>';
        }
    }

    function renderEvidence() {
        const request = assignment.pickup_request || {};
        const events = request.events || [];
        const collected = events.find(function (event) { return event.event_type === 'collected'; });
        if (!collected) {
            evidence.classList.add('hidden');
            return;
        }
        evidence.classList.remove('hidden');
        evidenceBody.innerHTML =
            '<div class="p-4 sm:p-6">' +
                '<dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Weight</dt>' +
                '<dd class="mt-1 text-lg font-extrabold font-heading tabular-nums text-brand-700">' + ui.formatWeight(collected.actual_weight_kg) + '</dd></div>' +
            '<div class="p-4 sm:p-6">' +
                '<dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Collector signature</dt>' +
                '<dd class="mt-1 font-mono text-xs font-semibold text-slate-900 break-all">' + ui.esc(collected.collector_signature_token || '—') + '</dd></div>' +
            '<div class="p-4 sm:p-6">' +
                '<dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Customer acknowledgement</dt>' +
                '<dd class="mt-1 text-sm font-bold ' + (collected.customer_acknowledgement ? 'text-emerald-700' : 'text-amber-700') + '">' + (collected.customer_acknowledgement ? 'Confirmed' : 'Not confirmed') + '</dd></div>' +
            '<div class="p-4 sm:p-6">' +
                '<dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Recorded</dt>' +
                '<dd class="mt-1 text-sm font-bold text-slate-900 tabular-nums">' + ui.formatDate(collected.event_time) + '</dd></div>';
    }

    function renderCustomer() {
        const request = assignment.pickup_request || {};
        const customer = request.customer || {};
        const address = request.pickup_address || 'Address not provided';
        const city = (request.pickup_city || 'City not provided') + (request.pickup_postal_code ? ' - ' + request.pickup_postal_code : '');
        let html = '<div class="space-y-1"><p class="font-bold text-sm text-slate-900">' + ui.esc(customer.name || 'Customer') + '</p>' +
            '<p class="font-semibold text-brand-800">Phone: ' + ui.esc(customer.phone || 'not on file') + '</p></div>';
        html += '<div class="pt-3 border-t border-slate-100"><span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Pickup address</span>' +
            '<p class="text-slate-800 font-semibold mt-1">' + ui.esc(address) + '</p><p class="text-slate-500">' + ui.esc(city) + '</p></div>';
        html += '<div class="pt-3 border-t border-slate-100"><span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Scheduled window</span>' +
            '<p class="text-slate-800 font-bold mt-1">' + ui.formatDate(request.preferred_date) + '</p>' +
            '<p class="text-slate-600">' + ui.esc(request.preferred_time_slot || 'Anytime') + '</p></div>';
        if (request.special_instructions) {
            html += '<div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-600"><strong class="text-slate-800 block">Customer note:</strong> ' +
                ui.esc(request.special_instructions) + '</div>';
        }
        customerWrap.innerHTML = html;
    }

    function renderItems() {
        const items = (assignment.pickup_request || {}).items || [];
        document.getElementById('assignment-item-count').textContent = items.length + ' line(s)';
        if (!items.length) {
            itemsWrap.innerHTML = '<p class="text-center text-slate-400 py-6 text-xs">No items logged on this request.</p>';
            return;
        }
        itemsWrap.innerHTML = '<ul class="divide-y divide-slate-100">' + items.map(function (item) {
            return '<li class="py-3 flex flex-wrap items-center justify-between gap-3 text-xs">' +
                '<div class="min-w-0 flex-1 space-y-0.5">' +
                    '<p class="font-bold text-slate-900 break-words">' + ui.esc((item.category && item.category.name) || 'Device') + '</p>' +
                    '<p class="text-slate-600 break-words">' + ui.esc(item.item_name) + '</p>' +
                '</div>' +
                '<div class="flex items-center gap-3 shrink-0">' +
                    '<span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 capitalize">' + ui.esc(item.condition || '—') + '</span>' +
                    '<span class="font-bold text-slate-900 tabular-nums bg-emerald-50 text-brand-800 border border-emerald-100 px-2.5 py-1 rounded-full">' + ui.esc(item.quantity) + ' unit(s)</span>' +
                '</div>' +
            '</li>';
        }).join('') + '</ul>';
    }

    function render() {
        const request = assignment.pickup_request || {};
        const items = request.items || [];
        const totalQty = items.reduce(function (sum, item) { return sum + (parseInt(item.quantity, 10) || 0); }, 0);

        document.getElementById('assignment-reference').textContent = request.reference_no || 'REQ-N/A';
        document.getElementById('assignment-status').innerHTML = ui.badge(assignment.status);
        document.getElementById('assignment-meta').textContent = 'Assigned ' + ui.formatDate(assignment.offered_at) + ' · ' + items.length + ' item line(s) · ' + totalQty + ' unit(s)';

        renderActions();
        renderEvidence();
        renderCustomer();
        renderItems();
    }

    actions.addEventListener('click', function (event) {
        const button = event.target.closest('[data-action]');
        if (!button) return;
        const status = button.getAttribute('data-action');
        if (status === 'declined' && !window.confirm('Decline this collection request? It returns to the central dispatch pool.')) return;
        statusUpdate(status);
    });

    actions.addEventListener('submit', function (event) {
        const form = event.target.closest('form[data-handover]');
        if (!form) return;
        event.preventDefault();
        ui.clearErrors(form);

        const data = new FormData(form);
        const weight = parseFloat(data.get('actual_weight_kg'));
        if (!weight || weight <= 0) {
            ui.fieldError(form, 'actual_weight_kg', 'Enter the actual weight collected.');
            return;
        }
        if (!String(data.get('collector_signature') || '').trim()) {
            ui.fieldError(form, 'collector_signature', 'Collector name or signature is required.');
            return;
        }
        if (!data.get('customer_acknowledged')) {
            ui.fieldError(form, 'customer_acknowledged', 'Customer acknowledgement is required.');
            return;
        }
        statusUpdate('collected', {
            actual_weight_kg: weight,
            collector_signature: String(data.get('collector_signature')).trim(),
            customer_acknowledged: true,
            collector_notes: String(data.get('collector_notes') || '').trim() || null,
        });
    });

    function load() {
        actions.innerHTML = ui.skeleton(2);
        itemsWrap.innerHTML = ui.skeleton(3);
        api.get('/seller/assignments/' + encodeURIComponent(uuid)).then(function (response) {
            assignment = response.data;
            render();
        }).catch(function (error) {
            ui.error(actions, error, load);
        });
    }

    load();
})();
