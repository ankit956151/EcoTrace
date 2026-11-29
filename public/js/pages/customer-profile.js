(function () {
    'use strict';

    const root = document.querySelector('[data-page="customer-profile"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const profileForm = document.getElementById('customer-profile-form');
    const passwordForm = document.getElementById('customer-password-form');

    function fill(user) {
        profileForm.elements.name.value = user.name || '';
        profileForm.elements.email.value = user.email || '';
        profileForm.elements.phone.value = user.phone || '';
        profileForm.elements.city.value = user.city || '';
        profileForm.elements.address.value = user.address || '';

        if (user.name) {
            ui.setText('[data-bind="profile-name"]', user.name);
            ui.setText('[data-bind="profile-initials"]', user.name.slice(0, 2).toUpperCase());
        }
        if (user.email) {
            ui.setText('[data-bind="profile-email"]', user.email);
        }
    }

    function load() {
        api.get('/customer/profile').then(function (response) {
            fill(response.data || {});
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
        });
    }

    profileForm.addEventListener('submit', function (event) {
        event.preventDefault();
        ui.clearErrors(profileForm);
        const button = profileForm.querySelector('button[type="submit"]');
        button.disabled = true;

        api.put('/customer/profile', {
            name: profileForm.elements.name.value.trim(),
            email: profileForm.elements.email.value.trim(),
            phone: profileForm.elements.phone.value.trim() || null,
            city: profileForm.elements.city.value.trim() || null,
            address: profileForm.elements.address.value.trim() || null,
        }).then(function (response) {
            fill(response.data || {});
            window.EcoTrace.toast('Profile updated successfully.', 'success');
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
            ui.showErrors(profileForm, error.errors);
        }).finally(function () {
            button.disabled = false;
        });
    });

    passwordForm.addEventListener('submit', function (event) {
        event.preventDefault();
        ui.clearErrors(passwordForm);
        const button = passwordForm.querySelector('button[type="submit"]');
        button.disabled = true;

        api.put('/customer/password', {
            current_password: passwordForm.elements.current_password.value,
            password: passwordForm.elements.password.value,
            password_confirmation: passwordForm.elements.password_confirmation.value,
        }).then(function () {
            passwordForm.reset();
            window.EcoTrace.toast('Password updated successfully.', 'success');
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
            ui.showErrors(passwordForm, error.errors);
        }).finally(function () {
            button.disabled = false;
        });
    });

    load();
})();
