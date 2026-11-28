(function () {
    'use strict';

    const root = document.querySelector('[data-page="customer-dashboard"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const statsWrap = document.getElementById('customer-stats');
    const recent = document.getElementById('recent-requests');

    function requestCard(request) {
        const date = ui.dateParts(request.preferred_date);
        const items = request.items || [];
        const names = items.map(function (item) { return item.item_name; }).join(', ');
        const href = '/customer/requests/' + encodeURIComponent(request.uuid);
        const location = [request.pickup_city, request.pickup_postal_code].filter(Boolean).join(', ');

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
                '<p class="mt-0.5 text-[11px] text-slate-500 truncate">' + ui.esc(request.preferred_time_slot || 'Anytime') + ' · ' + ui.esc(location || 'Location pending') + '</p>' +
            '</div>' +
            '<a href="' + href + '" class="btn-outline text-xs whitespace-nowrap self-start sm:self-center shrink-0">Track</a>' +
            '</article></li>';
    }

    function render(data, me) {
        const stats = data.stats || {};
        const requests = data.requests || [];

        ui.setText('[data-bind="customer-name"]', (me && me.name) || '');
        ui.setText('[data-bind="total-requests"]', stats.total_requests || 0);
        ui.setText('[data-bind="active-requests"]', stats.active_requests || 0);
        ui.setText('[data-bind="completed-requests"]', stats.completed_requests || 0);

        statsWrap.innerHTML =
            ui.statCard('Total Requests', stats.total_requests || 0, 'Lifetime pickups', '', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2') +
            ui.statCard('Awaiting Review', stats.pending_requests || 0, 'Submitted & under review', 'text-amber-600', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z') +
            ui.statCard('In Progress', stats.scheduled_requests || 0, 'Assigned & on the way', 'text-blue-600', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z') +
            ui.statCard('Completed', stats.completed_requests || 0, 'Certificates on history', 'text-emerald-600', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z');

        if ((stats.completed_requests || 0) > 0) {
            document.getElementById('certificates-banner').classList.remove('hidden');
        }

        if (!requests.length) {
            recent.innerHTML = ui.empty('No pickups yet', 'You have not scheduled any e-waste collections. Book your first responsible pickup in minutes.');
            return;
        }

        recent.innerHTML = '<ul class="divide-y divide-slate-100">' + requests.slice(0, 5).map(requestCard).join('') + '</ul>';
    }

    function load() {
        recent.innerHTML = ui.skeleton(4);
        statsWrap.innerHTML = ui.skeleton(1);
        Promise.all([
            api.get('/customer/dashboard'),
            api.get('/auth/me').catch(function () { return null; })
        ]).then(function (results) {
            const me = results[1] && results[1].data ? results[1].data : null;
            render(results[0].data || {}, me);
        }).catch(function (error) {
            ui.error(recent, error, load);
        });
    }

    load();
})();
