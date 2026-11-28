(function () {
    'use strict';

    const root = document.querySelector('[data-page="seller-dashboard"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const list = document.getElementById('seller-assignments');
    const statsWrap = document.getElementById('seller-stats');

    function setText(name, value) {
        ui.setText('[data-bind="' + name + '"]', value);
    }

    function assignmentRow(assignment) {
        const request = assignment.pickup_request || {};
        const items = request.items || [];
        const customer = (request.customer && request.customer.name) || 'Customer';
        const date = ui.dateParts(request.preferred_date);
        const address = request.pickup_address || 'Address pending';
        const city = request.pickup_city || 'City not provided';
        const postal = request.pickup_postal_code ? ' - ' + request.pickup_postal_code : '';
        const href = '/seller/requests/' + encodeURIComponent(assignment.uuid);

        return '<li>' +
            '<article class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 hover:bg-slate-50/60 transition-colors">' +
                '<div class="flex sm:flex-col items-center gap-2.5 sm:gap-0.5 shrink-0" aria-hidden="true">' +
                    '<div class="sm:w-14 h-11 sm:h-auto px-3 sm:px-0 sm:py-2 rounded-xl bg-emerald-50 border border-emerald-100 flex sm:flex-col items-center justify-center">' +
                        '<span class="text-base sm:text-lg font-extrabold font-heading text-brand-800 leading-none tabular-nums">' + ui.esc(date.day) + '</span>' +
                        '<span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 leading-none sm:mt-0.5 ml-1.5 sm:ml-0">' + ui.esc(date.month) + '</span>' +
                    '</div>' +
                '</div>' +
                '<div class="min-w-0 flex-1">' +
                    '<div class="flex flex-wrap items-center gap-2">' +
                        '<a href="' + href + '" class="font-mono text-[11px] sm:text-xs font-bold text-brand-800 hover:underline">' + ui.esc(request.reference_no || 'REQ-N/A') + '</a>' +
                        ui.badge(assignment.status) +
                    '</div>' +
                    '<p class="mt-1.5 text-xs font-medium text-slate-700 truncate">' + items.length + ' item(s) &middot; ' + ui.esc(customer) + '</p>' +
                    '<div class="mt-0.5 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-0.5 sm:gap-x-3 text-[11px] text-slate-500">' +
                        '<span class="truncate">' + ui.esc(address) + '</span>' +
                        '<span class="hidden sm:inline text-slate-300" aria-hidden="true">&middot;</span>' +
                        '<span class="truncate">' + ui.esc(city + postal) + '</span>' +
                    '</div>' +
                '</div>' +
                '<a href="' + href + '" class="btn-outline text-xs whitespace-nowrap self-start sm:self-center shrink-0">Manage' +
                    '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>' +
                '</a>' +
            '</article></li>';
    }

    function render(data) {
        const partner = data.partner || {};
        const stats = data.stats || {};
        const assignments = data.assignments || [];

        setText('company-name', partner.company_name || 'Collection Partner');
        setText('registration-number', partner.registration_number || 'not submitted');
        setText('service-areas', (partner.service_areas && partner.service_areas.length) ? partner.service_areas.join(', ') : 'not set');

        const badgeTarget = document.querySelector('[data-bind="verification-badge"]');
        if (badgeTarget) badgeTarget.innerHTML = ui.badge(partner.verification_status || 'pending');

        setText('pending-offers', stats.pending_offers || 0);
        setText('active-pickups', stats.active_pickups || 0);
        setText('completed-pickups', stats.completed_pickups || 0);

        if (partner.verification_status !== 'verified') {
            const notice = document.getElementById('verification-notice');
            if (notice) notice.classList.remove('hidden');
        }

        statsWrap.removeAttribute('aria-busy');
        statsWrap.innerHTML =
            ui.statCard('Pending Offers', stats.pending_offers || 0, 'Awaiting your decision', 'text-purple-600', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z') +
            ui.statCard('Active Pickups', stats.active_pickups || 0, 'Accepted & in progress', 'text-blue-600', 'M13 10V3L4 14h7v7l9-11h-7z') +
            ui.statCard('Completed Handover', stats.completed_pickups || 0, 'Recycled at facility', 'text-emerald-600', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z') +
            ui.statCard('Compliance', partner.verification_status ? partner.verification_status.charAt(0).toUpperCase() + partner.verification_status.slice(1) : 'Pending', 'Accreditation state', 'text-emerald-600', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z');

        if (!assignments.length) {
            list.innerHTML = ui.empty('No active assignments', 'You currently have no collection orders assigned. New requests appear here once the central administrator dispatches them to your organization.');
            return;
        }

        list.innerHTML = '<ul class="divide-y divide-slate-100">' + assignments.map(assignmentRow).join('') + '</ul>';
    }

    function load() {
        list.innerHTML = ui.skeleton(4);
        statsWrap.innerHTML = ui.skeleton(1);
        api.get('/seller/dashboard').then(function (response) {
            render(response.data || {});
        }).catch(function (error) {
            statsWrap.removeAttribute('aria-busy');
            statsWrap.innerHTML = '';
            ui.error(list, error, load);
        });
    }

    load();
})();
