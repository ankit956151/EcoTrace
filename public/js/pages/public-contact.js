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

    function setFieldError(input, message) {
        if (!input) return;
        const wrap = input.closest('[data-field]');
        if (!wrap) return;
        const err = wrap.querySelector('.field-error');
        if (message) {
            input.classList.add('border-rose-400');
            input.setAttribute('aria-invalid', 'true');
            if (err) {
                err.textContent = message;
                err.classList.remove('hidden');
            }
        } else {
            input.classList.remove('border-rose-400');
            input.removeAttribute('aria-invalid');
            if (err) {
                err.textContent = '';
                err.classList.add('hidden');
            }
        }
    }

    function validateField(input) {
        if (!input) return true;
        const name = input.name;
        const val = (input.value || '').trim();

        if (input.required && !val) {
            setFieldError(input, 'Required.');
            return false;
        }
        if (name === 'name' && val.length < 2) {
            setFieldError(input, 'Min 2 characters.');
            return false;
        }
        if (name === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
            setFieldError(input, 'Enter a valid email address.');
            return false;
        }
        if (name === 'phone' && val !== '' && !/^[0-9]{10}$/.test(val)) {
            setFieldError(input, 'Enter a valid 10-digit mobile number.');
            return false;
        }
        if (name === 'message' && val.length < 10) {
            setFieldError(input, 'Please enter at least 10 characters.');
            return false;
        }

        setFieldError(input, '');
        return true;
    }

    form.querySelectorAll('input, select, textarea').forEach(function (input) {
        input.addEventListener('blur', function () { validateField(input); });
        input.addEventListener('input', function () {
            if (input.getAttribute('aria-invalid') === 'true') validateField(input);
        });
    });

    function showSuccess(message) {
        alertBox.textContent = message;
        alertBox.classList.remove('hidden');
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        ui.clearErrors(form);
        alertBox.classList.add('hidden');

        let firstInvalid = null;
        form.querySelectorAll('input, select, textarea').forEach(function (input) {
            if (!validateField(input) && !firstInvalid) {
                firstInvalid = input;
            }
        });
        if (firstInvalid) {
            firstInvalid.focus();
            window.EcoTrace.toast('Please fix the highlighted fields.', 'error');
            return;
        }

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
