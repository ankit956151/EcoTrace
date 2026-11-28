(function () {
    'use strict';

    const root = document.querySelector('[data-page="public-contact"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const form = document.getElementById('contact-form');
    const alertBox = document.getElementById('contact-alert');
    const faqSection = document.getElementById('contact-faqs');
    const faqList = document.getElementById('contact-faq-list');

    function showSuccess(message) {
        alertBox.textContent = message;
        alertBox.classList.remove('hidden');
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        ui.clearErrors(form);
        alertBox.classList.add('hidden');

        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;

        api.post('/public/contact', {
            name: form.elements.name.value.trim(),
            email: form.elements.email.value.trim(),
            phone: form.elements.phone.value.trim() || null,
            subject: form.elements.subject.value,
            message: form.elements.message.value.trim(),
        }).then(function (response) {
            form.reset();
            showSuccess((response && response.message) || 'Thank you! Your inquiry has been received.');
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
            ui.showErrors(form, error.errors);
        }).finally(function () {
            button.disabled = false;
        });
    });

    api.get('/public/contact').then(function (response) {
        const faqs = (response.data && response.data.faqs) || [];
        if (!faqs.length) return;
        faqSection.classList.remove('hidden');
        faqList.innerHTML = faqs.map(function (faq) {
            return '<div class="py-5"><h3 class="text-sm sm:text-base font-bold text-slate-900">' + ui.esc(faq.question) + '</h3>' +
                '<p class="mt-1.5 text-xs sm:text-sm text-slate-600 leading-relaxed">' + ui.esc(faq.answer) + '</p></div>';
        }).join('');
    }).catch(function () {
        // FAQ block is optional; the form still works without it.
    });
})();
