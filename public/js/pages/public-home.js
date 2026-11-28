(function () {
    'use strict';

    const root = document.querySelector('[data-page="public-home"]');
    if (!root) return;

    function bindAccordion() {
        document.querySelectorAll('#home-faqs .faq-toggle').forEach(function (toggle) {
            if (toggle.dataset.bound) return;
            toggle.dataset.bound = 'true';

            toggle.addEventListener('click', function () {
                const item = toggle.closest('.faq-item');
                const content = item.querySelector('.faq-content');
                const arrow = toggle.querySelector('.faq-arrow');
                const expanded = toggle.getAttribute('aria-expanded') === 'true';

                document.querySelectorAll('#home-faqs .faq-item').forEach(function (other) {
                    if (other === item) return;
                    const otherContent = other.querySelector('.faq-content');
                    const otherToggle = other.querySelector('.faq-toggle');
                    const otherArrow = other.querySelector('.faq-arrow');
                    if (otherContent) otherContent.classList.add('hidden');
                    if (otherToggle) otherToggle.setAttribute('aria-expanded', 'false');
                    if (otherArrow) otherArrow.classList.remove('rotate-180');
                });

                if (content) content.classList.toggle('hidden', expanded);
                toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                if (arrow) arrow.classList.toggle('rotate-180', !expanded);
            });
        });
    }

    bindAccordion();

    if (!window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const bookUrl = (window.EcoTracePage && window.EcoTracePage.bookUrl) || '/register';

    function number(value) {
        return (parseFloat(value) || 0).toLocaleString('en-IN');
    }

    function categoryIcon(icon) {
        const key = String(icon || '').toLowerCase();
        if (key.includes('phone')) {
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>';
        }
        if (key.includes('laptop')) {
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/></svg>';
        }
        if (key.includes('tablet')) {
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><line x1="12" x2="12.01" y1="18" y2="18"/></svg>';
        }
        if (key.includes('battery')) {
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect width="16" height="10" x="2" y="7" rx="2" ry="2"/><line x1="22" x2="22" y1="11" y2="13"/></svg>';
        }
        if (key.includes('printer')) {
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect width="12" height="8" x="6" y="14" rx="1"/></svg>';
        }
        if (key.includes('monitor') || key.includes('tv')) {
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>';
        }
        return '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/></svg>';
    }

    function categoryCard(category) {
        const img = category.image_url || '/images/ewaste/laptops.jpg';
        const desc = category.description ? '<p class="text-xs text-slate-500 leading-relaxed line-clamp-2">' + ui.esc(category.description) + '</p>' : '';
        return '<a href="' + ui.esc(bookUrl) + '" class="group bg-white rounded-2xl border border-slate-200/90 overflow-hidden hover:border-emerald-500/80 hover:shadow-lg hover:shadow-emerald-950/5 transition-all duration-300 flex flex-col">' +
            '<div class="relative h-36 overflow-hidden bg-emerald-50">' +
                '<img src="' + ui.esc(img) + '" alt="' + ui.esc(category.name) + '" loading="lazy" width="360" height="240" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">' +
                '<div class="absolute inset-0 bg-gradient-to-t from-slate-950/55 via-slate-950/10 to-transparent" aria-hidden="true"></div>' +
                '<span class="absolute top-3 left-3 w-9 h-9 rounded-xl bg-white/95 backdrop-blur-sm text-emerald-700 flex items-center justify-center shadow-sm border border-emerald-100">' + categoryIcon(category.icon) + '</span>' +
                '<span class="absolute bottom-2.5 right-3 px-2 py-0.5 rounded-full bg-emerald-950/80 backdrop-blur-sm text-[10px] font-semibold text-lime-300 border border-emerald-700/60">Accepted</span>' +
            '</div>' +
            '<div class="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-3">' +
                '<div class="space-y-1.5">' +
                    '<h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug group-hover:text-emerald-700 transition-colors">' + ui.esc(category.name) + '</h3>' +
                    desc +
                '</div>' +
                '<span class="pt-2 border-t border-slate-100 text-xs font-bold text-emerald-700 inline-flex items-center justify-between">' +
                    '<span>Schedule pickup</span>' +
                    '<svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>' +
                '</span>' +
            '</div>' +
        '</a>';
    }

    function serviceCard(service) {
        const iconSvg = (function (icon) {
            const ic = String(icon || '').toLowerCase();
            if (ic.includes('truck')) {
                return '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>';
            }
            if (ic.includes('recycle')) {
                return '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';
            }
            if (ic.includes('sparkles') || ic.includes('refresh')) {
                return '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>';
            }
            return '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>';
        })(service.icon);

        return '<div class="group bg-[#F8FAF9] rounded-2xl border border-slate-200/90 p-6 hover:bg-white hover:border-emerald-500/70 hover:shadow-lg hover:shadow-emerald-950/5 transition-all duration-300 flex flex-col justify-between">' +
            '<div class="space-y-4">' +
                '<div class="w-12 h-12 rounded-xl bg-emerald-700 text-white flex items-center justify-center shadow-sm group-hover:bg-emerald-800 transition-colors">' + iconSvg + '</div>' +
                '<h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">' + ui.esc(service.title) + '</h3>' +
                '<p class="text-xs sm:text-sm text-slate-600 leading-relaxed">' + ui.esc(service.short_description || '') + '</p>' +
            '</div>' +
            '<div class="pt-5 mt-5 border-t border-slate-200/70">' +
                '<a href="/services" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1">' +
                    '<span>Learn More</span>' +
                    '<svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>' +
                '</a>' +
            '</div>' +
        '</div>';
    }

    function articleCard(article) {
        const img = article.image_url || '/images/ewaste/sustainable-tech.jpg';
        const dateStr = article.published_at ? new Date(article.published_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'Nov 2026';
        const link = '/blog/' + encodeURIComponent(article.slug);

        return '<article class="group bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:border-emerald-500/70 hover:shadow-lg transition-all duration-300 flex flex-col">' +
            '<div class="relative h-44 sm:h-48 overflow-hidden bg-slate-100">' +
                '<img src="' + ui.esc(img) + '" alt="' + ui.esc(article.title) + '" loading="lazy" width="600" height="360" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">' +
                '<span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/95 backdrop-blur-sm text-emerald-800 shadow-xs">' +
                    ui.esc(article.category || 'Article') +
                '</span>' +
            '</div>' +
            '<div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">' +
                '<div class="space-y-2">' +
                    '<div class="flex items-center gap-2.5 text-xs text-slate-500">' +
                        '<span>' + ui.esc(dateStr) + '</span>' +
                        '<span aria-hidden="true">·</span>' +
                        '<span>' + (article.reading_time_minutes || 5) + ' min read</span>' +
                    '</div>' +
                    '<h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug line-clamp-2 group-hover:text-emerald-700 transition">' +
                        '<a href="' + link + '">' + ui.esc(article.title) + '</a>' +
                    '</h3>' +
                    '<p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">' + ui.esc(article.excerpt || '') + '</p>' +
                '</div>' +
                '<div class="pt-4 mt-4 border-t border-slate-100">' +
                    '<a href="' + link + '" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1">' +
                        '<span>Read Article</span>' +
                        '<svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>' +
                    '</a>' +
                '</div>' +
            '</div>' +
        '</article>';
    }

    function testimonialCard(testimonial) {
        const rating = parseInt(testimonial.rating, 10) || 5;
        let stars = '';
        for (let i = 0; i < rating; i++) {
            stars += '<svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>';
        }

        return '<div class="bg-[#F8FAF9] rounded-2xl border border-slate-200/90 p-6 flex flex-col justify-between shadow-xs">' +
            '<div class="space-y-3.5">' +
                '<div class="flex items-center text-amber-400 gap-0.5" role="img" aria-label="' + rating + ' stars">' + stars + '</div>' +
                '<blockquote class="text-xs sm:text-sm text-slate-700 leading-relaxed">&ldquo;' + ui.esc(testimonial.quote) + '&rdquo;</blockquote>' +
            '</div>' +
            '<div class="pt-4 mt-5 border-t border-slate-200/80 flex items-center gap-3">' +
                '<div class="w-10 h-10 rounded-full bg-emerald-800 text-white font-bold text-sm flex items-center justify-center shrink-0">' +
                    ui.esc((testimonial.author_name || 'E').charAt(0)) +
                '</div>' +
                '<div class="min-w-0">' +
                    '<span class="block text-xs font-bold text-slate-900 truncate">' + ui.esc(testimonial.author_name || '') + '</span>' +
                    '<span class="block text-[11px] text-slate-500 truncate">' + ui.esc(testimonial.author_role || '') + '</span>' +
                    (testimonial.author_organization ? '<span class="block text-[10px] text-emerald-700 font-semibold truncate">' + ui.esc(testimonial.author_organization) + '</span>' : '') +
                '</div>' +
            '</div>' +
        '</div>';
    }

    function faqItem(faq, index) {
        const panel = 'faq-panel-' + index;
        return '<div class="faq-item bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">' +
            '<button type="button" id="faq-toggle-' + index + '" class="faq-toggle w-full px-5 py-4 text-left flex items-center justify-between gap-4 text-slate-900 font-bold text-sm sm:text-base hover:text-emerald-700 transition" aria-expanded="false" aria-controls="' + panel + '">' +
                '<span class="min-w-0">' + ui.esc(faq.question) + '</span>' +
                '<svg class="faq-arrow w-5 h-5 text-slate-400 transform transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>' +
            '</button>' +
            '<div class="faq-content hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3" id="' + panel + '" role="region" aria-labelledby="faq-toggle-' + index + '">' +
                ui.esc(faq.answer) +
            '</div>' +
        '</div>';
    }

    function render(response) {
        const data = response.data || {};
        const stats = data.statistics || {};
        const categories = data.categories || [];
        const services = data.services || [];
        const articles = data.articles || [];
        const testimonials = data.testimonials || [];
        const faqs = data.faqs || [];

        const set = function (id, value) {
            const element = document.getElementById(id);
            if (element) element.textContent = value;
        };

        const totalWeight = parseFloat(stats.total_weight_kg) || 0;
        set('home-stat-weight', totalWeight.toFixed(1));
        set('home-stat-items', number(stats.total_items_processed));
        set('home-stat-partners', number(stats.verified_partners));
        set('home-stat-co2', (totalWeight * 1.44).toFixed(1));

        const catEl = document.getElementById('home-categories');
        if (catEl && categories.length) {
            catEl.innerHTML = categories.map(categoryCard).join('');
        }

        const srvEl = document.getElementById('home-services');
        if (srvEl && services.length) {
            srvEl.innerHTML = services.slice(0, 4).map(serviceCard).join('');
        }

        const artEl = document.getElementById('home-articles');
        if (artEl && articles.length) {
            artEl.innerHTML = articles.map(articleCard).join('');
        }

        const testEl = document.getElementById('home-testimonials');
        if (testEl && testimonials.length) {
            testEl.innerHTML = testimonials.map(testimonialCard).join('');
        }

        const faqEl = document.getElementById('home-faqs');
        if (faqEl && faqs.length) {
            faqEl.innerHTML = faqs.map(faqItem).join('');
            bindAccordion();
        }
    }

    api.get('/public/home').then(render).catch(function () {
        // Fallback: server-rendered blade content remains fully visible.
    });
})();
