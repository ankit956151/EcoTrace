(function () {
    'use strict';

    const root = document.querySelector('[data-page="public-blog-show"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const slug = root.getAttribute('data-slug');

    function setMeta(selector, value) {
        const element = document.querySelector(selector);
        if (element && value) {
            element.setAttribute('content', value);
        }
    }

    function longDate(value) {
        if (!value) return '';
        const date = new Date(value);
        return isNaN(date.getTime()) ? '' : date.toLocaleDateString('en-IN', { month: 'long', day: '2-digit', year: 'numeric' });
    }

    function renderArticle(article) {
        document.title = article.title + ' — EcoTrace Insights';

        const description = article.excerpt || article.title || '';
        const url = window.location.href;
        const imageUrl = article.image_url || '';
        setMeta('meta[name="description"]', description);
        setMeta('meta[name="twitter:title"]', document.title);
        setMeta('meta[name="twitter:description"]', description);
        setMeta('meta[property="og:title"]', document.title);
        setMeta('meta[property="og:description"]', description);
        setMeta('meta[property="og:url"]', url);
        setMeta('meta[property="og:type"]', 'article');
        if (imageUrl) {
            setMeta('meta[name="twitter:image"]', imageUrl);
            setMeta('meta[property="og:image"]', imageUrl);
        }

        document.getElementById('article-category').textContent = article.category || 'Article';
        document.getElementById('article-category-crumb').textContent = article.category || 'Article';
        document.getElementById('article-date').textContent = longDate(article.published_at);
        document.getElementById('article-reading').textContent = (article.reading_time_minutes || 0) + ' min read';
        document.getElementById('article-title').textContent = article.title || '';
        document.getElementById('article-excerpt').textContent = article.excerpt || '';
        document.getElementById('article-author').textContent = article.author_name || '';
        document.getElementById('article-author-role').textContent = article.author_role || '';
        document.getElementById('article-author-initial').textContent = (article.author_name || 'E').charAt(0);
        document.getElementById('article-body').innerHTML = article.content || '';

        const imageElement = document.getElementById('article-image');
        if (article.image_url) {
            imageElement.src = article.image_url;
            imageElement.alt = article.title || '';
            imageElement.classList.remove('hidden');
        }

        document.getElementById('share-twitter').href = 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(article.title || '') + '&url=' + encodeURIComponent(url);
        document.getElementById('share-linkedin').href = 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(url);
    }

    function renderRelated(related) {
        if (!related || !related.length) return;
        document.getElementById('related-wrap').classList.remove('hidden');
        document.getElementById('related-list').innerHTML = related.map(function (item) {
            return '<li class="py-3.5"><a href="/blog/' + encodeURIComponent(item.slug) + '" class="block group">' +
                '<span class="text-[9px] font-bold uppercase tracking-wider text-brand-700">' + ui.esc(item.category) + '</span>' +
                '<span class="mt-1 block text-sm font-bold text-slate-900 leading-snug group-hover:text-brand-800 transition-colors line-clamp-2">' + ui.esc(item.title) + '</span>' +
                '<span class="mt-1 block text-[10px] text-slate-400">' + ui.esc(item.reading_time_minutes || 0) + ' min read</span></a></li>';
        }).join('');
    }

    api.get('/public/blog/' + encodeURIComponent(slug)).then(function (response) {
        const data = response.data || {};
        if (!data.article) {
            document.getElementById('article-body').innerHTML = '<p class="text-sm text-slate-500">Article not found.</p>';
            return;
        }
        renderArticle(data.article);
        renderRelated(data.related || []);
    }).catch(function (error) {
        document.getElementById('article-title').textContent = 'Article unavailable';
        document.getElementById('article-body').innerHTML = '<p class="text-sm text-slate-500">' + ui.esc(error.message || 'This article could not be loaded.') + '</p>';
    });
})();
