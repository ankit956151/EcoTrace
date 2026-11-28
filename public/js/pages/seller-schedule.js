(function () {
    'use strict';

    const root = document.querySelector('[data-page="seller-schedule"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const results = document.getElementById('schedule-results');
    const count = document.getElementById('schedule-count');
    const territory = document.getElementById('schedule-territory');

    function stop(assignment) {
        const request = assignment.pickup_request || {};
        const customer = request.customer || {};
        const date = ui.dateParts(request.preferred_date);
        const href = '/seller/requests/' + encodeURIComponent(assignment.uuid);
        const address = (request.pickup_address || 'Address pending') +
            (request.pickup_city ? ', ' + request.pickup_city : '') +
            (request.pickup_postal_code ? ' (' + request.pickup_postal_code + ')' : '');

        return '<li><article class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 hover:bg-slate-50/60 transition-colors">' +
            '<div class="flex sm:flex-col items-center gap-2.5 sm:gap-0.5 shrink-0" aria-hidden="true">' +
                '<div class="sm:w-14 h-11 sm:h-auto px-3 sm:px-0 sm:py-2 rounded-xl bg-emerald-50 border border-emerald-100 flex sm:flex-col items-center justify-center">' +
                    '<span class="text-base sm:text-lg font-extrabold font-heading text-brand-800 leading-none tabular-nums">' + ui.esc(date.day) + '</span>' +
                    '<span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 leading-none sm:mt-0.5 ml-1.5 sm:ml-0">' + ui.esc(date.month) + '</span>' +
                '</div></div>' +
            '<div class="min-w-0 flex-1">' +
                '<div class="flex flex-wrap items-center gap-2">' +
                    '<a href="' + href + '" class="font-mono text-[11px] sm:text-xs font-bold text-brand-800 hover:underline">' + ui.esc(request.reference_no || 'REQ') + '</a>' +
                    ui.badge(assignment.status) +
                '</div>' +
                '<p class="mt-1.5 text-xs font-semibold text-slate-800">' + ui.esc(address) + '</p>' +
                '<div class="mt-0.5 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-0.5 sm:gap-x-3 text-[11px] text-slate-500">' +
                    '<span>' + ui.esc(customer.name || 'Customer') + '</span>' +
                    '<span class="hidden sm:inline text-slate-300" aria-hidden="true">&middot;</span>' +
                    '<span>' + ui.esc(customer.phone || 'Phone not on file') + '</span>' +
                    '<span class="hidden sm:inline text-slate-300" aria-hidden="true">&middot;</span>' +
                    '<span class="font-semibold text-brand-800">Slot: ' + ui.esc(request.preferred_time_slot || 'Anytime') + '</span>' +
                '</div></div>' +
            '<a href="' + href + '" class="btn-primary text-xs whitespace-nowrap self-start sm:self-center shrink-0">Open stop' +
                '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a>' +
            '</article></li>';
    }

    function render(response) {
        const data = response.data || {};
        const schedule = data.schedule || [];
        count.textContent = (data.count || schedule.length) + ' stop(s)';

        const areas = (data.partner && data.partner.service_areas) || [];
        if (areas.length) {
            territory.textContent = 'Territory: ' + areas.join(', ');
            territory.classList.remove('hidden');
        }

        if (!schedule.length) {
            results.innerHTML = ui.empty('No scheduled stops', 'Accepted collection assignments with confirmed dates appear here, ordered by appointment date.');
            return;
        }

        results.innerHTML = '<ul class="divide-y divide-slate-100">' + schedule.map(stop).join('') + '</ul>';
    }

    function load() {
        results.innerHTML = ui.skeleton(4);
        api.get('/seller/schedule').then(render).catch(function (error) {
            ui.error(results, error, load);
        });
    }

    load();
})();
