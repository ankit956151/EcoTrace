(function () {
    'use strict';

    const root = document.querySelector('[data-page="seller-dashboard"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const list = document.getElementById('seller-assignments');
    const statsWrap = document.getElementById('seller-stats');
    const pipelineWrap = document.getElementById('seller-pipeline-chart');
    const monthlyWrap = document.getElementById('seller-monthly-chart');
    const recentWrap = document.getElementById('seller-recent-completed');

    function setText(name, value) {
        ui.setText('[data-bind="' + name + '"]', value);
    }

    function kpiTile(label, value, subtitle, tone, iconPath) {
        return '<article class="bg-white rounded-lg border border-slate-200 hover:border-slate-300 transition-colors p-4 sm:p-5 flex items-start justify-between gap-3 min-w-0">' +
            '<div class="min-w-0 flex-1">' +
                '<p class="text-xs font-medium text-slate-500">' + ui.esc(label) + '</p>' +
                '<p class="mt-1.5 text-2xl font-semibold font-heading tracking-tight text-slate-900 tabular-nums">' + ui.esc(value) + '</p>' +
                '<p class="mt-1 text-xs text-slate-500 break-words">' + ui.esc(subtitle) + '</p>' +
            '</div>' +
            '<span class="w-8 h-8 rounded-md bg-slate-50 border border-slate-200/80 text-slate-600 flex items-center justify-center shrink-0" aria-hidden="true">' +
                '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="' + iconPath + '"></path></svg>' +
            '</span>' +
        '</article>';
    }

    function renderPipelineChart(reports) {
        const breakdown = reports.status_breakdown || {};
        const total = Math.max(0, parseInt(reports.total_assignments, 10) || 0);
        const safeTotal = Math.max(1, total);
        const completionRate = parseInt(reports.completion_rate, 10) || 0;

        const badge = document.getElementById('report-total-badge');
        if (badge) badge.textContent = total + ' total';

        const activeCount = (breakdown.accepted || 0) + (breakdown.in_transit || 0) + (breakdown.collected || 0);
        const segments = [
            { label: 'Completed', count: breakdown.completed || 0, color: '#15803D', bar: 'bg-brand-700' },
            { label: 'Active Logistics', count: activeCount, color: '#0EA5E9', bar: 'bg-sky-500' },
            { label: 'New Offers', count: breakdown.offered || 0, color: '#F59E0B', bar: 'bg-amber-500' },
            { label: 'Declined', count: breakdown.declined || 0, color: '#94A3B8', bar: 'bg-slate-400' }
        ];

        const circ = 2 * Math.PI * 38; // ~238.76
        let offset = 0;
        const arcs = segments.map(function (seg) {
            if (!seg.count) return '';
            const len = (seg.count / safeTotal) * circ;
            const svg = '<circle cx="48" cy="48" r="38" fill="none" stroke="' + seg.color + '" stroke-width="11" ' +
                'stroke-dasharray="' + len.toFixed(2) + ' ' + circ.toFixed(2) + '" stroke-dashoffset="-' + offset.toFixed(2) + '"></circle>';
            offset += len;
            return svg;
        }).join('');

        const bars = segments.map(function (seg) {
            const pct = total > 0 ? Math.round((seg.count / safeTotal) * 100) : 0;
            return '<div class="space-y-1">' +
                '<div class="flex items-center justify-between gap-2 text-xs">' +
                    '<span class="font-medium text-slate-700 flex items-center gap-2">' +
                        '<span class="w-2 h-2 rounded-xs ' + seg.bar + ' shrink-0"></span>' +
                        ui.esc(seg.label) +
                    '</span>' +
                    '<span class="font-semibold text-slate-900 tabular-nums">' + seg.count + ' <span class="text-slate-400 font-normal">(' + pct + '%)</span></span>' +
                '</div>' +
                '<div class="h-2 rounded-sm bg-slate-100 overflow-hidden">' +
                    '<div class="h-full rounded-sm ' + seg.bar + '" style="width: ' + pct + '%;"></div>' +
                '</div>' +
            '</div>';
        }).join('');

        pipelineWrap.innerHTML =
            '<div class="flex flex-col sm:flex-row items-center gap-6">' +
                '<div class="relative w-32 h-32 shrink-0">' +
                    '<svg viewBox="0 0 96 96" class="w-full h-full -rotate-90" role="img" aria-label="Assignment pipeline completion chart">' +
                        '<circle cx="48" cy="48" r="38" fill="none" stroke="#F1F5F9" stroke-width="10"></circle>' +
                        arcs +
                    '</svg>' +
                    '<div class="absolute inset-0 flex flex-col items-center justify-center text-center">' +
                        '<span class="text-xl font-semibold font-heading text-slate-900 tabular-nums leading-none">' + completionRate + '%</span>' +
                        '<span class="text-[11px] font-medium text-slate-500 mt-1">Done</span>' +
                    '</div>' +
                '</div>' +
                '<div class="flex-1 w-full space-y-3 min-w-0">' + bars + '</div>' +
            '</div>';
    }

    function renderMonthlyChart(reports) {
        const months = reports.monthly_trend || [];
        if (!months.length) {
            monthlyWrap.innerHTML = ui.empty('No trend data', 'Monthly collection volume will appear once orders are assigned.');
            return;
        }

        const maxVal = Math.max(1, months.reduce(function (m, item) {
            return Math.max(m, item.assigned || 0, item.completed || 0);
        }, 0));

        const cols = months.map(function (m) {
            const assignedPct = m.assigned > 0 ? Math.max(12, Math.round((m.assigned / maxVal) * 100)) : 6;
            const completedPct = m.completed > 0 ? Math.max(12, Math.round((m.completed / maxVal) * 100)) : 6;

            return '<div class="relative z-10 flex-1 min-w-0 flex flex-col items-center gap-2 group">' +
                '<div class="w-full h-36 flex items-end justify-center gap-1.5 px-1 pb-0.5">' +
                    '<div class="w-3 sm:w-4 rounded-t-sm transition-colors ' + (m.assigned > 0 ? 'bg-emerald-200 group-hover:bg-emerald-300' : 'bg-slate-200') + '" ' +
                        'style="height: ' + assignedPct + '%;" ' +
                        'title="' + ui.esc(m.full_label + ': ' + m.assigned + ' assigned') + '"></div>' +
                    '<div class="w-3 sm:w-4 rounded-t-sm transition-colors ' + (m.completed > 0 ? 'bg-brand-700 group-hover:bg-brand-800' : 'bg-slate-200') + '" ' +
                        'style="height: ' + completedPct + '%;" ' +
                        'title="' + ui.esc(m.full_label + ': ' + m.completed + ' completed') + '"></div>' +
                '</div>' +
                '<div class="text-center">' +
                    '<p class="text-[11px] font-medium text-slate-700">' + ui.esc(m.label) + '</p>' +
                    '<p class="text-[10px] text-slate-500 tabular-nums">' + m.completed + '/' + m.assigned + '</p>' +
                '</div>' +
            '</div>';
        }).join('');

        monthlyWrap.innerHTML =
            '<div class="relative grid grid-cols-6 gap-2 sm:gap-3 items-end">' +
                '<div class="col-span-6 absolute inset-x-0 top-0 bottom-10 flex flex-col justify-between pointer-events-none" aria-hidden="true">' +
                    '<div class="border-b border-dashed border-slate-200/70 w-full"></div>' +
                    '<div class="border-b border-dashed border-slate-200/70 w-full"></div>' +
                    '<div class="border-b border-slate-200 w-full"></div>' +
                '</div>' +
                cols +
            '</div>' +
            '<div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">' +
                '<span>Total items processed: <strong class="font-semibold text-slate-900 tabular-nums">' + (reports.total_items_processed || 0) + ' unit(s)</strong></span>' +
                '<span>Total weight collected: <strong class="font-semibold text-brand-700 tabular-nums">' + (reports.total_weight_kg || 0) + ' kg</strong></span>' +
            '</div>';
    }

    function renderRecentCompleted(reports) {
        const items = reports.recent_completed || [];
        if (!items.length) {
            recentWrap.innerHTML = '<div class="p-5 text-center text-xs text-slate-500">Completed pickups will appear here once finalized.</div>';
            return;
        }

        recentWrap.innerHTML = '<ul class="divide-y divide-slate-100">' + items.map(function (item) {
            const href = '/seller/requests/' + encodeURIComponent(item.uuid);
            return '<li>' +
                '<a href="' + href + '" class="px-4 sm:px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/80 transition-colors">' +
                    '<div class="min-w-0">' +
                        '<p class="font-mono text-xs font-bold text-slate-900">' + ui.esc(item.reference_no) + '</p>' +
                        '<p class="text-[11px] text-slate-500 mt-0.5 break-words">' + ui.esc(item.customer_name) + ' &middot; ' + ui.esc(item.city) + '</p>' +
                    '</div>' +
                    '<div class="text-right shrink-0">' +
                        '<span class="inline-block text-xs font-extrabold text-brand-700 tabular-nums">' + ui.esc(item.weight_kg) + ' kg</span>' +
                        '<span class="block text-[10px] text-slate-400 tabular-nums">' + ui.formatDate(item.completed_at) + '</span>' +
                    '</div>' +
                '</a>' +
            '</li>';
        }).join('') + '</ul>';
    }

    function assignmentRow(assignment) {
        const request = assignment.pickup_request || {};
        const items = request.items || [];
        const customer = (request.customer && request.customer.name) || 'Customer';
        const date = ui.dateParts(request.preferred_date);
        const address = request.pickup_address || 'Address pending';
        const city = request.pickup_city || 'City not provided';
        const postal = request.pickup_postal_code ? ' - ' + request.pickup_postal_code : '';
        const slot = request.preferred_time_slot || 'Flexible slot';
        const ref = request.reference_no || 'REQ-N/A';
        const href = '/seller/requests/' + encodeURIComponent(assignment.uuid);

        return '<li>' +
            '<article class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 hover:bg-slate-50/70 transition-colors duration-150">' +
                '<div class="flex items-start gap-3 sm:gap-4 min-w-0 flex-1">' +
                    '<div class="w-11 h-11 rounded-md bg-slate-50 border border-slate-200 flex flex-col items-center justify-center shrink-0" aria-hidden="true">' +
                        '<span class="text-sm font-semibold font-heading text-slate-900 leading-none tabular-nums">' + ui.esc(date.day) + '</span>' +
                        '<span class="text-[10px] font-medium uppercase tracking-wider text-slate-500 leading-none mt-1">' + ui.esc(date.month.split(' ')[0]) + '</span>' +
                    '</div>' +
                    '<div class="min-w-0 flex-1 space-y-1">' +
                        '<div class="flex flex-wrap items-center gap-2">' +
                            '<a href="' + href + '" class="font-mono text-xs font-semibold text-brand-800 hover:underline">' + ui.esc(ref) + '</a>' +
                            ui.badge(assignment.status) +
                            '<span class="text-[11px] font-medium text-slate-500">' + ui.esc(slot) + '</span>' +
                        '</div>' +
                        '<p class="text-xs sm:text-sm font-medium text-slate-900 break-words">' + ui.esc(customer) + ' &middot; <span class="font-normal text-slate-600">' + items.length + ' item line(s)</span></p>' +
                        '<p class="text-xs text-slate-500 break-words leading-relaxed">' + ui.esc(address + ', ' + city + postal) + '</p>' +
                    '</div>' +
                '</div>' +
                '<div class="flex items-center justify-end shrink-0">' +
                    '<a href="' + href + '" class="inline-flex items-center gap-1.5 px-3 h-8 rounded-md border border-slate-200 bg-white text-xs font-medium text-slate-700 hover:border-slate-300 hover:bg-slate-50 transition-colors">' +
                        '<span>Manage</span>' +
                        '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>' +
                    '</a>' +
                '</div>' +
            '</article></li>';
    }

    function render(data) {
        const partner = data.partner || {};
        const stats = data.stats || {};
        const reports = data.reports || {};
        const assignments = data.assignments || [];
        const areas = partner.service_areas || [];

        setText('company-name', partner.company_name || 'Collection Partner');
        setText('registration-number', partner.registration_number || 'not submitted');
        setText('service-areas', areas.length ? areas.join(', ') : 'not set');

        const areasWrap = document.getElementById('compliance-areas-list');
        if (areasWrap) {
            areasWrap.innerHTML = areas.length
                ? areas.map(function (area) {
                    return '<span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium text-[11px] border border-slate-200">' + ui.esc(area) + '</span>';
                }).join('')
                : '<span class="text-slate-400">Not assigned yet</span>';
        }

        const docApprovedEl = document.getElementById('dash-docs-approved');
        const docPendingEl = document.getElementById('dash-docs-pending');
        const docRejectedEl = document.getElementById('dash-docs-rejected');
        if (docApprovedEl) docApprovedEl.textContent = stats.documents_approved || 0;
        if (docPendingEl) docPendingEl.textContent = stats.documents_pending || 0;
        if (docRejectedEl) docRejectedEl.textContent = stats.documents_rejected || 0;

        document.querySelectorAll('[data-bind="verification-badge"]').forEach(function (el) {
            el.innerHTML = ui.badge(partner.verification_status || 'pending');
        });

        if (partner.verification_status !== 'verified') {
            const notice = document.getElementById('verification-notice');
            if (notice) notice.classList.remove('hidden');
        }

        statsWrap.removeAttribute('aria-busy');
        statsWrap.innerHTML =
            kpiTile('Pending Offers', stats.pending_offers || 0, 'Awaiting partner acceptance', 'amber', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z') +
            kpiTile('Active Pickups', stats.active_pickups || 0, 'Accepted, en route & collected', 'sky', 'M13 10V3L4 14h7v7l9-11h-7z') +
            kpiTile('Completed', stats.completed_pickups || 0, (reports.completion_rate || 0) + '% completion rate', 'emerald', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z') +
            kpiTile('Weight Diverted', (reports.total_weight_kg || 0) + ' kg', (reports.total_items_processed || 0) + ' item(s) processed', 'slate', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4');

        renderPipelineChart(reports);
        renderMonthlyChart(reports);
        renderRecentCompleted(reports);

        if (!assignments.length) {
            list.innerHTML = ui.empty('No active assignments', 'You currently have no collection orders assigned. New requests appear here once dispatched.');
            return;
        }

        list.innerHTML = '<ul class="divide-y divide-slate-100">' + assignments.map(assignmentRow).join('') + '</ul>';
    }

    function load() {
        list.innerHTML = ui.skeleton(4);
        statsWrap.innerHTML = ui.skeleton(1);
        pipelineWrap.innerHTML = ui.skeleton(2);
        monthlyWrap.innerHTML = ui.skeleton(2);
        recentWrap.innerHTML = ui.skeleton(2);

        api.get('/seller/dashboard').then(function (response) {
            render(response.data || {});
        }).catch(function (error) {
            statsWrap.removeAttribute('aria-busy');
            statsWrap.innerHTML = '';
            pipelineWrap.innerHTML = '';
            monthlyWrap.innerHTML = '';
            recentWrap.innerHTML = '';
            ui.error(list, error, load);
        });
    }

    load();
})();
