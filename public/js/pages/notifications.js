(function () {
    'use strict';

    const root = document.querySelector('[data-page="seller-notifications"], [data-page="customer-notifications"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const scope = root.getAttribute('data-page') === 'seller-notifications' ? '/seller' : '/customer';
    const list = document.getElementById('notification-list');
    const pagination = document.getElementById('notification-pagination');
    const unread = document.getElementById('notification-unread');
    let page = 1;

    function iconFor(type) {
        if (type === 'CollectionCompletedNotification') {
            return '<svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
        }
        if (type === 'PartnerAssignedNotification') {
            return '<svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>';
        }
        return '<svg class="w-5 h-5 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>';
    }

    function item(notification) {
        const data = notification.data || {};
        const read = !!notification.read_at;
        return '<li class="' + (read ? '' : 'bg-emerald-50/40') + '">' +
            '<article class="p-4 sm:p-5 flex items-start gap-3.5">' +
                '<span class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0">' + iconFor(notification.type) + '</span>' +
                '<div class="min-w-0 flex-1">' +
                    '<div class="flex flex-wrap items-center gap-2">' +
                        '<h3 class="text-sm font-bold text-slate-900">' + ui.esc(data.title || notification.type || 'Notification') + '</h3>' +
                        (read ? '' : '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-700 text-white">New</span>') +
                    '</div>' +
                    '<p class="mt-1 text-xs text-slate-600">' + ui.esc(data.message || '') + '</p>' +
                    '<div class="mt-2 flex flex-wrap items-center gap-3 text-[11px] text-slate-500">' +
                        '<span>' + ui.formatDateTime(notification.created_at) + '</span>' +
                        (data.reference_no ? '<span class="font-mono font-semibold text-slate-700">' + ui.esc(data.reference_no) + '</span>' : '') +
                        (data.status ? ui.badge(data.status) : '') +
                    '</div>' +
                '</div>' +
                '<div class="flex items-center gap-2 shrink-0">' +
                    (read ? '' : '<button type="button" title="Mark as read" aria-label="Mark notification as read" class="w-9 h-9 rounded-full border border-emerald-200 bg-emerald-50 text-brand-700 hover:bg-brand-700 hover:text-white flex items-center justify-center transition-colors cursor-pointer" data-read="' + ui.esc(notification.id) + '">' +
                        '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></button>') +
                    (data.url && /^\/(?!\/)/.test(data.url) ? '<a href="' + ui.esc(data.url) + '" title="Open notification" aria-label="Open notification" class="w-9 h-9 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-brand-600 hover:text-brand-700 flex items-center justify-center transition-colors">' +
                        '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a>' : '') +
                '</div>' +
            '</article></li>';
    }

    function render(response) {
        const items = response.data || [];
        const meta = response.meta || {};
        unread.textContent = (meta.unread_count || 0) + ' unread';

        if (!items.length) {
            list.innerHTML = ui.empty('No notifications yet', 'When dispatch assigns you work or an admin updates your account, the alert will appear here.');
            pagination.innerHTML = '';
            return;
        }

        list.innerHTML = '<ul class="divide-y divide-slate-100">' + items.map(item).join('') + '</ul>';
        ui.pagination(meta.pagination, pagination, function (next) {
            page = next;
            load();
        });
    }

    function load() {
        list.innerHTML = ui.skeleton(4);
        pagination.innerHTML = '';
        api.get(scope + '/notifications', { page: page }).then(render).catch(function (error) {
            ui.error(list, error, load);
        });
    }

    list.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-read]');
        if (!button) return;
        api.post(scope + '/notifications/' + encodeURIComponent(button.getAttribute('data-read')) + '/read').then(function () {
            load();
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
        });
    });

    load();
})();
