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
        return '<form data-handover class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-4 sm:p-5 space-y-4" novalidate>' +
            '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">' +
                '<div data-field><label class="block text-xs font-semibold text-slate-700 mb-1" for="actual_weight_kg">Actual weight collected (kg)</label>' +
                    '<input id="actual_weight_kg" name="actual_weight_kg" type="number" step="0.1" min="0.1" placeholder="e.g. 12.5" required class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm"></div>' +
                '<div data-field><label class="block text-xs font-semibold text-slate-700 mb-1" for="collector_signature">Collector name / signature</label>' +
                    '<input id="collector_signature" name="collector_signature" placeholder="e.g. R. Sharma" required class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm"></div>' +
            '</div>' +
            '<div data-field><label class="flex items-start gap-2.5 text-xs text-slate-700 cursor-pointer">' +
                '<input type="checkbox" name="customer_acknowledged" value="1" class="mt-0.5 rounded border-slate-300 text-brand-700 focus:ring-brand-700/30">' +
                '<span>Customer acknowledged the doorstep handover.</span></label></div>' +
            '<div data-field><label class="block text-xs font-semibold text-slate-700 mb-1" for="collector_notes">Collector notes (optional)</label>' +
                '<textarea id="collector_notes" name="collector_notes" rows="2" placeholder="Condition notes, access issues…" class="w-full rounded-lg border-slate-300 text-sm"></textarea></div>' +
            '<button type="submit" class="btn-accent">Record doorstep handover</button>' +
            '</form>';
    }

    function renderActions() {
        if (!assignment) return;
        const status = assignment.status;

        if (status === 'offered') {
            actions.innerHTML = '<p class="text-xs text-slate-600">Accept to own this pickup, or decline to return it to the central dispatch pool for re-assignment.</p>' +
                '<div class="flex flex-wrap items-center gap-3">' +
                actionButton('Accept assignment', 'accepted', 'btn-primary') +
                actionButton('Decline offer', 'declined', 'btn-outline text-rose-700 border-rose-200 hover:bg-rose-50') +
                '</div>';
        } else if (status === 'accepted') {
            actions.innerHTML = '<p class="text-xs text-slate-600">Assignment accepted. Notify dispatch when the driver starts the route.</p>' +
                actionButton('Mark driver en route', 'in_transit', 'btn-primary');
        } else if (status === 'in_transit') {
            actions.innerHTML = '<p class="text-xs text-slate-600">When the driver takes custody of the devices, record the handover evidence — weight, collector name and customer acknowledgement are all required.</p>' + handoverForm();
        } else if (status === 'collected') {
            actions.innerHTML = '<p class="text-xs text-slate-600">Handover recorded. Confirm receipt at your recycling facility to continue.</p>' +
                actionButton('Confirm received at facility', 'received', 'btn-primary');
        } else if (status === 'received') {
            actions.innerHTML = '<p class="text-xs text-slate-600">Devices are at the facility. Mark the order completed once processing and record-keeping are finished.</p>' +
                actionButton('Mark completed & recycled', 'completed', 'btn-accent');
        } else if (status === 'declined') {
            actions.innerHTML = '<div class="text-xs font-semibold text-slate-700 bg-slate-50 px-4 py-3 rounded-xl border border-slate-200">Offer declined. This pickup returned to the central dispatch pool for re-assignment.</div>';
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
            '<div class="px-4 sm:px-5 py-4 border-b border-r border-emerald-900/70 lg:border-b-0">' +
                '<dt class="text-[10px] font-bold uppercase tracking-wider text-emerald-400">Weight</dt>' +
                '<dd class="mt-1 text-lg font-extrabold font-heading tabular-nums text-lime-300">' + ui.formatWeight(collected.actual_weight_kg) + '</dd></div>' +
            '<div class="px-4 sm:px-5 py-4 border-b border-emerald-900/70 lg:border-b-0 lg:border-r">' +
                '<dt class="text-[10px] font-bold uppercase tracking-wider text-emerald-400">Collector signature</dt>' +
                '<dd class="mt-1 font-mono text-xs font-semibold text-emerald-50 break-all">' + ui.esc(collected.collector_signature_token || '—') + '</dd></div>' +
            '<div class="px-4 sm:px-5 py-4 border-r border-emerald-900/70">' +
                '<dt class="text-[10px] font-bold uppercase tracking-wider text-emerald-400">Customer acknowledgement</dt>' +
                '<dd class="mt-1 text-sm font-bold ' + (collected.customer_acknowledgement ? 'text-emerald-300' : 'text-amber-300') + '">' + (collected.customer_acknowledgement ? 'Confirmed' : 'Not confirmed') + '</dd></div>' +
            '<div class="px-4 sm:px-5 py-4">' +
                '<dt class="text-[10px] font-bold uppercase tracking-wider text-emerald-400">Recorded</dt>' +
                '<dd class="mt-1 text-sm font-bold text-emerald-50 tabular-nums">' + ui.formatDate(collected.event_time) + '</dd></div>';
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
        itemsWrap.innerHTML = '<table class="eco-table"><thead><tr><th>Category</th><th>Item</th><th class="text-right">Qty</th><th>Condition</th></tr></thead>' +
            '<tbody class="divide-y divide-slate-100 text-xs">' + items.map(function (item) {
                return '<tr><td class="font-bold text-slate-900">' + ui.esc((item.category && item.category.name) || 'Device') + '</td>' +
                    '<td class="text-slate-800">' + ui.esc(item.item_name) + '</td>' +
                    '<td class="font-bold text-right tabular-nums">' + ui.esc(item.quantity) + '</td>' +
                    '<td><span class="inline-block px-2 py-0.5 rounded text-[11px] bg-slate-100 text-slate-700 capitalize">' + ui.esc(item.condition || '—') + '</span></td></tr>';
            }).join('') + '</tbody></table>';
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
