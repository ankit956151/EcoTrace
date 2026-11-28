(function () {
    'use strict';

    const root = document.querySelector('[data-page="seller-profile"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const form = document.getElementById('seller-profile-form');

    function initials(value) {
        return String(value || 'PA').trim().split(/\s+/).slice(0, 2).map(function (word) {
            return word.charAt(0).toUpperCase();
        }).join('') || 'PA';
    }

    function fill(user, partner) {
        document.getElementById('profile-monogram').textContent = initials(partner.company_name || user.name);
        document.getElementById('summary-heading').textContent = partner.company_name || user.name || 'Partner';
        document.getElementById('profile-email').textContent = user.email || '';
        document.getElementById('profile-badge').innerHTML = ui.badge(partner.verification_status || 'pending');
        document.getElementById('profile-registration').textContent = partner.registration_number || 'Not submitted';
        document.getElementById('profile-since').textContent = ui.formatDate(user.created_at);

        const areas = partner.service_areas || [];
        document.getElementById('profile-areas').innerHTML = areas.length
            ? '<div class="flex flex-wrap gap-1.5">' + areas.map(function (area) {
                return '<span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium text-[11px] border border-slate-200">' + ui.esc(area) + '</span>';
            }).join('') + '</div>'
            : '<span class="text-slate-500">Set by admin during verification</span>';

        form.elements.company_name.value = partner.company_name || '';
        form.elements.registration_number.value = partner.registration_number || '';
        form.elements.name.value = user.name || '';
        form.elements.phone.value = user.phone || '';
        form.elements.city.value = user.city || '';
        form.elements.address.value = user.address || '';
    }

    function load() {
        api.get('/seller/profile').then(function (response) {
            const data = response.data || {};
            fill(data.user || {}, data.partner || {});
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        ui.clearErrors(form);
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;

        api.put('/seller/profile', {
            name: form.elements.name.value.trim(),
            phone: form.elements.phone.value.trim(),
            company_name: form.elements.company_name.value.trim(),
            registration_number: form.elements.registration_number.value.trim() || null,
            city: form.elements.city.value.trim() || null,
            address: form.elements.address.value.trim() || null,
        }).then(function (response) {
            window.EcoTrace.toast('Partner profile updated successfully.', 'success');
            const data = response.data || {};
            fill(data.user || {}, data.partner || {});
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
            ui.showErrors(form, error.errors);
        }).finally(function () {
            button.disabled = false;
        });
    });

    load();
})();
