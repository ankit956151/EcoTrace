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

        const ref = request.reference_no || 'REQ';
        return '<li><article class="px-4 sm:px-6 py-4 flex items-center justify-between gap-3 sm:gap-4 hover:bg-slate-50/70 transition-colors">' +
            '<div class="flex items-start sm:items-center gap-3 sm:gap-4 min-w-0 flex-1">' +
                '<div class="w-12 h-12 rounded-xl bg-emerald-50/80 border border-emerald-100 flex flex-col items-center justify-center shrink-0" aria-hidden="true">' +
                    '<span class="text-sm font-extrabold font-heading text-brand-800 leading-none tabular-nums">' + ui.esc(date.day) + '</span>' +
                    '<span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 leading-none mt-1">' + ui.esc(date.month.split(' ')[0]) + '</span>' +
                '</div>' +
                '<div class="min-w-0 flex-1">' +
                    '<div class="flex flex-wrap items-center gap-2">' +
                        '<a href="' + href + '" class="font-mono text-xs font-bold text-slate-900 hover:text-brand-700 hover:underline">' + ui.esc(ref) + '</a>' +
                        ui.badge(assignment.status) +
                    '</div>' +
                    '<p class="mt-1 text-xs sm:text-sm font-medium text-slate-800 line-clamp-2 sm:truncate">' + ui.esc(address) + '</p>' +
                    '<div class="mt-0.5 flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-xs text-slate-500">' +
                        '<span>' + ui.esc(customer.name || 'Customer') + '</span>' +
                        '<span class="text-slate-300" aria-hidden="true">&middot;</span>' +
                        '<span>' + ui.esc(customer.phone || 'Phone not on file') + '</span>' +
                        '<span class="text-slate-300" aria-hidden="true">&middot;</span>' +
                        '<span class="font-semibold text-brand-800">' + ui.esc(request.preferred_time_slot || 'Anytime') + '</span>' +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<a href="' + href + '" title="Open stop ' + ui.esc(ref) + '" aria-label="Open stop ' + ui.esc(ref) + '" class="w-11 h-11 sm:w-10 sm:h-10 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 hover:bg-emerald-50/50 flex items-center justify-center transition-colors shrink-0">' +
                '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>' +
            '</a>' +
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
