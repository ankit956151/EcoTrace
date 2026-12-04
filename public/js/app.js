/**
 * EcoTrace E-Waste Management System - Vanilla JS Client Application
 * Zero Node.js / bundler requirement.
 */

window.EcoTrace = {
    // CSRF Token helper for Fetch API
    csrfToken: function () {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    },

    // Standard JSON fetch wrapper with error handling & CSRF
    fetchJson: async function (url, options = {}) {
        const defaultHeaders = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': this.csrfToken(),
        };

        options.headers = { ...defaultHeaders, ...(options.headers || {}) };

        try {
            const response = await fetch(url, options);
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Server error occurred');
            }
            return data;
        } catch (error) {
            console.error('Fetch error:', error);
            throw error;
        }
    },

    // Lightweight toast notification system
    toast: function (message, type = 'info') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        const bgColors = {
            success: 'bg-emerald-600 text-white',
            error: 'bg-rose-600 text-white',
            warning: 'bg-amber-600 text-white',
            info: 'bg-slate-900 text-white'
        };

        toast.className = `p-4 rounded-xl shadow-lg border border-white/10 flex items-center justify-between gap-3 transition-all duration-300 transform translate-y-2 opacity-0 pointer-events-auto ${bgColors[type] || bgColors.info}`;
        toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

        const body = document.createElement('div');
        body.className = 'flex items-center gap-2 min-w-0';

        const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        icon.setAttribute('class', 'w-5 h-5 flex-shrink-0');
        icon.setAttribute('fill', 'none');
        icon.setAttribute('stroke', 'currentColor');
        icon.setAttribute('viewBox', '0 0 24 24');
        icon.setAttribute('aria-hidden', 'true');
        const iconPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        iconPath.setAttribute('stroke-linecap', 'round');
        iconPath.setAttribute('stroke-linejoin', 'round');
        iconPath.setAttribute('stroke-width', '2');
        iconPath.setAttribute('d', 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z');
        icon.appendChild(iconPath);

        const text = document.createElement('span');
        text.className = 'text-sm font-medium break-words';
        text.textContent = message;

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'text-white/80 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-white rounded flex-shrink-0 min-w-[32px] min-h-[32px] flex items-center justify-center text-lg leading-none';
        closeBtn.setAttribute('aria-label', 'Dismiss notification');
        closeBtn.textContent = '×';
        closeBtn.addEventListener('click', () => toast.remove());

        body.appendChild(icon);
        body.appendChild(text);
        toast.appendChild(body);
        toast.appendChild(closeBtn);

        container.appendChild(toast);
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-2', 'opacity-0');
        });

        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    },

    // Modal Manager
    openModal: function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }
    },

    closeModal: function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }
    },

    // Confirmation dialog
    confirmAction: function (message, onConfirm) {
        if (window.confirm(message)) {
            if (typeof onConfirm === 'function') {
                onConfirm();
            }
            return true;
        }
        return false;
    }
};

/**
 * REST API client for /api/v1.
 * Same-origin calls ride the session cookie + CSRF header.
 * Any stored bearer token (used only by non-browser clients) is not read here.
 */
window.EcoTrace.api = {
    base: '/api/v1',

    request: async function (method, path, body, options = {}) {
        const headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': window.EcoTrace.csrfToken(),
        };

        let payload;
        if (body instanceof FormData) {
            payload = body;
        } else if (body !== undefined && body !== null) {
            headers['Content-Type'] = 'application/json';
            payload = JSON.stringify(body);
        }

        const response = await fetch(this.base + path, {
            method: method,
            headers: Object.assign(headers, options.headers || {}),
            credentials: 'same-origin',
            body: payload,
        });

        let data = null;
        try {
            data = await response.json();
        } catch (e) {
            data = null;
        }

        if (response.status === 401) {
            const next = encodeURIComponent(window.location.pathname + window.location.search);
            window.location.href = '/login?redirect=' + next;
            throw new Error('Your session has expired. Please sign in again.');
        }

        if (!response.ok) {
            const error = new Error((data && data.message) || 'Request failed (HTTP ' + response.status + ').');
            error.status = response.status;
            error.errors = (data && data.errors) || {};
            error.payload = data;
            throw error;
        }

        return data || { success: true, data: null };
    },

    get: function (path, query) {
        if (query && Object.keys(query).length) {
            const params = new URLSearchParams();
            Object.keys(query).forEach(function (key) {
                if (query[key] !== undefined && query[key] !== null && query[key] !== '') {
                    params.append(key, query[key]);
                }
            });
            const qs = params.toString();
            if (qs) path += (path.indexOf('?') === -1 ? '?' : '&') + qs;
        }
        return this.request('GET', path);
    },

    post: function (path, body) { return this.request('POST', path, body); },
    put: function (path, body) { return this.request('PUT', path, body); },
    patch: function (path, body) { return this.request('PATCH', path, body); },
    delete: function (path, body) { return this.request('DELETE', path, body); },
    upload: function (path, formData) { return this.request('POST', path, formData, { headers: { 'X-HTTP-Method-Override': 'POST' } }); },
};

/**
 * Presentation helpers shared by the API-driven page scripts.
 */
window.EcoTrace.ui = {
    esc: function (value) {
        const div = document.createElement('div');
        div.textContent = value === null || value === undefined ? '' : String(value);
        return div.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    },

    badge: function (status) {
        const normalized = String(status || 'pending').toLowerCase().replace(/[\s-]+/g, '_');
        const map = {
            submitted: 'bg-amber-50 text-amber-800 border-amber-200',
            under_review: 'bg-amber-50 text-amber-800 border-amber-200',
            pending: 'bg-amber-50 text-amber-800 border-amber-200',
            assigned: 'bg-blue-50 text-blue-800 border-blue-200',
            offered: 'bg-purple-50 text-purple-800 border-purple-200',
            accepted: 'bg-sky-50 text-sky-800 border-sky-200',
            scheduled: 'bg-indigo-50 text-indigo-800 border-indigo-200',
            in_transit: 'bg-cyan-50 text-cyan-800 border-cyan-200',
            collected: 'bg-teal-50 text-teal-800 border-teal-200',
            received: 'bg-emerald-50 text-emerald-800 border-emerald-200',
            processing: 'bg-blue-50 text-blue-800 border-blue-200',
            completed: 'bg-emerald-100 text-emerald-900 border-emerald-300 font-bold',
            verified: 'bg-emerald-50 text-emerald-800 border-emerald-200',
            approved: 'bg-emerald-50 text-emerald-800 border-emerald-200',
            active: 'bg-emerald-50 text-emerald-800 border-emerald-200',
            cancelled: 'bg-slate-100 text-slate-700 border-slate-300',
            declined: 'bg-rose-50 text-rose-800 border-rose-200',
            rejected: 'bg-rose-50 text-rose-800 border-rose-200',
            hazardous: 'bg-rose-50 text-rose-800 border-rose-200',
        };
        const label = String(status || 'pending').replace(/_/g, ' ');
        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border capitalize ' +
            (map[normalized] || 'bg-slate-100 text-slate-700 border-slate-200') + '">' +
            '<span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-current opacity-70"></span>' +
            window.EcoTrace.ui.esc(label) + '</span>';
    },

    formatDate: function (value) {
        if (!value) return '—';
        const date = new Date(value);
        if (isNaN(date.getTime())) return window.EcoTrace.ui.esc(value);
        return date.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
    },

    formatDateTime: function (value) {
        if (!value) return '—';
        const date = new Date(value);
        if (isNaN(date.getTime())) return window.EcoTrace.ui.esc(value);
        return date.toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    },

    dateParts: function (value) {
        if (!value) return { day: '—', month: 'TBC' };
        const date = new Date(value);
        if (isNaN(date.getTime())) return { day: '—', month: 'TBC' };
        return {
            day: String(date.getDate()).padStart(2, '0'),
            month: date.toLocaleDateString('en-IN', { month: 'short' }) + ' ' + String(date.getFullYear()).slice(-2),
        };
    },

    formatWeight: function (value) {
        const num = parseFloat(value);
        return isNaN(num) ? '—' : num.toLocaleString('en-IN', { maximumFractionDigits: 1 }) + ' kg';
    },

    skeleton: function (rows) {
        rows = rows || 3;
        let html = '<div class="p-5 space-y-3" aria-hidden="true">';
        for (let i = 0; i < rows; i++) {
            html += '<div class="animate-pulse flex items-center gap-4">' +
                '<div class="h-11 w-11 rounded-xl bg-slate-200/80"></div>' +
                '<div class="flex-1 space-y-2"><div class="h-3.5 bg-slate-200/80 rounded w-1/3"></div>' +
                '<div class="h-3 bg-slate-100 rounded w-2/3"></div></div></div>';
        }
        return html + '</div>';
    },

    loading: function (element, rows) {
        if (element) element.innerHTML = window.EcoTrace.ui.skeleton(rows);
    },

    empty: function (title, message, icon) {
        return '<div class="py-12 px-4 text-center">' +
            '<div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-brand-700 flex items-center justify-center border border-emerald-100 shadow-sm mb-4">' +
            (icon || '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>') +
            '</div><h3 class="text-base font-bold text-slate-800">' + window.EcoTrace.ui.esc(title) + '</h3>' +
            '<p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">' + window.EcoTrace.ui.esc(message) + '</p></div>';
    },

    error: function (element, error, onRetry) {
        if (!element) return;
        element.innerHTML = '<div class="py-10 px-4 text-center" role="alert">' +
            '<div class="w-12 h-12 mx-auto rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100 mb-3">' +
            '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg></div>' +
            '<h3 class="text-sm font-bold text-slate-800">Could not load data</h3>' +
            '<p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">' + window.EcoTrace.ui.esc(error.message || 'Unexpected error.') + '</p>' +
            '<button type="button" class="btn-outline text-xs mt-4 js-retry">Try again</button></div>';
        if (typeof onRetry === 'function') {
            const button = element.querySelector('.js-retry');
            if (button) button.addEventListener('click', onRetry);
        }
    },

    statCard: function (title, value, subtitle, iconClass, iconPath) {
        return '<div class="bg-white p-5 rounded-xl border border-slate-200/90 shadow-sm hover:shadow transition-shadow">' +
            '<div class="flex items-center justify-between"><div>' +
            '<p class="text-xs font-semibold uppercase tracking-wider text-slate-500">' + window.EcoTrace.ui.esc(title) + '</p>' +
            '<h3 class="text-2xl font-bold text-slate-900 mt-1 tracking-tight">' + window.EcoTrace.ui.esc(value) + '</h3></div>' +
            (iconPath ? '<div class="w-10 h-10 rounded-lg bg-emerald-50 text-brand-700 flex items-center justify-center border border-emerald-100 flex-shrink-0">' +
                '<svg class="w-5 h-5 ' + (iconClass || '') + '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="' + iconPath + '"></path></svg></div>' : '') +
            '</div>' +
            (subtitle ? '<div class="mt-3 flex items-center text-xs pt-2 border-t border-slate-100"><span class="text-slate-500">' + window.EcoTrace.ui.esc(subtitle) + '</span></div>' : '') +
            '</div>';
    },

    setText: function (selector, value) {
        document.querySelectorAll(selector).forEach(function (el) {
            el.textContent = value;
        });
    },

    pagination: function (meta, container, onPage) {
        if (!container) return;
        if (!meta || !meta.last_page || meta.last_page <= 1) {
            container.innerHTML = '';
            return;
        }
        const current = meta.current_page;
        const last = meta.last_page;
        const pages = [];
        for (let i = Math.max(1, current - 2); i <= Math.min(last, current + 2); i++) pages.push(i);

        let html = '<nav class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-t border-slate-100" aria-label="Pagination">' +
            '<p class="text-xs text-slate-500">Showing <span class="font-semibold text-slate-700">' + (meta.from || 0) + '–' + (meta.to || 0) + '</span> of <span class="font-semibold text-slate-700">' + meta.total + '</span></p>' +
            '<div class="flex items-center gap-1">' +
            '<button type="button" class="px-3 min-h-[36px] rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 disabled:opacity-40 disabled:cursor-not-allowed" data-page="' + (current - 1) + '" ' + (current <= 1 ? 'disabled' : '') + '>Prev</button>';
        pages.forEach(function (page) {
            html += '<button type="button" class="px-3 min-h-[36px] rounded-lg border text-xs font-semibold ' +
                (page === current ? 'bg-brand-700 border-brand-700 text-white' : 'border-slate-200 text-slate-600 hover:bg-slate-50') +
                '" data-page="' + page + '" ' + (page === current ? 'aria-current="page"' : '') + '>' + page + '</button>';
        });
        html += '<button type="button" class="px-3 min-h-[36px] rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 disabled:opacity-40 disabled:cursor-not-allowed" data-page="' + (current + 1) + '" ' + (current >= last ? 'disabled' : '') + '>Next</button>' +
            '</div></nav>';
        container.innerHTML = html;
        container.querySelectorAll('button[data-page]').forEach(function (button) {
            button.addEventListener('click', function () {
                onPage(parseInt(button.getAttribute('data-page'), 10));
            });
        });
    },

    fieldError: function (form, name, message) {
        const input = form.querySelector('[name="' + name + '"]');
        if (!input) return;
        const target = input.closest('[data-field]') || input.parentElement;
        const old = target.querySelector('.field-error');
        if (message) {
            input.classList.add('border-rose-400');
            if (!old) {
                const span = document.createElement('p');
                span.className = 'field-error mt-1 text-xs font-medium text-rose-600';
                span.textContent = message;
                target.appendChild(span);
            } else {
                old.textContent = message;
            }
        } else {
            input.classList.remove('border-rose-400');
            if (old) old.remove();
        }
    },

    clearErrors: function (form) {
        form.querySelectorAll('.field-error').forEach(function (el) { el.remove(); });
        form.querySelectorAll('.border-rose-400').forEach(function (el) { el.classList.remove('border-rose-400'); });
    },

    showErrors: function (form, errors) {
        window.EcoTrace.ui.clearErrors(form);
        let first = null;
        Object.keys(errors || {}).forEach(function (key) {
            const message = Array.isArray(errors[key]) ? errors[key][0] : errors[key];
            window.EcoTrace.ui.fieldError(form, key, message);
            if (!first) first = form.querySelector('[name="' + key + '"]');
        });
        if (first) first.focus();
    },
};

document.addEventListener('DOMContentLoaded', function () {
    // AJAX pagination: swap only the marked region instead of the full page.
    // Links keep working without JS (progressive enhancement).
    const ajaxPaginationLoad = async function (url, region, push) {
        if (!region || !region.id) return;
        region.setAttribute('aria-busy', 'true');
        region.style.opacity = '0.55';
        region.style.pointerEvents = 'none';
        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const fresh = doc.getElementById(region.id);
            if (!fresh) {
                window.location.href = url; // unexpected markup — fall back to full navigation
                return;
            }
            const scrollY = window.scrollY;
            region.replaceWith(fresh);
            window.scrollTo(0, scrollY); // region keeps its place; don't jump to top
            if (push) {
                window.history.pushState({ ajaxPagination: true, regionId: region.id, url: url }, '', url);
            }
        } catch (err) {
            console.error('AJAX pagination failed, falling back to full page load:', err);
            window.location.href = url;
        }
    };

    document.addEventListener('click', function (event) {
        const link = event.target.closest('a[data-ajax-page]');
        if (!link) return;
        const region = link.closest('[data-ajax-region]');
        if (!region) return;
        event.preventDefault();
        ajaxPaginationLoad(link.href, region, true);
    });

    // Back/forward buttons restore the matching region state.
    window.addEventListener('popstate', function (event) {
        const state = event.state;
        if (!state || !state.ajaxPagination) return;
        const region = document.getElementById(state.regionId);
        if (region) {
            ajaxPaginationLoad(state.url, region, false);
        }
    });

    // Mobile Drawer Toggle
    const toggleButtons = document.querySelectorAll('[data-toggle="drawer"]');
    toggleButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target') || 'sidebar-drawer';
            const drawer = document.getElementById(targetId);
            if (drawer) {
                drawer.classList.toggle('hidden');
            }
        });
    });

    // Close Modals on click outside or close buttons
    document.querySelectorAll('[data-dismiss="modal"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('.modal-backdrop') || btn.closest('[id$="-modal"]');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    // Auto-dismiss alerts
    document.querySelectorAll('[data-dismiss="alert"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const alert = btn.closest('.alert-box');
            if (alert) alert.remove();
        });
    });

    // Dropdown toggles
    document.querySelectorAll('[data-toggle="dropdown"]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const targetId = btn.getAttribute('data-target');
            const dropdown = targetId ? document.getElementById(targetId) : btn.nextElementSibling;
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        });
    });

    // Close open dropdowns on outside click
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            if (!menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
            }
        });
    });

    // Subtle mouse-follow light glow on header/footer surfaces (desktop pointer only)
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasFinePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;

    if (!prefersReducedMotion && hasFinePointer) {
        document.querySelectorAll('[data-cursor-glow]').forEach(surface => {
            const orb = surface.querySelector('.cursor-glow-orb');
            if (!orb) return;
            let rafId = null;
            let targetX = 0;
            let targetY = 0;

            surface.addEventListener('mousemove', (e) => {
                const rect = surface.getBoundingClientRect();
                targetX = e.clientX - rect.left;
                targetY = e.clientY - rect.top;
                if (!surface.classList.contains('is-glow-active')) {
                    surface.classList.add('is-glow-active');
                }
                if (rafId === null) {
                    rafId = window.requestAnimationFrame(() => {
                        orb.style.transform = `translate3d(${targetX}px, ${targetY}px, 0)`;
                        rafId = null;
                    });
                }
            });

            surface.addEventListener('mouseleave', () => {
                surface.classList.remove('is-glow-active');
            });
        });
    }

    // Smooth GSAP-style staggered reveal for footer columns
    const footerCols = document.querySelectorAll('[data-footer-col]');
    if (footerCols.length && !prefersReducedMotion && 'IntersectionObserver' in window) {
        footerCols.forEach(col => col.classList.add('footer-reveal-pending'));
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('footer-reveal-pending');
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        footerCols.forEach(col => observer.observe(col));
    }

    // Global numeric/character sanitization for Mobile Phone and PIN Code inputs across all forms
    function sanitizePhoneInput(input) {
        const cleaned = input.value.replace(/\D/g, '').slice(0, 10);
        if (input.value !== cleaned) {
            input.value = cleaned;
        }
    }

    function sanitizePinInput(input) {
        const cleaned = input.value.replace(/\D/g, '').slice(0, 6);
        if (input.value !== cleaned) {
            input.value = cleaned;
        }
    }

    document.querySelectorAll('input[name="phone"]').forEach(function (input) {
        input.setAttribute('inputmode', 'numeric');
        input.setAttribute('minlength', '10');
        input.setAttribute('maxlength', '10');
        input.setAttribute('pattern', '[0-9]{10}');
        input.addEventListener('input', function () { sanitizePhoneInput(input); });
    });

    document.querySelectorAll('input[name="postal_code"], input[name="pickup_postal_code"]').forEach(function (input) {
        input.setAttribute('inputmode', 'numeric');
        input.setAttribute('minlength', '6');
        input.setAttribute('maxlength', '6');
        input.setAttribute('pattern', '[1-9][0-9]{5}');
        input.addEventListener('input', function () { sanitizePinInput(input); });
    });
});
