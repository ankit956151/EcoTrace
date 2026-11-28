(function () {
    'use strict';

    const root = document.querySelector('[data-page="seller-documents"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const list = document.getElementById('documents-list');
    const form = document.getElementById('document-upload');
    const typeLabels = {
        pollution_board_license: 'State Pollution Control Board authorization',
        corporate_registration: 'Corporate registration certificate',
        hazardous_transport_permit: 'Hazardous materials transport permit',
        gst_certificate: 'GST registration certificate',
    };

    function sizeLabel(bytes) {
        const kb = (parseInt(bytes, 10) || 0) / 1024;
        return kb >= 1024 ? (kb / 1024).toFixed(1) + ' MB' : Math.max(1, Math.round(kb)) + ' KB';
    }

    function replaceForm(doc) {
        return '<details class="group rounded-xl border border-slate-200 bg-slate-50/60 open:bg-white open:shadow-sm">' +
            '<summary class="cursor-pointer list-none px-4 py-3 flex items-center justify-between gap-2 text-xs font-semibold text-slate-700 rounded-xl">' +
                '<span>' + (doc.verification_status === 'rejected' ? 'Re-upload corrected file' : 'Replace this file') + '</span>' +
                '<svg class="w-4 h-4 text-slate-400 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>' +
            '</summary>' +
            '<form data-replace="' + ui.esc(doc.uuid) + '" class="px-4 pb-4 pt-1 space-y-3 border-t border-slate-100" novalidate>' +
                '<div data-field><label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Permit / registration number</label>' +
                    '<input name="document_number" value="' + ui.esc(doc.document_number || '') + '" required class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm"></div>' +
                '<div data-field><label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">Expiration date</label>' +
                    '<input name="expires_at" type="date" value="' + ui.esc(doc.expiry_date || '') + '" required class="w-full min-h-[44px] rounded-lg border-slate-300 text-sm"></div>' +
                '<div data-field><label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">New file</label>' +
                    '<input type="file" name="document_file" required accept=".pdf,.png,.jpg,.jpeg" class="w-full text-xs text-slate-700 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-slate-800 file:text-white file:text-xs file:font-semibold border border-slate-300 rounded-lg p-1.5"></div>' +
                '<button type="submit" class="btn-primary text-xs justify-center w-full sm:w-auto">Submit replacement for review</button>' +
            '</form></details>';
    }

    function documentItem(doc) {
        const approved = doc.verification_status === 'approved';
        const canPreview = ['application/pdf', 'image/png', 'image/jpeg'].indexOf(String(doc.mime_type || '').toLowerCase()) !== -1;

        return '<li class="p-4 sm:p-5 space-y-3">' +
            '<div class="flex items-start gap-3">' +
                '<span class="w-10 h-10 rounded-lg bg-slate-50 border border-slate-200 text-slate-500 flex items-center justify-center shrink-0">' +
                    '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></span>' +
                '<div class="min-w-0 flex-1">' +
                    '<div class="flex flex-wrap items-center gap-2"><h3 class="text-sm font-bold text-slate-900 truncate">' +
                        ui.esc(typeLabels[doc.document_type] || String(doc.document_type || '').replace(/_/g, ' ')) + '</h3>' + ui.badge(doc.verification_status) + '</div>' +
                    '<p class="mt-1 text-[11px] text-slate-500 truncate" title="' + ui.esc(doc.original_filename) + '">' + ui.esc(doc.original_filename) + '</p>' +
                    '<dl class="mt-1.5 flex flex-wrap gap-x-4 gap-y-1 text-[11px] text-slate-600">' +
                        '<div class="flex gap-1"><dt class="text-slate-400">Reg:</dt><dd class="font-mono font-semibold text-slate-700 break-all">' + ui.esc(doc.document_number || 'not recorded') + '</dd></div>' +
                        '<div class="flex gap-1"><dt class="text-slate-400">Expires:</dt><dd class="font-semibold">' + ui.esc(doc.expiry_date || 'Permanent') + '</dd></div>' +
                        '<div class="flex gap-1"><dt class="text-slate-400">Size:</dt><dd class="font-semibold tabular-nums">' + sizeLabel(doc.file_size) + '</dd></div>' +
                        '<div class="flex gap-1"><dt class="text-slate-400">Uploaded:</dt><dd class="font-semibold">' + ui.formatDate(doc.created_at) + '</dd></div>' +
                    '</dl></div></div>' +
            '<div class="flex flex-wrap items-center gap-2 sm:pl-[3.25rem]">' +
                (canPreview ? '<a href="' + ui.esc(doc.view_url) + '" target="_blank" rel="noopener" class="btn-outline text-xs">View</a>' : '') +
                '<a href="' + ui.esc(doc.download_url) + '" class="btn-outline text-xs">Download</a>' +
                (approved ? '<span class="text-[11px] text-slate-400">Approved file is locked</span>' :
                    '<button type="button" data-delete="' + ui.esc(doc.uuid) + '" class="btn-outline text-xs text-rose-700 border-rose-200 hover:bg-rose-50">Delete</button>') +
            '</div>' +
            (!approved ? replaceForm(doc) : '') +
            '</li>';
    }

    function render(response) {
        const data = response.data || {};
        const docs = data.documents || [];
        const counts = data.counts || {};

        document.getElementById('org-status').innerHTML = ui.badge(counts.approved ? 'verified' : 'pending');
        document.getElementById('document-total').textContent = (counts.total || docs.length) + ' on file';
        document.getElementById('count-approved').textContent = counts.approved || 0;
        document.getElementById('count-pending').textContent = counts.pending || 0;
        document.getElementById('count-rejected').textContent = counts.rejected || 0;

        if (!docs.length) {
            list.innerHTML = ui.empty('No documents uploaded', 'Your organization has not submitted compliance certificates yet. Upload your SPCB authorization to start the verification process.');
            return;
        }
        list.innerHTML = '<ul class="divide-y divide-slate-100">' + docs.map(documentItem).join('') + '</ul>';
    }

    function load() {
        list.innerHTML = ui.skeleton(4);
        api.get('/seller/documents').then(render).catch(function (error) {
            ui.error(list, error, load);
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        ui.clearErrors(form);
        const data = new FormData(form);
        if (!data.get('document_file') || !data.get('document_file').name) {
            ui.fieldError(form, 'document_file', 'Select a document file to upload.');
            return;
        }
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        api.request('POST', '/seller/documents', data).then(function () {
            window.EcoTrace.toast('Document uploaded and queued for admin review.', 'success');
            form.reset();
            load();
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
            ui.showErrors(form, error.errors);
        }).finally(function () {
            button.disabled = false;
        });
    });

    list.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-delete]');
        if (!button) return;
        const uuid = button.getAttribute('data-delete');
        if (!window.confirm('Remove this document from your compliance file?')) return;
        api.delete('/seller/documents/' + encodeURIComponent(uuid)).then(function () {
            window.EcoTrace.toast('Document removed.', 'success');
            load();
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
        });
    });

    list.addEventListener('submit', function (event) {
        const replace = event.target.closest('form[data-replace]');
        if (!replace) return;
        event.preventDefault();
        ui.clearErrors(replace);

        const uuid = replace.getAttribute('data-replace');
        const data = new FormData(replace);
        data.append('_method', 'PUT');

        const button = replace.querySelector('button[type="submit"]');
        button.disabled = true;
        api.upload('/seller/documents/' + encodeURIComponent(uuid), data).then(function () {
            window.EcoTrace.toast('Replacement queued for re-verification.', 'success');
            load();
        }).catch(function (error) {
            window.EcoTrace.toast(error.message, 'error');
            ui.showErrors(replace, error.errors);
        }).finally(function () {
            button.disabled = false;
        });
    });

    load();
})();
