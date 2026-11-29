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
    const territoryPill = document.getElementById('schedule-territory-pill');

    const params = new URLSearchParams(window.location.search);
    let state = { status: params.get('status') || '', page: 1 };

    const labels = {
        '': 'All Requests',
        offered: 'New Offers',
        accepted: 'Accepted',
        scheduled_pickups: 'Scheduled Pickups',
        in_transit: 'In Transit',
        collected: 'Collected',
        completed: 'Completed History',
        declined: 'Declined',
    };

    function row(assignment) {
        const request = assignment.pickup_request || {};
        const customer = (request.customer && request.customer.name) || 'Customer';
        const phone = (request.customer && request.customer.phone) || '';
        const items = (request.items || []).length;
        const address = request.pickup_address || 'Address pending';
        const city = request.pickup_city ? ', ' + request.pickup_city : '';
        const postal = request.pickup_postal_code ? ' - ' + request.pickup_postal_code : '';
        const date = ui.dateParts(request.preferred_date);
        const slot = request.preferred_time_slot || 'Flexible';
        const ref = request.reference_no || 'REQ-N/A';
        const href = '/seller/requests/' + encodeURIComponent(assignment.uuid);

        return '<li><article class="px-4 sm:px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-3 sm:gap-4 hover:bg-slate-50/80 transition-colors">' +
            '<div class="flex items-start gap-3 sm:gap-4 min-w-0 flex-1">' +
                '<div class="w-12 h-12 rounded-xl bg-emerald-50/80 border border-emerald-100 flex flex-col items-center justify-center shrink-0" aria-hidden="true">' +
                    '<span class="text-sm font-extrabold font-heading text-brand-800 leading-none tabular-nums">' + ui.esc(date.day) + '</span>' +
                    '<span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 leading-none mt-1">' + ui.esc(date.month.split(' ')[0]) + '</span>' +
                '</div>' +
                '<div class="min-w-0 flex-1 space-y-1">' +
                    '<div class="flex flex-wrap items-center gap-2">' +
                        '<a href="' + href + '" class="font-mono text-xs sm:text-sm font-bold text-brand-800 hover:text-brand-700 hover:underline">' + ui.esc(ref) + '</a>' +
                        ui.badge(assignment.status) +
                        '<span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">' + ui.esc(slot) + '</span>' +
                        '<span class="text-[11px] font-bold text-slate-600 tabular-nums">' + items + ' item line(s)</span>' +
                    '</div>' +
                    '<p class="text-xs sm:text-sm font-semibold text-slate-900 break-words">' + ui.esc(customer) + (phone ? ' <span class="font-normal text-slate-500">&middot; ' + ui.esc(phone) + '</span>' : '') + '</p>' +
                    '<p class="text-xs text-slate-600 break-words leading-relaxed">' + ui.esc(address + city + postal) + '</p>' +
                '</div>' +
            '</div>' +
            '<div class="flex items-center justify-between md:justify-end gap-3 shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">' +
                '<span class="text-xs font-semibold text-slate-500 md:text-right">' + ui.formatDate(request.preferred_date) + '</span>' +
                '<a href="' + href + '" title="Process order ' + ui.esc(ref) + '" aria-label="Process order ' + ui.esc(ref) + '" class="inline-flex items-center gap-1.5 px-4 min-h-[38px] rounded-full border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:border-brand-600 hover:text-brand-700 hover:bg-emerald-50/50 transition-colors shrink-0">' +
                    '<span>Open</span>' +
                    '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>' +
                '</a>' +
            '</div>' +
        '</article></li>';
    }

    function scheduleStop(assignment) {
        const request = assignment.pickup_request || {};
        const customer = request.customer || {};
        const date = ui.dateParts(request.preferred_date);
        const ref = request.reference_no || 'REQ';
        const href = '/seller/requests/' + encodeURIComponent(assignment.uuid);
        const address = (request.pickup_address || 'Address pending') +
            (request.pickup_city ? ', ' + request.pickup_city : '') +
            (request.pickup_postal_code ? ' (' + request.pickup_postal_code + ')' : '');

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
                    '<p class="mt-1 text-xs sm:text-sm font-medium text-slate-800 break-words leading-relaxed">' + ui.esc(address) + '</p>' +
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

    function setActiveFilter() {
        filters.querySelectorAll('button[data-status]').forEach(function (button) {
            const active = button.getAttribute('data-status') === state.status;
            button.className = 'inline-flex items-center px-3.5 min-h-[40px] rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition-colors cursor-pointer ' +
                (active ? 'bg-brand-700 border-brand-700 text-white shadow-xs' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-brand-700');
            if (active) button.setAttribute('aria-current', 'page'); else button.removeAttribute('aria-current');
        });
        heading.textContent = labels[state.status] || 'All Requests';
    }

    function renderSchedule(response) {
        const data = response.data || {};
        const schedule = data.schedule || [];
        const areas = (data.partner && data.partner.service_areas) || [];

        total.textContent = (data.count || schedule.length) + ' scheduled';
        setActiveFilter();
        pagination.innerHTML = '';

        if (territoryPill) {
            if (areas.length) {
                territoryPill.textContent = 'Territory: ' + areas.join(', ');
                territoryPill.classList.remove('hidden');
            } else {
                territoryPill.classList.add('hidden');
            }
        }

        if (!schedule.length) {
            results.innerHTML = ui.empty('No scheduled pickups', 'Accepted and in-transit pickups sorted by appointment date will appear here.');
            return;
        }

        results.innerHTML = '<ul class="divide-y divide-slate-100">' + schedule.map(scheduleStop).join('') + '</ul>';
    }

    function render(response) {
        const items = response.data || [];
        const meta = response.meta && response.meta.pagination ? response.meta.pagination : null;

        total.textContent = (meta ? meta.total : items.length) + ' total';
        if (territoryPill) territoryPill.classList.add('hidden');
        setActiveFilter();

        if (!items.length) {
            results.innerHTML = ui.empty('No assigned requests found', 'No collection orders match the selected filter.');
            pagination.innerHTML = '';
            return;
        }

        results.innerHTML = '<ul class="divide-y divide-slate-100">' + items.map(row).join('') + '</ul>';

        ui.pagination(meta, pagination, function (page) {
            state.page = page;
            load();
        });
    }

    function load() {
        results.innerHTML = ui.skeleton(5);
        pagination.innerHTML = '';

        if (state.status === 'scheduled_pickups') {
            api.get('/seller/schedule').then(renderSchedule).catch(function (error) {
                ui.error(results, error, load);
            });
            return;
        }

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
