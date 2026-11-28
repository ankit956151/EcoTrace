(function () {
    'use strict';

    const root = document.querySelector('[data-page="customer-history"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const results = document.getElementById('history-results');
    const pagination = document.getElementById('history-pagination');
    const total = document.getElementById('history-total');
    let page = 1;

    function card(request) {
        const date = ui.dateParts(request.updated_at);
        const items = request.items || [];
        const names = items.map(function (item) { return item.item_name; }).join(', ');
        const partner = request.active_assignment && request.active_assignment.partner
            ? request.active_assignment.partner.company_name : 'Accredited partner';

        return '<li><article class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 hover:bg-slate-50/60 transition-colors">' +
            '<div class="flex sm:flex-col items-center gap-2.5 sm:gap-0.5 shrink-0" aria-hidden="true">' +
                '<div class="sm:w-14 h-11 sm:h-auto px-3 sm:px-0 sm:py-2 rounded-xl bg-emerald-50 border border-emerald-100 flex sm:flex-col items-center justify-center">' +
                    '<span class="text-base sm:text-lg font-extrabold font-heading text-brand-800 leading-none tabular-nums">' + ui.esc(date.day) + '</span>' +
                    '<span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 leading-none sm:mt-0.5 ml-1.5 sm:ml-0">' + ui.esc(date.month) + '</span>' +
                '</div></div>' +
            '<div class="min-w-0 flex-1">' +
                '<div class="flex flex-wrap items-center gap-2"><span class="font-mono text-[11px] sm:text-xs font-bold text-brand-800">' + ui.esc(request.reference_no) + '</span>' + ui.badge('completed') + '</div>' +
                '<p class="mt-1.5 text-xs font-medium text-slate-700 truncate" title="' + ui.esc(names) + '">' + items.length + ' item(s) — ' + ui.esc(names || 'No items') + '</p>' +
                '<p class="mt-0.5 text-[11px] text-slate-500 truncate">Collected by <span class="font-semibold text-slate-700">' + ui.esc(partner) + '</span></p>' +
            '</div>' +
            '<a href="/customer/history/' + encodeURIComponent(request.uuid) + '/certificate" class="btn-primary text-xs whitespace-nowrap self-start sm:self-center shrink-0">View Certificate</a>' +
            '</article></li>';
    }

    function render(response) {
        const items = response.data || [];
        const meta = response.meta && response.meta.pagination ? response.meta.pagination : null;
        total.textContent = (meta ? meta.total : items.length) + ' total';

        if (!items.length) {
            results.innerHTML = ui.empty('No completed collections yet', 'Once your scheduled pickups are collected and verified by our partner facilities, your certificates will appear here.');
            pagination.innerHTML = '';
            return;
        }

        results.innerHTML = '<ul class="divide-y divide-slate-100">' + items.map(card).join('') + '</ul>';
        ui.pagination(meta, pagination, function (next) {
            page = next;
            load();
        });
    }

    function load() {
        results.innerHTML = ui.skeleton(4);
        pagination.innerHTML = '';
        api.get('/customer/history', { page: page }).then(render).catch(function (error) {
            ui.error(results, error, load);
        });
    }

    load();
})();
