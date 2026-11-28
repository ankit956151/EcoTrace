(function () {
    'use strict';

    const root = document.querySelector('[data-page="public-services"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const grid = document.getElementById('services-grid');
    const count = document.getElementById('services-count');
    const faqSection = document.getElementById('services-faqs');
    const faqList = document.getElementById('services-faq-list');
    const bookUrl = (window.EcoTracePage && window.EcoTracePage.bookUrl) || '/register';

    function renderSkeletons() {
        return Array.from({ length: 6 }).map(function () {
            return '<div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden flex flex-col animate-pulse" aria-hidden="true">' +
                '<div class="h-44 sm:h-48 bg-slate-200"></div>' +
                '<div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">' +
                    '<div class="space-y-2.5">' +
                        '<div class="h-4 bg-slate-200 rounded w-5/6"></div>' +
                        '<div class="h-3 bg-slate-100 rounded w-full"></div>' +
                        '<div class="h-3 bg-slate-100 rounded w-4/5"></div>' +
                    '</div>' +
                    '<div class="pt-4 border-t border-slate-100 flex items-center justify-between">' +
                        '<div class="h-9 w-28 bg-slate-200 rounded-full"></div>' +
                        '<div class="h-3 w-24 bg-slate-100 rounded"></div>' +
                    '</div>' +
                '</div></div>';
        }).join('');
    }

    function serviceCard(service) {
        const image = service.image_url || '/images/ewaste/ewaste-recycling.jpg';
        return '<article class="group bg-white rounded-2xl border border-slate-200/90 shadow-xs hover:border-emerald-500/70 hover:shadow-lg transition-all duration-300 flex flex-col overflow-hidden">' +
            '<div class="relative h-44 sm:h-48 overflow-hidden bg-slate-100">' +
                '<img src="' + ui.esc(image) + '" alt="' + ui.esc(service.title) + '" loading="lazy" width="640" height="384" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">' +
                '<div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/15 to-transparent" aria-hidden="true"></div>' +
                '<span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-sm text-[10px] font-bold uppercase tracking-wider text-emerald-800 shadow-xs">CPCB Authorized</span>' +
                '<h3 class="absolute bottom-3.5 left-4 right-4 text-base sm:text-lg font-bold text-white leading-snug">' + ui.esc(service.title) + '</h3>' +
            '</div>' +
            '<div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">' +
                '<div class="space-y-2">' +
                    '<p class="text-xs sm:text-sm font-semibold text-slate-800 leading-relaxed">' + ui.esc(service.short_description || '') + '</p>' +
                    '<p class="text-xs text-slate-500 leading-relaxed">' + ui.esc(service.full_description || '') + '</p>' +
                '</div>' +
                '<div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-2">' +
                    '<a href="' + ui.esc(bookUrl) + '" class="btn-primary btn-sm rounded-full">Book Service</a>' +
                    '<span class="text-[11px] font-semibold text-emerald-700">Chain-of-Custody Logged</span>' +
                '</div>' +
            '</div></article>';
    }

    function bindFaqAccordion() {
        faqList.querySelectorAll('.srv-faq-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const panel = document.getElementById(btn.getAttribute('aria-controls'));
                const icon = btn.querySelector('.srv-faq-icon');
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                if (panel) panel.classList.toggle('hidden', expanded);
                if (icon) icon.classList.toggle('rotate-180', !expanded);
            });
        });
    }

    function render(response) {
        const data = response.data || {};
        const services = data.services || [];
        const faqs = data.faqs || [];
        count.textContent = services.length + ' services available';

        grid.innerHTML = services.length
            ? services.map(serviceCard).join('')
            : '<p class="col-span-full py-10 text-center text-sm text-slate-500 bg-white rounded-2xl border border-slate-200">No services currently configured.</p>';

        if (faqs.length) {
            faqSection.classList.remove('hidden');
            faqList.innerHTML = faqs.map(function (faq, idx) {
                const pid = 'srv-faq-panel-' + idx;
                return '<div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">' +
                    '<button type="button" class="srv-faq-btn w-full px-5 py-4 text-left flex items-center justify-between gap-4 text-slate-900 font-bold text-sm sm:text-base hover:text-emerald-700 transition" aria-expanded="false" aria-controls="' + pid + '">' +
                        '<span>' + ui.esc(faq.question) + '</span>' +
                        '<svg class="srv-faq-icon w-5 h-5 text-slate-400 transform transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>' +
                    '</button>' +
                    '<div id="' + pid + '" class="hidden px-5 pb-5 pt-3 border-t border-slate-100 text-xs sm:text-sm text-slate-600 leading-relaxed">' + ui.esc(faq.answer) + '</div>' +
                '</div>';
            }).join('');
            bindFaqAccordion();
        }
    }

    grid.innerHTML = renderSkeletons();
    api.get('/public/services').then(render).catch(function (error) {
        ui.error(grid, error, function () { window.location.reload(); });
    });
})();
