(function () {
    'use strict';

    const root = document.querySelector('[data-page="customer-requests"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const results = document.getElementById('request-results');
    const pagination = document.getElementById('request-pagination');
    const total = document.getElementById('request-total');
    const filters = document.getElementById('request-filters');
    let state = { status: '', page: 1 };

    function card(request) {
        const date = ui.dateParts(request.preferred_date);
        const items = request.items || [];
        const names = items.map(function (item) { return item.item_name; }).join(', ');
        const partner = request.active_assignment && request.active_assignment.partner
            ? request.active_assignment.partner.company_name
            : null;
        const href = '/customer/requests/' + encodeURIComponent(request.uuid);

        return '<li><article class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 hover:bg-slate-50/60 transition-colors">' +
            '<div class="flex sm:flex-col items-center gap-2.5 sm:gap-0.5 shrink-0" aria-hidden="true">' +
                '<div class="sm:w-14 h-11 sm:h-auto px-3 sm:px-0 sm:py-2 rounded-xl bg-emerald-50 border border-emerald-100 flex sm:flex-col items-center justify-center">' +
                    '<span class="text-base sm:text-lg font-extrabold font-heading text-brand-800 leading-none tabular-nums">' + ui.esc(date.day) + '</span>' +
                    '<span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 leading-none sm:mt-0.5 ml-1.5 sm:ml-0">' + ui.esc(date.month) + '</span>' +
                '</div></div>' +
            '<div class="min-w-0 flex-1">' +
                '<div class="flex flex-wrap items-center gap-2">' +
                    '<a href="' + href + '" class="font-mono text-[11px] sm:text-xs font-bold text-brand-800 hover:underline">' + ui.esc(request.reference_no) + '</a>' +
                    ui.badge(request.current_status) +
                '</div>' +
                '<p class="mt-1.5 text-xs font-medium text-slate-700 truncate" title="' + ui.esc(names) + '">' + items.length + ' item(s) — ' + ui.esc(names || 'No items') + '</p>' +
                '<div class="mt-0.5 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-0.5 sm:gap-x-3 text-[11px] text-slate-500">' +
                    '<span class="truncate">' + ui.esc(request.preferred_time_slot || 'Anytime') + '</span>' +
                    '<span class="hidden sm:inline text-slate-300" aria-hidden="true">&middot;</span>' +
                    (partner ? '<span class="font-semibold text-brand-900 truncate">' + ui.esc(partner) + '</span>' : '<span class="italic text-slate-400 truncate">Partner not assigned yet</span>') +
                '</div></div>' +
            '<a href="' + href + '" class="btn-outline text-xs whitespace-nowrap self-start sm:self-center shrink-0">Details</a>' +
            '</article></li>';
    }

    function setActive() {
        filters.querySelectorAll('button[data-status]').forEach(function (button) {
            const active = button.getAttribute('data-status') === state.status;
            button.className = 'inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold whitespace-nowrap border transition-colors ' +
                (active ? 'bg-brand-700 border-brand-700 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700');
            if (active) button.setAttribute('aria-current', 'true'); else button.removeAttribute('aria-current');
        });
    }

    function render(response) {
        const requests = response.data || [];
        const meta = response.meta && response.meta.pagination ? response.meta.pagination : null;
        total.textContent = (meta ? meta.total : requests.length) + ' total';
        setActive();

        if (!requests.length) {
            results.innerHTML = ui.empty('No matching requests', 'Try a different status filter, or schedule a new pickup.');
            pagination.innerHTML = '';
            return;
        }

        results.innerHTML = '<ul class="divide-y divide-slate-100">' + requests.map(card).join('') + '</ul>';
        ui.pagination(meta, pagination, function (next) {
            state.page = next;
            load();
        });
    }

    function load() {
        results.innerHTML = ui.skeleton(4);
        pagination.innerHTML = '';
        api.get('/customer/requests', { status: state.status, page: state.page }).then(render).catch(function (error) {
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
