(function () {
    'use strict';

    const root = document.querySelector('[data-page="public-gallery"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const params = new URLSearchParams(window.location.search);
    const category = params.get('category') || '';
    const featureWrap = document.getElementById('gallery-feature');
    const filters = document.getElementById('gallery-filters');
    const gridWrap = document.getElementById('gallery-grid-wrap');
    const plateCount = document.getElementById('gallery-plate-count');
    const sampleNote = document.getElementById('gallery-sample-note');

    function monthYear(value) {
        if (!value) return '';
        const date = new Date(value);
        if (isNaN(date.getTime())) return '';
        return date.toLocaleDateString('en-IN', { month: 'short', year: 'numeric' });
    }

    function shortYear(value) {
        if (!value) return '';
        const date = new Date(value);
        if (isNaN(date.getTime())) return '';
        return date.toLocaleDateString('en-IN', { month: 'short', year: '2-digit' });
    }

    function dataAttrs(image, index) {
        return 'data-index="' + index + '"' +
            ' data-full="' + ui.esc(image.image_url) + '"' +
            ' data-title="' + ui.esc(image.title) + '"' +
            ' data-description="' + ui.esc(image.description || '') + '"' +
            ' data-category="' + ui.esc(image.category) + '"' +
            ' data-date="' + ui.esc(monthYear(image.created_at)) + '"' +
            ' data-alt="' + ui.esc(image.alt_text || image.title) + '"';
    }

    function renderFeature(image, total) {
        if (!image) {
            featureWrap.innerHTML = '';
            return;
        }
        featureWrap.innerHTML =
            '<button type="button" class="group relative block w-full overflow-hidden rounded-2xl border border-emerald-900/10 shadow-lg cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-800 focus-visible:ring-offset-2" ' + dataAttrs(image, 0) + ' aria-label="View plate 01 larger">' +
                '<img src="' + ui.esc(image.image_url) + '" alt="' + ui.esc(image.alt_text || image.title) + '" width="960" height="720" fetchpriority="high" class="w-full aspect-[4/3] sm:aspect-[16/11] object-cover transition-transform duration-700 ease-[cubic-bezier(0.2,0.8,0.2,1)] group-hover:scale-[1.04] motion-reduce:transition-none">' +
                (image.is_sample ? '<span class="absolute top-3 left-3 inline-flex items-center h-6 px-2 rounded-md bg-amber-400 text-[9px] font-bold uppercase tracking-wider text-amber-950 shadow-sm">Sample</span>' : '') +
            '</button>' +
            '<figure class="relative mt-4 lg:absolute lg:-bottom-6 lg:-left-6 lg:mt-0 w-full max-w-sm bg-white rounded-xl border border-slate-200 shadow-xl shadow-slate-900/10 overflow-hidden">' +
                '<div class="flex items-center justify-between gap-2 px-4 py-2.5 bg-brand-950 text-emerald-100">' +
                    '<span class="text-[10px] font-bold uppercase tracking-[0.14em]">Plate File</span>' +
                    '<span class="text-[10px] font-mono text-emerald-300 tabular-nums">01 / ' + String(total).padStart(2, '0') + '</span>' +
                '</div>' +
                '<div class="px-4 py-3 space-y-2.5 text-[11px] leading-tight">' +
                    '<div class="flex items-center justify-between gap-3">' +
                        '<span class="font-mono font-bold text-slate-800 truncate">' + ui.esc(image.category) + '</span>' +
                        '<span class="text-slate-500 shrink-0">' + ui.esc(monthYear(image.created_at)) + '</span>' +
                    '</div>' +
                    '<ol class="space-y-1.5 border-t border-slate-100 pt-2.5">' +
                        ['Intake photographed', 'Custody transfers logged', 'Outcome recorded & certified'].map(function (step) {
                            return '<li class="flex items-center gap-2 text-slate-600"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 flex-shrink-0" aria-hidden="true"></span>' + step + '</li>';
                        }).join('') +
                    '</ol>' +
                '</div>' +
            '</figure>' +
            '<p class="hidden lg:block mt-8 text-right text-[10px] text-slate-400">Tap the plate to open the full dossier.</p>';
    }

    function renderFilters(data) {
        const categories = data.categories || [];
        const total = data.total || 0;
        if (!categories.length) {
            filters.innerHTML = '';
            return;
        }
        const base = 'inline-flex items-center px-4 min-h-[40px] rounded-full text-[11px] font-bold uppercase tracking-wider border transition-colors ';
        const active = 'bg-slate-900 border-slate-900 text-lime-300';
        const idle = 'bg-white border-slate-200 text-slate-600 hover:border-slate-900 hover:text-slate-900';

        filters.innerHTML = '<div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter gallery by category">' +
            '<a href="/gallery"' + (!category ? ' aria-current="true"' : '') + ' class="' + base + (!category ? active : idle) + '">All <span class="tabular-nums text-[10px] opacity-70">' + total + '</span></a>' +
            categories.map(function (cat) {
                return '<a href="/gallery?category=' + encodeURIComponent(cat) + '"' + (category === cat ? ' aria-current="true"' : '') + ' class="' + base + (category === cat ? active : idle) + '">' + ui.esc(cat) + '</a>';
            }).join('') + '</div>';
    }

    function renderGrid(data) {
        const images = data.images || [];
        plateCount.textContent = images.length + ' plates';

        if (!images.length) {
            gridWrap.innerHTML = '<div class="max-w-md mx-auto text-center py-16">' +
                '<div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-brand-800 flex items-center justify-center border border-emerald-100" aria-hidden="true">' +
                    '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>' +
                '<h2 class="mt-4 text-lg font-bold text-slate-900 font-heading">No photographs in this filter</h2>' +
                '<p class="mt-1.5 text-sm text-slate-500">' + (category ? 'Nothing is filed under “' + ui.esc(category) + '” yet.' : 'The gallery is being compiled from the field.') + '</p>' +
                (category ? '<a href="/gallery" class="mt-6 btn-primary">Clear filter — view all plates</a>' : '') +
            '</div>';
            return;
        }

        gridWrap.innerHTML = '<ol id="gallery-grid" class="grid list-none grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-6 gap-x-4 gap-y-6 sm:gap-x-6 sm:gap-y-8">' +
            images.map(function (image, index) {
                const number = String(index + 1).padStart(2, '0');
                return '<li class="gallery-card min-w-0">' +
                    '<button type="button" class="group block w-full text-left cursor-zoom-in rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-800 focus-visible:ring-offset-2" ' + dataAttrs(image, index) + ' aria-label="View plate ' + number + ' larger">' +
                        '<span class="relative block aspect-[4/5] overflow-hidden rounded-xl border border-slate-200/90 bg-slate-200 transition-all duration-200 group-hover:border-emerald-400 group-hover:shadow-md">' +
                            '<img src="' + ui.esc(image.image_url) + '" alt="' + ui.esc(image.alt_text || image.title) + '" loading="lazy" width="800" height="1000" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-[cubic-bezier(0.2,0.8,0.2,1)] group-hover:scale-[1.06] motion-reduce:transition-none motion-reduce:group-hover:scale-100">' +
                            '<span class="absolute top-2.5 left-2.5 inline-flex items-center h-6 px-1.5 rounded bg-slate-950/60 backdrop-blur-sm text-[9px] font-mono font-bold text-lime-300 tabular-nums" aria-hidden="true">' + number + '</span>' +
                            (image.is_sample ? '<span class="absolute top-2.5 right-2.5 inline-flex items-center h-6 px-1.5 rounded bg-amber-400 text-[8px] font-bold uppercase tracking-wider text-amber-950">Sample</span>' : '') +
                            '<span class="absolute inset-0 hidden [@media(hover:hover)]:flex flex-col justify-end bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent opacity-0 transition-opacity duration-300 motion-reduce:transition-none group-hover:opacity-100" aria-hidden="true">' +
                                '<span class="p-4 translate-y-3 transition-transform duration-300 motion-reduce:transition-none motion-reduce:group-hover:translate-y-0 group-hover:translate-y-0">' +
                                    (image.description ? '<span class="block text-[11px] leading-snug text-slate-100 line-clamp-3">' + ui.esc(image.description) + '</span>' : '') +
                                    '<span class="mt-2 inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-lime-300">Open Plate</span>' +
                                '</span>' +
                            '</span>' +
                        '</span>' +
                        '<span class="block pt-3 border-t border-transparent group-hover:border-lime-400 transition-colors duration-300">' +
                            '<span class="flex items-baseline justify-between gap-2 border-t border-slate-900/10 pt-2">' +
                                '<span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-[0.18em] text-brand-700 truncate">' + ui.esc(image.category) + '</span>' +
                                '<span class="text-[9px] sm:text-[10px] font-mono text-slate-400 tabular-nums shrink-0">' + ui.esc(shortYear(image.created_at)) + '</span>' +
                            '</span>' +
                            '<span class="mt-1 block text-[11px] sm:text-[12px] font-semibold leading-snug text-slate-800 line-clamp-2 min-h-[2.1rem]">' + ui.esc(image.title) + '</span>' +
                        '</span>' +
                    '</button></li>';
            }).join('') + '</ol>';
    }

    let lightboxReady = false;
    function initInteractions() {
        const cards = Array.from(document.querySelectorAll('[data-full][data-index]'));
        const lightbox = document.getElementById('gallery-lightbox');
        if (!lightbox || !cards.length) return;

        if (!lightboxReady) {
            lightboxReady = true;
            const img = document.getElementById('lightbox-image');
            const title = document.getElementById('lightbox-title');
            const desc = document.getElementById('lightbox-description');
            const cat = document.getElementById('lightbox-category');
            const counter = document.getElementById('lightbox-counter');
            const counterInline = document.getElementById('lightbox-counter-inline');
            const totalEl = document.getElementById('lightbox-total');
            const dateEl = document.getElementById('lightbox-date');
            const figure = document.getElementById('lightbox-figure');
            const closeBtn = document.getElementById('lightbox-close');
            const prevBtn = document.getElementById('lightbox-prev');
            const nextBtn = document.getElementById('lightbox-next');
            let current = 0;
            let lastTrigger = null;

            const items = Array.from(new Set(cards.map(function (card) { return parseInt(card.dataset.index, 10); }))).sort(function (a, b) { return a - b; });
            const total = items.length;

            const show = function (index) {
                current = ((index % total) + total) % total;
                const card = cards.find(function (item) { return parseInt(item.dataset.index, 10) === items[current]; });
                if (!card) return;
                img.src = card.dataset.full;
                img.alt = card.dataset.alt || card.dataset.title;
                title.textContent = card.dataset.title;
                desc.textContent = card.dataset.description || '';
                desc.style.display = card.dataset.description ? '' : 'none';
                cat.textContent = card.dataset.category;
                counter.textContent = String(current + 1).padStart(2, '0');
                counterInline.textContent = String(current + 1).padStart(2, '0');
                totalEl.textContent = String(total).padStart(2, '0');
                dateEl.textContent = card.dataset.date || '';
            };

            const close = function () {
                lightbox.classList.add('opacity-0');
                figure.classList.add('scale-[0.97]');
                window.setTimeout(function () {
                    lightbox.classList.add('hidden');
                    lightbox.classList.remove('flex');
                    lightbox.setAttribute('aria-hidden', 'true');
                }, 180);
                document.body.classList.remove('overflow-hidden');
                if (lastTrigger) lastTrigger.focus();
            };

            const open = function (imageIndex, trigger) {
                lastTrigger = trigger || null;
                const pos = items.indexOf(imageIndex);
                show(pos === -1 ? 0 : pos);
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                requestAnimationFrame(function () {
                    lightbox.classList.remove('opacity-0');
                    figure.classList.remove('scale-[0.97]');
                });
                closeBtn.focus();
            };

            cards.forEach(function (card) {
                card.addEventListener('click', function () { open(parseInt(card.dataset.index, 10), card); });
            });

            closeBtn.addEventListener('click', close);
            prevBtn.addEventListener('click', function () { show(current - 1); });
            nextBtn.addEventListener('click', function () { show(current + 1); });
            lightbox.addEventListener('click', function (event) { if (event.target === lightbox) close(); });
            document.addEventListener('keydown', function (event) {
                if (lightbox.classList.contains('hidden')) return;
                if (event.key === 'Escape') { event.preventDefault(); close(); }
                if (event.key === 'ArrowLeft') { event.preventDefault(); show(current - 1); }
                if (event.key === 'ArrowRight') { event.preventDefault(); show(current + 1); }
            });
        }

        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const plates = Array.from(document.querySelectorAll('.gallery-card'));
        if (prefersReduced || !('IntersectionObserver' in window)) {
            plates.forEach(function (plate) { plate.classList.add('gallery-card-visible'); });
            return;
        }
        plates.forEach(function (plate, index) {
            plate.style.transitionDelay = Math.min((index % 4) * 70, 280) + 'ms';
        });
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('gallery-card-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -8% 0px' });
        plates.forEach(function (plate) { observer.observe(plate); });
    }

    function renderLoadingSkeletons() {
        if (featureWrap) {
            featureWrap.innerHTML =
                '<div class="w-full aspect-[4/3] sm:aspect-[16/11] rounded-2xl bg-slate-200 animate-pulse" aria-hidden="true"></div>' +
                '<div class="relative mt-4 lg:absolute lg:-bottom-6 lg:-left-6 lg:mt-0 w-full max-w-sm bg-white rounded-xl border border-slate-200 shadow-lg overflow-hidden animate-pulse" aria-hidden="true">' +
                    '<div class="h-9 bg-slate-800/80"></div>' +
                    '<div class="p-4 space-y-2.5">' +
                        '<div class="h-3 bg-slate-200 rounded w-1/2"></div>' +
                        '<div class="h-2.5 bg-slate-100 rounded w-3/4"></div>' +
                        '<div class="h-2.5 bg-slate-100 rounded w-2/3"></div>' +
                    '</div>' +
                '</div>';
        }
        if (filters) {
            filters.innerHTML = '<div class="flex flex-wrap items-center gap-2 animate-pulse" aria-hidden="true">' +
                ['w-16', 'w-28', 'w-24', 'w-32', 'w-24'].map(function (w) {
                    return '<span class="h-10 ' + w + ' rounded-full bg-slate-200 inline-block"></span>';
                }).join('') + '</div>';
        }
        if (gridWrap) {
            gridWrap.innerHTML = '<ol class="grid list-none grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-6 gap-x-4 gap-y-6 sm:gap-x-6 sm:gap-y-8 animate-pulse" aria-hidden="true">' +
                Array.from({ length: 12 }).map(function () {
                    return '<li class="min-w-0">' +
                        '<div class="aspect-[4/5] rounded-xl bg-slate-200 border border-slate-200/80"></div>' +
                        '<div class="pt-3 space-y-2">' +
                            '<div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">' +
                                '<div class="h-2.5 w-16 bg-slate-200 rounded"></div>' +
                                '<div class="h-2.5 w-10 bg-slate-100 rounded"></div>' +
                            '</div>' +
                            '<div class="h-3.5 bg-slate-200 rounded w-5/6"></div>' +
                            '<div class="h-3.5 bg-slate-100 rounded w-2/3"></div>' +
                        '</div></li>';
                }).join('') + '</ol>';
        }
    }

    renderLoadingSkeletons();

    api.get('/public/gallery', category ? { category: category } : {}).then(function (response) {
        const data = response.data || {};
        const images = data.images || [];
        const stats = data.statistics || {};

        document.getElementById('ledger-total').textContent = data.total || 0;
        document.getElementById('ledger-categories').textContent = (data.categories || []).length;
        document.getElementById('ledger-pickups').textContent = stats.completed_pickups || 0;
        document.getElementById('ledger-partners').textContent = stats.verified_partners || 0;
        if (images.some(function (image) { return image.is_sample; })) {
            sampleNote.classList.remove('hidden');
        }

        renderFeature(images[0], data.total || images.length);
        renderFilters(data);
        renderGrid(data);
        initInteractions();
    }).catch(function () {
        const fallback = '<div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-center"><p class="text-sm font-semibold text-amber-900">Gallery is temporarily unavailable.</p><p class="mt-1 text-xs text-amber-800">We could not load field plates just now. Please refresh to try again.</p></div>';
        const feature = document.getElementById('gallery-feature');
        if (feature) feature.innerHTML = fallback;
        document.getElementById('ledger-total').textContent = '—';
        document.getElementById('ledger-categories').textContent = '—';
        document.getElementById('ledger-pickups').textContent = '—';
        document.getElementById('ledger-partners').textContent = '—';
        gridWrap.innerHTML = '<p class="py-16 text-center text-sm text-slate-500">Gallery is temporarily unavailable. Please refresh.</p>';
    });
})();
