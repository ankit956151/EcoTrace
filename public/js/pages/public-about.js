(function () {
    'use strict';

    const root = document.querySelector('[data-page="public-about"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;

    function numeric(value) {
        return (parseInt(value, 10) || 0).toLocaleString('en-IN');
    }

    api.get('/public/about').then(function (response) {
        const stats = (response.data && response.data.statistics) || {};
        const weight = document.getElementById('stat-weight');
        const items = document.getElementById('stat-items');
        const pickups = document.getElementById('stat-pickups');
        const partners = document.getElementById('stat-partners');
        if (weight) weight.textContent = numeric(stats.total_weight_kg);
        if (items) items.textContent = numeric(stats.total_items_processed);
        if (pickups) pickups.textContent = numeric(stats.completed_pickups);
        if (partners) partners.textContent = numeric(stats.verified_partners);
    }).catch(function () {
        // Statistics are non-critical; static copy stays intact.
    });
})();
