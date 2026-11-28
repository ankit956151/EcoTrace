(function () {
    'use strict';

    const root = document.querySelector('[data-page="public-how-it-works"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const steps = document.getElementById('how-it-works-steps');
    const faqSection = document.getElementById('how-it-works-faqs');
    const faqList = document.getElementById('how-it-works-faq-list');

    function renderSkeletons() {
        return Array.from({ length: 6 }).map(function () {
            return '<li class="relative bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 flex gap-4 sm:gap-5 shadow-xs animate-pulse" aria-hidden="true">' +
                '<span class="relative z-10 flex-shrink-0 w-10 h-10 rounded-xl bg-slate-200"></span>' +
                '<span class="min-w-0 flex-1 space-y-2.5">' +
                    '<span class="flex items-center justify-between gap-3">' +
                        '<span class="h-5 bg-slate-200 rounded w-48"></span>' +
                        '<span class="h-5 bg-slate-100 rounded-full w-24"></span>' +
                    '</span>' +
                    '<span class="block h-3.5 bg-slate-100 rounded w-full"></span>' +
                    '<span class="block h-3.5 bg-slate-100 rounded w-4/5"></span>' +
                '</span></li>';
        }).join('');
    }

    function stepItem(step) {
        const num = String(step.step_number || '').padStart(2, '0');
        return '<li class="relative bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 flex gap-4 sm:gap-5 shadow-xs hover:border-emerald-500/70 transition-colors">' +
            '<span class="relative z-10 flex-shrink-0 w-10 h-10 rounded-xl bg-emerald-700 text-white font-mono font-bold text-xs flex items-center justify-center shadow-sm tabular-nums" aria-hidden="true">' + ui.esc(num) + '</span>' +
            '<span class="min-w-0 flex-1"><span class="flex flex-wrap items-center justify-between gap-2">' +
                '<span class="text-base sm:text-lg font-bold text-slate-900 leading-snug">' + ui.esc(step.title) + '</span>' +
                (step.badge ? '<span class="badge badge-success text-[9px] flex-shrink-0">' + ui.esc(step.badge) + '</span>' : '') +
            '</span><span class="block mt-1.5 text-xs sm:text-sm text-slate-600 leading-relaxed">' + ui.esc(step.description) + '</span></span></li>';
    }

    function bindFaqAccordion() {
        faqList.querySelectorAll('.hiw-faq-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const panel = document.getElementById(btn.getAttribute('aria-controls'));
                const icon = btn.querySelector('.hiw-faq-icon');
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                if (panel) panel.classList.toggle('hidden', expanded);
                if (icon) icon.classList.toggle('rotate-180', !expanded);
            });
        });
    }

    function render(response) {
        const data = response.data || {};
        const list = data.steps || [];
        const faqs = data.faqs || [];

        steps.innerHTML = list.length
            ? list.map(stepItem).join('')
            : '<li class="py-8 text-center text-sm text-slate-500 bg-white rounded-2xl border border-slate-200">Workflow stages are loading.</li>';

        if (faqs.length) {
            faqSection.classList.remove('hidden');
            faqList.innerHTML = faqs.map(function (faq, idx) {
                const pid = 'hiw-faq-panel-' + idx;
                return '<div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">' +
                    '<button type="button" class="hiw-faq-btn w-full px-5 py-4 text-left flex items-center justify-between gap-4 text-slate-900 font-bold text-sm sm:text-base hover:text-emerald-700 transition" aria-expanded="false" aria-controls="' + pid + '">' +
                        '<span>' + ui.esc(faq.question) + '</span>' +
                        '<svg class="hiw-faq-icon w-5 h-5 text-slate-400 transform transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>' +
                    '</button>' +
                    '<div id="' + pid + '" class="hidden px-5 pb-5 pt-3 border-t border-slate-100 text-xs sm:text-sm text-slate-600 leading-relaxed">' + ui.esc(faq.answer) + '</div>' +
                '</div>';
            }).join('');
            bindFaqAccordion();
        }
    }

    steps.innerHTML = renderSkeletons();
    api.get('/public/how-it-works').then(render).catch(function () {
        steps.innerHTML = '<li class="py-8 text-center text-sm text-slate-500 bg-white rounded-2xl border border-slate-200">Workflow unavailable right now. Please refresh.</li>';
    });
})();
