(function () {
    'use strict';

    const root = document.querySelector('[data-page="customer-dashboard"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;

    const statsWrap = document.getElementById('customer-stats');
    const spotlightWrap = document.getElementById('active-order-spotlight');
    const recentWrap = document.getElementById('recent-requests');
    const filterButtons = document.querySelectorAll('[data-order-filter]');

    let allRequests = [];
    let currentFilter = 'all';

    const STAGES = [
        { label: 'Submitted', statuses: ['submitted', 'under_review'] },
        { label: 'Assigned', statuses: ['assigned', 'scheduled'] },
        { label: 'In Transit', statuses: ['in_transit'] },
        { label: 'Collected', statuses: ['collected', 'received', 'processing'] },
        { label: 'Done', statuses: ['completed'] }
    ];

    function stageIndex(status) {
        const s = String(status || '').toLowerCase();
        for (let i = 0; i < STAGES.length; i++) {
            if (STAGES[i].statuses.indexOf(s) !== -1) return i;
        }
        return -1;
    }

    function summaryTile(label, value, tone, iconPath, extraClass) {
        const tones = {
            neutral: 'bg-slate-100 text-slate-700',
            sky: 'bg-sky-50 text-sky-700',
            emerald: 'bg-emerald-50 text-brand-700'
        };

        return '<article class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs flex items-center justify-between gap-3 min-w-0 ' + (extraClass || '') + '">' +
            '<div class="min-w-0">' +
                '<p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">' + ui.esc(label) + '</p>' +
                '<p class="mt-1 text-2xl sm:text-3xl font-extrabold font-heading tracking-tight text-slate-900 tabular-nums">' + ui.esc(value) + '</p>' +
            '</div>' +
            '<span class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 ' + (tones[tone] || tones.neutral) + '" aria-hidden="true">' +
                '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="' + iconPath + '"></path></svg>' +
            '</span>' +
        '</article>';
    }

    function renderActiveTracker(requests) {
        if (!spotlightWrap) return;

        const activeOrder = requests.find(function (req) {
            const st = String(req.current_status || '').toLowerCase();
            return st !== 'completed' && st !== 'cancelled' && st !== 'rejected';
        });

        if (!activeOrder) {
            spotlightWrap.classList.add('hidden');
            spotlightWrap.innerHTML = '';
            return;
        }

        const idx = Math.max(0, stageIndex(activeOrder.current_status));
        const pct = Math.round((idx / (STAGES.length - 1)) * 100);
        const trackHref = '/customer/requests/' + encodeURIComponent(activeOrder.uuid) + '/track';
        const partnerName = activeOrder.active_assignment && activeOrder.active_assignment.partner
            ? (activeOrder.active_assignment.partner.company_name || activeOrder.active_assignment.partner.name)
            : null;

        const desktopNodes = STAGES.map(function (stage, i) {
            const reached = i <= idx;
            const current = i === idx;
            const dotClass = current
                ? 'bg-brand-700 text-white ring-4 ring-emerald-100'
                : (reached ? 'bg-brand-700 text-white' : 'bg-slate-200 text-slate-500');
            const textClass = current
                ? 'text-brand-800 font-bold'
                : (reached ? 'text-slate-700 font-semibold' : 'text-slate-400 font-medium');

            return '<div class="flex flex-col items-center text-center gap-1.5 relative z-10">' +
                '<span class="w-7 h-7 rounded-full text-[11px] font-bold flex items-center justify-center transition-colors ' + dotClass + '">' +
                    (reached && !current ? '&#10003;' : (i + 1)) +
                '</span>' +
                '<span class="text-[11px] leading-tight ' + textClass + '">' + ui.esc(stage.label) + '</span>' +
            '</div>';
        }).join('');

        const mobileNodes = STAGES.map(function (stage, i) {
            const reached = i <= idx;
            const current = i === idx;
            const dotClass = current
                ? 'bg-brand-700 text-white ring-4 ring-emerald-100'
                : (reached ? 'bg-brand-700 text-white' : 'bg-slate-200 text-slate-500');
            const textClass = current
                ? 'text-brand-800 font-bold'
                : (reached ? 'text-slate-700 font-semibold' : 'text-slate-400 font-medium');

            return '<li class="relative flex items-center gap-3 pb-3 last:pb-0">' +
                (i < STAGES.length - 1
                    ? '<span class="absolute left-3 top-6 bottom-0 w-0.5 ' + (i < idx ? 'bg-brand-700' : 'bg-slate-200') + '" aria-hidden="true"></span>'
                    : '') +
                '<span class="relative z-10 w-6 h-6 rounded-full text-[10px] font-bold flex items-center justify-center shrink-0 ' + dotClass + '">' +
                    (reached && !current ? '&#10003;' : (i + 1)) +
                '</span>' +
                '<span class="text-xs ' + textClass + '">' + ui.esc(stage.label) + (current ? ' · Current' : '') + '</span>' +
            '</li>';
        }).join('');

        spotlightWrap.classList.remove('hidden');
        spotlightWrap.innerHTML =
            '<div class="bg-white rounded-2xl border border-emerald-200/80 shadow-sm p-4 sm:p-6">' +
                '<div class="flex flex-wrap items-center justify-between gap-3">' +
                    '<div class="min-w-0 space-y-1">' +
                        '<div class="flex flex-wrap items-center gap-2">' +
                            '<span class="font-mono text-xs font-bold text-slate-900">' + ui.esc(activeOrder.reference_no) + '</span>' +
                            ui.badge(activeOrder.current_status) +
                        '</div>' +
                        '<p class="text-xs text-slate-500">' +
                            ui.esc(ui.formatDate(activeOrder.preferred_date)) +
                            (partnerName ? ' · ' + ui.esc(partnerName) : '') +
                        '</p>' +
                    '</div>' +
                    '<a href="' + trackHref + '" title="Track live progress" aria-label="Track order ' + ui.esc(activeOrder.reference_no) + '" class="inline-flex items-center gap-1.5 px-4 min-h-[44px] sm:min-h-[40px] rounded-full bg-emerald-50 text-brand-800 hover:bg-brand-700 hover:text-white text-xs font-semibold transition-colors shrink-0">' +
                        '<span>Track</span>' +
                        '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>' +
                    '</a>' +
                '</div>' +

                '<!-- Mobile vertical stepper (< 640px) -->' +
                '<ol class="sm:hidden mt-4 pt-4 border-t border-slate-100">' + mobileNodes + '</ol>' +

                '<!-- Tablet/Desktop horizontal stepper (>= 640px) -->' +
                '<div class="hidden sm:block relative mt-6">' +
                    '<div class="absolute top-3.5 left-8 right-8 h-0.5 bg-slate-200" aria-hidden="true">' +
                        '<div class="h-full bg-brand-700 transition-all duration-300" style="width:' + pct + '%"></div>' +
                    '</div>' +
                    '<div class="grid grid-cols-5 gap-2">' + desktopNodes + '</div>' +
                '</div>' +
            '</div>';
    }

    function miniDots(status) {
        const normalized = String(status || '').toLowerCase();
        if (normalized === 'cancelled' || normalized === 'rejected') return '';
        const idx = Math.max(0, stageIndex(normalized));
        const dots = STAGES.map(function (_, i) {
            return '<span class="w-4 h-1 rounded-full ' + (i <= idx ? 'bg-brand-700' : 'bg-slate-200') + '"></span>';
        }).join('');
        return '<div class="mt-2 flex items-center gap-1" aria-hidden="true">' + dots + '</div>';
    }

    function orderRow(request) {
        const date = ui.dateParts(request.preferred_date);
        const items = request.items || [];
        const names = items.map(function (item) { return item.item_name; }).join(', ');
        const href = '/customer/requests/' + encodeURIComponent(request.uuid);
        const trackHref = href + '/track';
        const isCompleted = String(request.current_status || '').toLowerCase() === 'completed';

        return '<li><article class="px-4 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 hover:bg-slate-50/70 transition-colors">' +
            '<div class="flex items-start sm:items-center gap-3 sm:gap-4 min-w-0 flex-1">' +
                '<div class="w-12 h-12 rounded-xl bg-emerald-50/80 border border-emerald-100 flex flex-col items-center justify-center shrink-0" aria-hidden="true">' +
                    '<span class="text-sm font-extrabold font-heading text-brand-800 leading-none tabular-nums">' + ui.esc(date.day) + '</span>' +
                    '<span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 leading-none mt-1">' + ui.esc(date.month.split(' ')[0]) + '</span>' +
                '</div>' +
                '<div class="min-w-0 flex-1">' +
                    '<div class="flex flex-wrap items-center gap-2">' +
                        '<a href="' + href + '" class="font-mono text-xs font-bold text-slate-900 hover:text-brand-700 hover:underline">' + ui.esc(request.reference_no) + '</a>' +
                        ui.badge(request.current_status) +
                    '</div>' +
                    '<p class="mt-1 text-xs sm:text-sm font-medium text-slate-700 line-clamp-2 sm:truncate" title="' + ui.esc(names) + '">' +
                        items.length + ' item(s) — ' + ui.esc(names || 'No items') +
                    '</p>' +
                    miniDots(request.current_status) +
                '</div>' +
            '</div>' +
            '<div class="flex items-center justify-end gap-2 shrink-0 pl-15 sm:pl-0">' +
                (!isCompleted
                    ? '<a href="' + trackHref + '" title="Track order" aria-label="Track order ' + ui.esc(request.reference_no) + '" class="w-11 h-11 sm:w-10 sm:h-10 rounded-full border border-slate-200 text-slate-600 hover:border-brand-600 hover:text-brand-700 flex items-center justify-center transition-colors">' +
                        '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>' +
                      '</a>'
                    : '') +
                '<a href="' + href + '" title="Order details" aria-label="View details for ' + ui.esc(request.reference_no) + '" class="w-11 h-11 sm:w-10 sm:h-10 rounded-full border border-slate-200 text-slate-600 hover:border-brand-600 hover:text-brand-700 flex items-center justify-center transition-colors">' +
                    '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>' +
                '</a>' +
            '</div>' +
        '</article></li>';
    }

    function renderRecentOrders() {
        if (!recentWrap) return;

        const filtered = allRequests.filter(function (req) {
            const st = String(req.current_status || '').toLowerCase();
            if (currentFilter === 'completed') return st === 'completed';
            if (currentFilter === 'active') return st !== 'completed' && st !== 'cancelled' && st !== 'rejected';
            return true;
        });

        if (!allRequests.length) {
            recentWrap.innerHTML =
                '<div class="py-12 px-6 text-center">' +
                    '<p class="text-sm font-semibold text-slate-800">No orders yet</p>' +
                    '<p class="mt-1 text-xs text-slate-500">Schedule a pickup to recycle your electronics responsibly.</p>' +
                    '<a href="/customer/requests/create" class="btn-primary btn-sm rounded-full mt-4">New Pickup</a>' +
                '</div>';
            return;
        }

        if (!filtered.length) {
            recentWrap.innerHTML = ui.empty('No matching orders', 'Try switching the filter to see your other orders.');
            return;
        }

        recentWrap.innerHTML = '<ul class="divide-y divide-slate-100">' + filtered.slice(0, 6).map(orderRow).join('') + '</ul>';
    }

    function bindFilters() {
        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                currentFilter = btn.getAttribute('data-order-filter') || 'all';
                filterButtons.forEach(function (other) {
                    const active = other === btn;
                    other.setAttribute('aria-pressed', active ? 'true' : 'false');
                    if (active) {
                        other.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
                        other.classList.remove('text-slate-600');
                    } else {
                        other.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                        other.classList.add('text-slate-600');
                    }
                });
                renderRecentOrders();
            });
        });
    }

    function render(data, me) {
        const stats = data.stats || {};
        allRequests = data.requests || [];

        ui.setText('[data-bind="customer-name"]', (me && me.name) || 'Customer');
        ui.setText('[data-bind="total-weight"]', ui.formatWeight(stats.total_weight_kg || 0));
        ui.setText('[data-bind="total-items"]', stats.total_items || 0);

        statsWrap.innerHTML =
            summaryTile('Orders Sent', stats.total_requests || 0, 'neutral', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4') +
            summaryTile('In Progress', stats.active_requests || 0, 'sky', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z') +
            summaryTile('Completed', stats.completed_requests || 0, 'emerald', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'col-span-2 sm:col-span-1');

        renderActiveTracker(allRequests);
        renderRecentOrders();
    }

    function load() {
        recentWrap.innerHTML = ui.skeleton(4);
        statsWrap.innerHTML = ui.skeleton(1);

        Promise.all([
            api.get('/customer/dashboard'),
            api.get('/auth/me').catch(function () { return null; })
        ]).then(function (results) {
            const me = results[1] && results[1].data ? results[1].data : null;
            render(results[0].data || {}, me);
        }).catch(function (error) {
            ui.error(recentWrap, error, load);
        });
    }

    bindFilters();
    load();
})();
