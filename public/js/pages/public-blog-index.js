(function () {
    'use strict';

    const root = document.querySelector('[data-page="public-blog-index"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const search = root.getAttribute('data-search') || '';
    const category = root.getAttribute('data-category') || '';
    const featuredWrap = document.getElementById('blog-featured');
    const grid = document.getElementById('blog-grid');
    const results = document.getElementById('blog-results');
    const pagination = document.getElementById('blog-pagination');
    const categoryWrap = document.getElementById('blog-categories');
    let page = 1;

    function dateLabel(value) {
        if (!value) return '';
        const date = new Date(value);
        return isNaN(date.getTime()) ? '' : date.toLocaleDateString('en-IN', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function imageFor(article, fallback) {
        return article.image_url || fallback;
    }

    function articleUrl(slug) {
        return '/blog/' + encodeURIComponent(slug);
    }

    function renderFeatured(featured) {
        if (!featured) {
            featuredWrap.innerHTML = '';
            return;
        }
        const url = articleUrl(featured.slug);
        featuredWrap.innerHTML = '<article class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-md transition-shadow grid grid-cols-1 lg:grid-cols-12">' +
            '<div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between gap-6">' +
                '<div class="space-y-4">' +
                    '<div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">' +
                        '<span class="badge badge-success text-[10px]">' + ui.esc(featured.category) + '</span>' +
                        '<span class="text-slate-400">' + ui.esc(featured.reading_time_minutes || 0) + ' min read</span>' +
                        '<span class="text-slate-400">' + ui.esc(dateLabel(featured.published_at)) + '</span>' +
                    '</div>' +
                    '<h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-heading tracking-tight leading-snug">' +
                        '<a href="' + url + '" class="hover:text-brand-800 transition-colors">' + ui.esc(featured.title) + '</a></h2>' +
                    '<p class="text-sm text-slate-600 leading-relaxed line-clamp-3">' + ui.esc(featured.excerpt || '') + '</p>' +
                '</div>' +
                '<div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">' +
                    '<div class="flex items-center gap-3">' +
                        '<span class="w-9 h-9 rounded-full bg-emerald-100 text-brand-800 font-bold flex items-center justify-center text-xs" aria-hidden="true">' + ui.esc((featured.author_name || 'E').charAt(0)) + '</span>' +
                        '<span><span class="block text-xs font-bold text-slate-800">' + ui.esc(featured.author_name || '') + '</span>' +
                        '<span class="block text-[10px] text-slate-500">' + ui.esc(featured.author_role || '') + '</span></span>' +
                    '</div>' +
                    '<a href="' + url + '" class="btn-primary btn-sm">Read Article</a>' +
                '</div>' +
            '</div>' +
            '<a href="' + url + '" class="lg:col-span-5 relative min-h-[220px] sm:min-h-[280px] bg-slate-900 block" tabindex="-1" aria-hidden="true">' +
                '<img src="' + ui.esc(imageFor(featured, '/images/ewaste/ewaste-recycling.jpg')) + '" alt="" class="absolute inset-0 w-full h-full object-cover">' +
            '</a></article>';
    }

    function renderCategories(categories) {
        const base = 'px-3.5 min-h-[36px] inline-flex items-center rounded-full text-xs font-semibold transition-colors ';
        const active = 'bg-brand-800 text-white';
        const idle = 'bg-white border border-slate-200 text-slate-600 hover:border-brand-800 hover:text-brand-800';
        const query = search ? '&search=' + encodeURIComponent(search) : '';

        categoryWrap.innerHTML = '<a href="/blog' + (search ? '?search=' + encodeURIComponent(search) : '') + '" class="' + base + (!category ? active : idle) + '">All</a>' +
            (categories || []).map(function (cat) {
                return '<a href="/blog?category=' + encodeURIComponent(cat) + query + '" class="' + base + (category === cat ? active : idle) + '">' + ui.esc(cat) + '</a>';
            }).join('');
    }

    function card(article) {
        const url = articleUrl(article.slug);
        return '<article class="bg-white rounded-xl border border-slate-200/90 overflow-hidden hover:border-emerald-400 hover:shadow-md transition-all duration-200 flex flex-col">' +
            '<a href="' + url + '" class="block relative h-40 sm:h-44 overflow-hidden bg-slate-100" tabindex="-1" aria-hidden="true">' +
                '<img src="' + ui.esc(imageFor(article, '/images/ewaste/laptops.jpg')) + '" alt="" loading="lazy" class="w-full h-full object-cover">' +
                '<span class="absolute top-3 left-3 badge badge-neutral text-[9px] bg-white/95">' + ui.esc(article.category) + '</span>' +
            '</a>' +
            '<div class="p-5 flex-1 flex flex-col gap-3">' +
                '<div class="flex items-center gap-2 text-[11px] text-slate-400">' +
                    '<span>' + ui.esc(dateLabel(article.published_at)) + '</span><span aria-hidden="true">·</span>' +
                    '<span>' + ui.esc(article.reading_time_minutes || 0) + ' min read</span>' +
                '</div>' +
                '<h3 class="text-base font-bold text-slate-900 leading-snug line-clamp-2"><a href="' + url + '" class="hover:text-brand-800 transition-colors">' + ui.esc(article.title) + '</a></h3>' +
                '<p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">' + ui.esc(article.excerpt || '') + '</p>' +
                '<div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-2">' +
                    '<span class="text-[11px] font-semibold text-slate-500 truncate">' + ui.esc(article.author_name || '') + '</span>' +
                    '<a href="' + url + '" class="text-[11px] font-bold text-brand-700 hover:text-brand-800 inline-flex items-center gap-1 flex-shrink-0">Read</a>' +
                '</div>' +
            '</div></article>';
    }

    function render(response) {
        const data = response.data || {};
        const articles = data.articles || [];
        const meta = response.meta && response.meta.pagination ? response.meta.pagination : null;

        renderCategories(data.categories || []);
        renderFeatured((!search && !category) ? data.featured : null);

        if (!articles.length) {
            results.innerHTML = '<div class="bg-white rounded-2xl border border-slate-200/90 p-12 text-center max-w-lg mx-auto space-y-4">' +
                '<h2 class="text-lg font-extrabold text-slate-900 font-heading">No Articles Found</h2>' +
                '<p class="text-xs sm:text-sm text-slate-600 leading-relaxed">We could not find any insights matching your criteria. Try a different keyword or reset the filters.</p>' +
                '<a href="/blog" class="btn-outline btn-sm">Reset All Filters</a></div>';
            return;
        }

        results.innerHTML = '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6" id="blog-grid">' + articles.map(card).join('') + '</div>' +
            '<div id="blog-pagination" class="pt-2 flex justify-center"></div>';
        ui.pagination(meta, document.getElementById('blog-pagination'), function (next) {
            page = next;
            load();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    function renderSkeletons() {
        if (categoryWrap && !categoryWrap.children.length) {
            categoryWrap.innerHTML = ['w-14', 'w-28', 'w-24', 'w-32', 'w-24'].map(function (w) {
                return '<span class="h-9 ' + w + ' rounded-full bg-emerald-100/80 animate-pulse inline-block" aria-hidden="true"></span>';
            }).join('');
        }
        if (featuredWrap && !search && !category && page === 1) {
            featuredWrap.innerHTML = '<div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs grid grid-cols-1 lg:grid-cols-12 animate-pulse" aria-hidden="true">' +
                '<div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between gap-6">' +
                    '<div class="space-y-4">' +
                        '<div class="flex items-center gap-3"><span class="h-5 w-24 rounded-full bg-slate-200"></span><span class="h-3 w-16 rounded bg-slate-100"></span></div>' +
                        '<div class="h-7 bg-slate-200 rounded w-5/6"></div>' +
                        '<div class="h-7 bg-slate-200 rounded w-2/3"></div>' +
                        '<div class="space-y-2 pt-1"><div class="h-3.5 bg-slate-100 rounded w-full"></div><div class="h-3.5 bg-slate-100 rounded w-4/5"></div></div>' +
                    '</div>' +
                    '<div class="pt-4 border-t border-slate-100 flex items-center justify-between">' +
                        '<div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-slate-200"></span><div class="space-y-1.5"><div class="h-3 w-24 bg-slate-200 rounded"></div><div class="h-2.5 w-16 bg-slate-100 rounded"></div></div></div>' +
                        '<div class="h-9 w-28 bg-slate-200 rounded-full"></div>' +
                    '</div>' +
                '</div>' +
                '<div class="lg:col-span-5 min-h-[220px] sm:min-h-[280px] bg-slate-200"></div></div>';
        }
        results.innerHTML = '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 animate-pulse" aria-hidden="true">' +
            Array.from({ length: 6 }).map(function () {
                return '<div class="bg-white rounded-xl border border-slate-200/90 overflow-hidden flex flex-col">' +
                    '<div class="h-40 sm:h-44 bg-slate-200"></div>' +
                    '<div class="p-5 flex-1 flex flex-col gap-3">' +
                        '<div class="flex items-center gap-2"><span class="h-3 w-20 bg-slate-100 rounded"></span><span class="h-3 w-14 bg-slate-100 rounded"></span></div>' +
                        '<div class="h-4 bg-slate-200 rounded w-5/6"></div>' +
                        '<div class="h-4 bg-slate-200 rounded w-2/3"></div>' +
                        '<div class="h-3 bg-slate-100 rounded w-full"></div>' +
                        '<div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between"><span class="h-3 w-24 bg-slate-100 rounded"></span><span class="h-3 w-10 bg-slate-200 rounded"></span></div>' +
                    '</div></div>';
            }).join('') + '</div>';
    }

    function load() {
        renderSkeletons();
        const query = {};
        if (search) query.search = search;
        if (category) query.category = category;
        if (page > 1) query.page = page;
        api.get('/public/blog', query).then(render).catch(function (error) {
            ui.error(results, error, load);
        });
    }

    load();
})();
