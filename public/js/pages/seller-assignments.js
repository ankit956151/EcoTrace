(function () {
    'use strict';

    const root = document.querySelector('[data-page="seller-assignments"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const results = document.getElementById('assignment-results');
    const pagination = document.getElementById('assignment-pagination');
    const total = document.getElementById('assignment-total');
    const filters = document.getElementById('assignment-filters');
    const heading = document.getElementById('queue-heading');

    let state = { status: '', page: 1 };
    const labels = {
        '': 'All orders', offered: 'New offer orders', accepted: 'Accepted orders',
        in_transit: 'In-transit orders', collected: 'Collected orders', received: 'Received orders',
        completed: 'Completed orders', declined: 'Declined orders',
    };

    function row(assignment) {
        const request = assignment.pickup_request || {};
        const customer = (request.customer && request.customer.name) || 'Customer';
        const items = (request.items || []).length;
        const address = request.pickup_address || 'Address pending';
        const city = request.pickup_city ? ', ' + request.pickup_city : '';
        const href = '/seller/requests/' + encodeURIComponent(assignment.uuid);

        return '<tr class="hover:bg-slate-50/80 transition-colors">' +
            '<td class="font-bold"><a href="' + href + '" class="font-mono text-brand-800 hover:underline">' + ui.esc(request.reference_no || 'REQ-N/A') + '</a></td>' +
            '<td><div class="font-semibold text-slate-800">' + ui.esc(customer) + '</div>' +
                '<div class="text-[11px] text-slate-400 truncate max-w-[180px]">' + ui.esc(address + city) + '</div></td>' +
            '<td class="font-semibold text-slate-800 whitespace-nowrap">' + ui.formatDate(request.preferred_date) + '</td>' +
            '<td class="text-slate-600 whitespace-nowrap">' + ui.esc(request.preferred_time_slot || 'Flexible') + '</td>' +
            '<td class="font-bold text-slate-800 text-right tabular-nums">' + items + '</td>' +
            '<td>' + ui.badge(assignment.status) + '</td>' +
            '<td class="text-right"><a href="' + href + '" class="btn-primary text-xs whitespace-nowrap">Process order' +
                '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a></td>' +
            '</tr>';
    }

    function setActiveFilter() {
        filters.querySelectorAll('button[data-status]').forEach(function (button) {
            const active = button.getAttribute('data-status') === state.status;
            button.className = 'inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border transition-colors ' +
                (active ? 'bg-brand-700 border-brand-700 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700');
            if (active) button.setAttribute('aria-current', 'page'); else button.removeAttribute('aria-current');
        });
        heading.textContent = labels[state.status] || 'All orders';
    }

    function render(response) {
        const items = response.data || [];
        const meta = response.meta && response.meta.pagination ? response.meta.pagination : null;

        total.textContent = (meta ? meta.total : items.length) + ' total';
        setActiveFilter();

        if (!items.length) {
            results.innerHTML = ui.empty('No assigned requests found', 'No collection orders match the selected filter. New pickups dispatched to your organization will appear here.');
            pagination.innerHTML = '';
            return;
        }

        results.innerHTML = '<div class="overflow-x-auto"><table class="eco-table">' +
            '<thead><tr><th>Reference</th><th>Customer &amp; address</th><th>Pickup date</th><th>Slot</th><th class="text-right">Items</th><th>Status</th><th class="text-right">Action</th></tr></thead>' +
            '<tbody class="divide-y divide-slate-100 text-xs">' + items.map(row).join('') + '</tbody></table></div>';

        ui.pagination(meta, pagination, function (page) {
            state.page = page;
            load();
        });
    }

    function load() {
        results.innerHTML = ui.skeleton(5);
        pagination.innerHTML = '';
        api.get('/seller/assignments', { status: state.status, page: state.page }).then(render).catch(function (error) {
            ui.error(results, error, load);
        });
    }

    filters.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-status]');
        if (!button) return;
        state.status = button.getAttribute('data-status');
        state.page = 1;
        load();
    });

    load();
})();
