(function () {
    'use strict';

    const root = document.querySelector('[data-page="seller-history"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const results = document.getElementById('history-results');
    const pagination = document.getElementById('history-pagination');
    const total = document.getElementById('history-total');
    let page = 1;

    function row(assignment) {
        const request = assignment.pickup_request || {};
        const customer = request.customer || {};
        const items = request.items || [];
        const href = '/seller/requests/' + encodeURIComponent(assignment.uuid);

        const ref = request.reference_no || 'REQ';
        return '<tr class="hover:bg-slate-50/80 transition-colors">' +
            '<td class="font-bold"><a href="' + href + '" class="font-mono text-brand-800 hover:underline">' + ui.esc(ref) + '</a></td>' +
            '<td class="font-semibold text-slate-800">' + ui.esc(customer.name || 'Customer') + '</td>' +
            '<td class="text-slate-600 truncate max-w-[160px]">' + ui.esc(request.pickup_city || 'Not provided') + '</td>' +
            '<td class="font-bold text-right tabular-nums">' + items.length + '</td>' +
            '<td class="text-slate-500 whitespace-nowrap">' + ui.formatDate(assignment.updated_at) + '</td>' +
            '<td class="text-right"><a href="' + href + '" title="View log ' + ui.esc(ref) + '" aria-label="View log for ' + ui.esc(ref) + '" class="inline-flex w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 hover:bg-emerald-50/50 items-center justify-center transition-colors">' +
                '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a></td></tr>';
    }

    function render(response) {
        const items = response.data || [];
        const meta = response.meta && response.meta.pagination ? response.meta.pagination : null;
        total.textContent = (meta ? meta.total : items.length) + ' completed';

        if (!items.length) {
            results.innerHTML = ui.empty('No completed records yet', 'Pickups you mark as completed are archived here with their full chain-of-custody record.');
            pagination.innerHTML = '';
            return;
        }

        results.innerHTML = '<div class="overflow-x-auto"><table class="eco-table">' +
            '<thead><tr><th>Reference</th><th>Customer</th><th>City</th><th class="text-right">Items</th><th>Completed</th><th class="text-right">Details</th></tr></thead>' +
            '<tbody class="divide-y divide-slate-100 text-xs">' + items.map(row).join('') + '</tbody></table></div>';

        ui.pagination(meta, pagination, function (next) {
            page = next;
            load();
        });
    }

    function load() {
        results.innerHTML = ui.skeleton(5);
        pagination.innerHTML = '';
        api.get('/seller/history', { page: page }).then(render).catch(function (error) {
            ui.error(results, error, load);
        });
    }

    load();
})();
