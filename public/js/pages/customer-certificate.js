(function () {
    'use strict';

    const root = document.querySelector('[data-page="customer-certificate"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const uuid = root.getAttribute('data-uuid');

    function render(request) {
        const reference = request.reference_no || '';
        const year = (request.updated_at ? new Date(request.updated_at) : new Date()).getFullYear();
        const items = request.items || [];
        const outcomes = request.processing_outcomes || [];
        const partner = request.active_assignment && request.active_assignment.partner
            ? request.active_assignment.partner.company_name : 'EcoTrace Authorized Collection Partner';
        const customer = request.customer ? request.customer.name : '—';
        const address = [request.pickup_address, request.pickup_city].filter(Boolean).join(', ');

        document.title = 'Recycling Certificate — ' + reference;
        document.getElementById('certificate-number').textContent = 'CERT-' + year + '-' + reference.slice(-6).toUpperCase();
        document.getElementById('certificate-reference').textContent = reference;
        document.getElementById('certificate-date').textContent = ui.formatDate(request.updated_at);
        document.getElementById('certificate-customer').textContent = customer;
        document.getElementById('certificate-address').textContent = address || '—';
        document.getElementById('certificate-partner').textContent = partner;

        const tbody = document.getElementById('certificate-items');
        if (tbody) {
            tbody.innerHTML = items.length ? items.map(function (item, index) {
                const outcome = outcomes[index];
                const outcomeLabel = outcome
                    ? (outcome.outcome_type ? String(outcome.outcome_type).replace(/_/g, ' ') : 'Processed') +
                      (outcome.recovered_materials_summary ? ' — ' + outcome.recovered_materials_summary : '')
                    : 'Recovered — see processing outcome record';
                return '<tr>' +
                    '<td class="py-3 px-3.5 font-bold text-slate-900 break-words align-top">' + ui.esc((item.category && item.category.name) || 'Electronics') + '</td>' +
                    '<td class="py-3 px-3.5 text-slate-700 break-words align-top">' + ui.esc(item.item_name) + '</td>' +
                    '<td class="py-3 px-3.5 font-bold text-slate-900 whitespace-nowrap align-top">' + ui.esc(item.quantity) + ' unit(s)</td>' +
                    '<td class="py-3 px-3.5 text-emerald-800 font-semibold break-words capitalize align-top">' + ui.esc(outcomeLabel) + '</td>' +
                '</tr>';
            }).join('') : '<tr><td colspan="4" class="text-center text-slate-400 py-6">No items recorded.</td></tr>';
        }

        const mobileList = document.getElementById('certificate-items-mobile');
        if (mobileList) {
            mobileList.innerHTML = items.length ? items.map(function (item, index) {
                const outcome = outcomes[index];
                const outcomeLabel = outcome
                    ? (outcome.outcome_type ? String(outcome.outcome_type).replace(/_/g, ' ') : 'Processed') +
                      (outcome.recovered_materials_summary ? ' — ' + outcome.recovered_materials_summary : '')
                    : 'Recovered — see processing outcome record';
                return '<div class="p-3.5 rounded-xl border border-slate-200 bg-white space-y-1.5 text-xs">' +
                    '<div class="flex items-center justify-between gap-2">' +
                        '<span class="font-bold text-slate-900">' + ui.esc((item.category && item.category.name) || 'Electronics') + '</span>' +
                        '<span class="px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold text-[10px] shrink-0">' + ui.esc(item.quantity) + ' unit(s)</span>' +
                    '</div>' +
                    '<p class="text-slate-700 font-medium break-words">' + ui.esc(item.item_name) + '</p>' +
                    '<p class="text-emerald-800 font-semibold text-[11px] capitalize break-words">' + ui.esc(outcomeLabel) + '</p>' +
                '</div>';
            }).join('') : '<div class="p-4 rounded-xl border border-slate-200 bg-white text-center text-xs text-slate-400">No items recorded.</div>';
        }
    }

    api.get('/customer/certificates/' + encodeURIComponent(uuid)).then(function (response) {
        render(response.data || {});
    }).catch(function (error) {
        window.EcoTrace.toast(error.message, 'error');
    });

    const downloadBtn = document.getElementById('download-certificate-pdf');
    const downloadLabel = document.getElementById('download-pdf-label');

    if (downloadBtn) {
        downloadBtn.addEventListener('click', function () {
            const sheet = document.querySelector('.certificate-sheet');
            const certNo = (document.getElementById('certificate-number')?.textContent || 'EcoTrace-Certificate').trim();
            const filename = certNo.replace(/[^A-Za-z0-9\-_]/g, '') + '.pdf';

            if (typeof window.html2pdf === 'undefined' || !sheet) {
                window.print();
                return;
            }

            downloadBtn.disabled = true;
            if (downloadLabel) downloadLabel.textContent = 'Generating PDF…';

            const opt = {
                margin: [8, 8, 8, 8],
                filename: filename,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true, logging: false },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            window.html2pdf().set(opt).from(sheet).save().then(function () {
                downloadBtn.disabled = false;
                if (downloadLabel) downloadLabel.textContent = 'Download PDF';
                if (window.EcoTrace && window.EcoTrace.toast) {
                    window.EcoTrace.toast('Certificate PDF downloaded.', 'success');
                }
            }).catch(function () {
                downloadBtn.disabled = false;
                if (downloadLabel) downloadLabel.textContent = 'Download PDF';
                window.print();
            });
        });
    }
})();
