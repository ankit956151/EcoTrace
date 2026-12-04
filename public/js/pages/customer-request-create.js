(function () {
    'use strict';

    const root = document.querySelector('[data-page="customer-request-create"]');
    if (!root || !window.EcoTrace || !window.EcoTrace.api) return;

    const api = window.EcoTrace.api;
    const ui = window.EcoTrace.ui;
    const form = document.getElementById('pickup-form');
    const container = document.getElementById('items-container');
    const picker = document.getElementById('category-picker');
    const search = document.getElementById('category-search');
    const emptyState = document.getElementById('items-empty');
    const summaryEl = document.getElementById('items-summary');
    let categories = [];
    let itemIndex = 0;
    let step = 1;

    // Lucide paths shared with resources/views/components/icon.blade.php
    const ICONS = {
        smartphone: '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>',
        laptop: '<path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/>',
        tablet: '<rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><line x1="12" x2="12.01" y1="18" y2="18"/>',
        monitor: '<rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/>',
        tv: '<rect width="20" height="15" x="2" y="7" rx="2"/><polyline points="17 2 12 7 7 2"/>',
        printer: '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/>',
        battery: '<rect width="16" height="10" x="2" y="7" rx="2" ry="2"/><line x1="22" x2="22" y1="11" y2="13"/><line x1="6" x2="6" y1="11" y2="13"/><line x1="10" x2="10" y1="11" y2="13"/>',
        cpu: '<rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/>',
        'washing-machine': '<rect width="18" height="20" x="3" y="2" rx="2"/><circle cx="12" cy="13" r="5"/><path d="M12 18a2.5 2.5 0 0 0 0-5 2.5 2.5 0 0 1 0-5"/><path d="M7 6h.01"/><path d="M11 6h.01"/>',
        radio: '<path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/>',
        package: '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
        trash: '<path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>',
        plus: '<path d="M5 12h14"/><path d="M12 5v14"/>',
        minus: '<path d="M5 12h14"/>',
        check: '<path d="M20 6 9 17l-5-5"/>',
        wrench: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        alert: '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
    };

    const CODE_ICON = {
        phones: 'smartphone',
        laptops: 'laptop',
        tablets: 'tablet',
        desktop_computers: 'monitor',
        monitors: 'tv',
        printers: 'printer',
        batteries: 'battery',
        components: 'cpu',
        large_appliances: 'washing-machine',
        consumer_elec: 'radio',
        comp_it: 'laptop',
    };

    const CONDITIONS = [
        { value: 'working', label: 'Working', hint: 'Powers on & usable', icon: 'check', badge: 'badge-success' },
        { value: 'repairable', label: 'Repairable', hint: 'Faulty but fixable', icon: 'wrench', badge: 'badge-info' },
        { value: 'scrap', label: 'Scrap', hint: 'Broken / dead', icon: 'trash', badge: 'badge-neutral' },
        { value: 'hazardous', label: 'Hazardous', hint: 'Leaking / unsafe', icon: 'alert', badge: 'badge-danger' },
    ];
    const CONDITION_META = {};
    CONDITIONS.forEach(function (item) { CONDITION_META[item.value] = item; });

    function iconSvg(name, cls) {
        const path = ICONS[name] || ICONS.package;
        return '<svg class="' + (cls || 'w-5 h-5') + '" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">' + path + '</svg>';
    }

    function iconKey(category) {
        if (!category) return 'package';
        if (category.icon && ICONS[category.icon]) return category.icon;
        const alias = CODE_ICON[category.code];
        return alias && ICONS[alias] ? alias : 'package';
    }

    function categoryByUuid(uuid) {
        return categories.find(function (category) { return category.uuid === uuid; }) || null;
    }

    function categoryOptions(selectedUuid) {
        return categories.map(function (category) {
            return '<option value="' + ui.esc(category.uuid) + '"' +
                (category.uuid === selectedUuid ? ' selected' : '') + '>' +
                ui.esc(category.name) + '</option>';
        }).join('');
    }

    function conditionOptions(index) {
        return CONDITIONS.map(function (condition) {
            return '<label class="cursor-pointer">' +
                '<input type="radio" name="items[' + index + '][condition]" value="' + condition.value + '" class="peer sr-only"' +
                    (condition.value === 'working' ? ' checked' : '') + '>' +
                '<span class="flex h-full flex-col gap-0.5 rounded-xl border border-slate-200 bg-white p-3 text-slate-600 transition-colors hover:border-emerald-300 peer-checked:border-brand-700 peer-checked:bg-brand-50 peer-checked:text-brand-800 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500 peer-focus-visible:ring-offset-2">' +
                    '<span class="flex items-center gap-1.5 text-xs font-bold">' + iconSvg(condition.icon, 'w-4 h-4') + condition.label + '</span>' +
                    '<span class="text-[10px] font-medium text-slate-400">' + condition.hint + '</span>' +
                '</span>' +
            '</label>';
        }).join('');
    }

    function renderCategoryPicker() {
        if (!picker) return;
        picker.innerHTML = '';

        if (!categories.length) {
            picker.innerHTML = '<p class="col-span-full text-xs text-slate-400 py-3">No categories available right now.</p>';
            picker.setAttribute('aria-busy', 'false');
            return;
        }

        categories.forEach(function (category) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'group flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white p-3 text-left transition-all hover:border-emerald-400 hover:shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2';
            button.setAttribute('data-add-category', category.uuid);
            button.setAttribute('data-name', String(category.name).toLowerCase());
            button.innerHTML =
                '<span class="w-10 h-10 shrink-0 rounded-lg bg-emerald-50 text-brand-700 border border-emerald-100 flex items-center justify-center transition-colors group-hover:bg-brand-700 group-hover:text-white group-hover:border-brand-700">' +
                    iconSvg(iconKey(category), 'w-5 h-5') +
                '</span>' +
                '<span class="min-w-0">' +
                    '<span class="block text-sm font-semibold text-slate-800 truncate">' + ui.esc(category.name) + '</span>' +
                    '<span class="block text-[11px] text-slate-500">Tap to add</span>' +
                '</span>' +
                '<span class="ml-auto text-slate-300 group-hover:text-brand-700 transition-colors">' + iconSvg('plus', 'w-4 h-4') + '</span>';
            picker.appendChild(button);
        });

        picker.setAttribute('aria-busy', 'false');
    }

    function addItemRow(categoryUuid) {
        if (!categories.length) {
            window.EcoTrace.toast('Categories are still loading. Try again in a moment.', 'error');
            return null;
        }

        const selectedUuid = categoryUuid || categories[0].uuid;
        const index = itemIndex++;
        const row = document.createElement('div');
        row.className = 'item-row rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden';
        row.setAttribute('data-row', index);
        row.innerHTML =
            '<div class="flex items-start gap-3 p-4 border-b border-slate-100 bg-slate-50/60">' +
                '<span class="js-cat-icon w-11 h-11 shrink-0 rounded-xl bg-emerald-50 border border-emerald-100 text-brand-700 flex items-center justify-center"></span>' +
                '<div class="min-w-0 flex-1">' +
                    '<p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Item #<span class="js-item-no">' + (index + 1) + '</span></p>' +
                    '<p class="js-cat-name text-sm font-bold text-slate-900 truncate"></p>' +
                '</div>' +
                '<button type="button" data-remove class="inline-flex items-center gap-1.5 min-h-[36px] px-2.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-300 transition-colors" aria-label="Remove item">' +
                    iconSvg('trash', 'w-4 h-4') + '<span class="hidden sm:inline">Remove</span>' +
                '</button>' +
            '</div>' +
            '<div class="p-4 space-y-4">' +
                '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">' +
                    '<div data-field>' +
                        '<label class="form-label" for="item-cat-' + index + '">Category *</label>' +
                        '<select id="item-cat-' + index + '" name="items[' + index + '][category_uuid]" required class="form-select js-cat-select">' + categoryOptions(selectedUuid) + '</select>' +
                    '</div>' +
                    '<div data-field class="lg:col-span-2">' +
                        '<label class="form-label" for="item-name-' + index + '">Item name / model *</label>' +
                        '<input id="item-name-' + index + '" name="items[' + index + '][item_name]" required placeholder="e.g. Dell Inspiron 15 Laptop" class="form-input js-item-name">' +
                    '</div>' +
                    '<div data-field>' +
                        '<label class="form-label" for="item-qty-' + index + '">Quantity *</label>' +
                        '<div class="inline-flex items-stretch rounded-lg border border-slate-300 bg-white overflow-hidden">' +
                            '<button type="button" data-qty="dec" aria-label="Decrease quantity" class="w-11 min-h-[44px] flex items-center justify-center text-slate-600 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 transition-colors">' + iconSvg('minus', 'w-4 h-4') + '</button>' +
                            '<input id="item-qty-' + index + '" name="items[' + index + '][quantity]" type="number" min="1" max="1000" value="1" required class="js-qty w-16 min-h-[44px] text-center border-0 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-600/25">' +
                            '<button type="button" data-qty="inc" aria-label="Increase quantity" class="w-11 min-h-[44px] flex items-center justify-center text-slate-600 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 transition-colors">' + iconSvg('plus', 'w-4 h-4') + '</button>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div data-field>' +
                    '<span class="form-label">Working condition *</span>' +
                    '<div class="js-condition-group grid grid-cols-2 sm:grid-cols-4 gap-2">' + conditionOptions(index) + '</div>' +
                '</div>' +
            '</div>';

        container.appendChild(row);
        refreshItemHeader(row);
        renumberItems();
        updateSummary();

        const nameInput = row.querySelector('.js-item-name');
        if (nameInput) nameInput.focus();
        row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        return row;
    }

    function refreshItemHeader(row) {
        if (!row) return;
        const select = row.querySelector('.js-cat-select');
        const category = select ? categoryByUuid(select.value) : null;
        const icon = row.querySelector('.js-cat-icon');
        const name = row.querySelector('.js-cat-name');
        if (icon) icon.innerHTML = iconSvg(iconKey(category), 'w-5 h-5');
        if (name) name.textContent = category ? category.name : 'Uncategorised';
    }

    function renumberItems() {
        Array.from(container.querySelectorAll('.item-row')).forEach(function (row, i) {
            const no = row.querySelector('.js-item-no');
            if (no) no.textContent = i + 1;
            const remove = row.querySelector('[data-remove]');
            if (remove) remove.setAttribute('aria-label', 'Remove item ' + (i + 1));
        });
    }

    function updateSummary() {
        const rows = Array.from(container.querySelectorAll('.item-row'));
        const units = rows.reduce(function (sum, row) {
            return sum + (parseInt(row.querySelector('.js-qty').value, 10) || 0);
        }, 0);
        if (summaryEl) {
            summaryEl.textContent = rows.length + (rows.length === 1 ? ' item' : ' items') + ' \u00b7 ' + units + (units === 1 ? ' unit' : ' units');
        }
        if (emptyState) emptyState.classList.toggle('hidden', rows.length > 0);
    }

    function markField(field, ok) {
        if (!field) return;
        field.classList.toggle('border-rose-400', !ok);
        field.classList.toggle('ring-2', !ok);
        field.classList.toggle('ring-rose-300', !ok);
    }

    function validateStep1() {
        const rows = container.querySelectorAll('.item-row');
        if (!rows.length) {
            window.EcoTrace.toast('Add at least one item before continuing.', 'error');
            return false;
        }
        if (!categories.length) {
            window.EcoTrace.toast('Categories are still loading. Try again in a moment.', 'error');
            return false;
        }

        let valid = true;
        let firstInvalid = null;

        rows.forEach(function (row) {
            const select = row.querySelector('.js-cat-select');
            const name = row.querySelector('.js-item-name');
            const qty = row.querySelector('.js-qty');
            const condition = row.querySelector('input[type="radio"][name$="[condition]"]:checked');

            [select, name, qty].forEach(function (field) {
                if (!field) return;
                const filled = String(field.value).trim() !== '';
                const ok = field === qty ? filled && parseInt(field.value, 10) >= 1 : filled;
                markField(field, ok);
                if (!ok) {
                    valid = false;
                    if (!firstInvalid) firstInvalid = field;
                }
            });

            if (!condition) {
                valid = false;
                const group = row.querySelector('.js-condition-group');
                if (group) group.classList.add('ring-2', 'ring-rose-300', 'rounded-xl');
            }
        });

        if (!valid) {
            window.EcoTrace.toast('Complete the highlighted item fields before continuing.', 'error');
            if (firstInvalid) firstInvalid.focus();
        }

        return valid;
    }

    function collectItems() {
        return Array.from(container.querySelectorAll('.item-row')).map(function (row) {
            const condition = row.querySelector('input[type="radio"][name$="[condition]"]:checked');
            return {
                category_uuid: row.querySelector('.js-cat-select').value,
                item_name: row.querySelector('.js-item-name').value.trim(),
                quantity: parseInt(row.querySelector('.js-qty').value, 10) || 1,
                condition: condition ? condition.value : 'working',
            };
        });
    }

    function setFieldError(input, message) {
        if (!input) return;
        const wrap = input.closest('[data-field]');
        if (!wrap) return;
        const err = wrap.querySelector('.field-error');
        if (message) {
            input.classList.add('border-rose-400');
            input.setAttribute('aria-invalid', 'true');
            if (err) {
                err.textContent = message;
                err.classList.remove('hidden');
            }
        } else {
            input.classList.remove('border-rose-400');
            input.removeAttribute('aria-invalid');
            if (err) {
                err.textContent = '';
                err.classList.add('hidden');
            }
        }
    }

    function validateStepField(input) {
        if (!input) return true;
        const name = input.name;
        const val = (input.value || '').trim();

        if (input.required && !val) {
            setFieldError(input, 'Required.');
            return false;
        }
        if (name === 'pickup_address' && val.length < 5) {
            setFieldError(input, 'Enter full street address (min 5 characters).');
            return false;
        }
        if (name === 'pickup_city' && val.length < 2) {
            setFieldError(input, 'Enter a valid city name.');
            return false;
        }
        if (name === 'pickup_postal_code' && !/^[1-9][0-9]{5}$/.test(val)) {
            setFieldError(input, 'Enter a valid 6-digit PIN code (e.g. 400001).');
            return false;
        }
        if (name === 'preferred_date') {
            const today = new Date().toISOString().split('T')[0];
            if (val < today) {
                setFieldError(input, 'Choose today or a future pickup date.');
                return false;
            }
        }

        setFieldError(input, '');
        return true;
    }

    ['pickup_address', 'pickup_city', 'pickup_postal_code', 'preferred_date', 'preferred_time_slot'].forEach(function (fieldName) {
        const input = form.elements[fieldName];
        if (!input) return;
        input.addEventListener('blur', function () { validateStepField(input); });
        input.addEventListener('input', function () {
            if (input.getAttribute('aria-invalid') === 'true') validateStepField(input);
        });
    });

    function goTo(target) {
        if (target > 1 && step === 1 && !validateStep1()) return;

        if (target > 2 && step <= 2) {
            const required = ['pickup_address', 'pickup_city', 'pickup_postal_code'];
            let firstInvalid = null;
            required.forEach(function (name) {
                const input = form.elements[name];
                if (!validateStepField(input) && !firstInvalid) {
                    firstInvalid = input;
                }
            });
            if (firstInvalid) {
                firstInvalid.focus();
                window.EcoTrace.toast('Please fix the highlighted location fields.', 'error');
                return;
            }
        }

        if (target > 3 && step <= 3) {
            const dateInput = form.elements.preferred_date;
            if (!validateStepField(dateInput)) {
                dateInput.focus();
                window.EcoTrace.toast('Please choose a valid pickup date.', 'error');
                return;
            }
        }

        if (target === 4) prepareReview();

        for (let i = 1; i <= 4; i++) {
            document.getElementById('step-' + i).classList.toggle('hidden', i !== target);
            const tab = document.getElementById('step-tab-' + i);
            const badge = tab.querySelector('[data-step-badge]');
            const base = 'py-2.5 px-2 rounded-xl flex items-center justify-center gap-1.5 transition-colors ';
            if (i === target) {
                tab.className = base + 'bg-brand-50 border border-brand-200 text-brand-900 font-bold';
                if (badge) badge.className = 'w-5 h-5 rounded-full bg-brand-700 text-white flex items-center justify-center text-[10px] shrink-0';
            } else if (i < target) {
                tab.className = base + 'bg-emerald-50 border border-emerald-200 text-brand-700 font-semibold';
                if (badge) badge.className = 'w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] shrink-0';
            } else {
                tab.className = base + 'bg-slate-50 border border-slate-200 text-slate-500';
                if (badge) badge.className = 'w-5 h-5 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center text-[10px] shrink-0';
            }
        }

        step = target;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function prepareReview() {
        const address = document.getElementById('review-address');
        const cityPin = document.getElementById('review-city-pin');
        const schedule = document.getElementById('review-schedule');
        const reviewItems = document.getElementById('review-items');

        if (address) address.textContent = form.elements.pickup_address.value || '\u2014';
        if (cityPin) {
            const city = form.elements.pickup_city.value;
            const pin = form.elements.pickup_postal_code.value;
            cityPin.textContent = city + (pin ? ' - ' + pin : '');
        }
        if (schedule) {
            const date = form.elements.preferred_date.value || 'No date selected';
            schedule.textContent = date + ' (' + form.elements.preferred_time_slot.value + ')';
        }

        if (reviewItems) {
            reviewItems.innerHTML = collectItems().map(function (item) {
                const category = categoryByUuid(item.category_uuid);
                const meta = CONDITION_META[item.condition] || CONDITION_META.working;
                return '<div class="flex items-center gap-3 rounded-lg bg-white border border-slate-200 p-2.5">' +
                    '<span class="w-9 h-9 shrink-0 rounded-lg bg-emerald-50 text-brand-700 border border-emerald-100 flex items-center justify-center">' +
                        iconSvg(iconKey(category), 'w-4 h-4') +
                    '</span>' +
                    '<div class="min-w-0 flex-1">' +
                        '<p class="text-sm font-semibold text-slate-800 truncate">' + ui.esc(item.item_name || 'Item') + '</p>' +
                        '<p class="text-[11px] text-slate-500 truncate">' + ui.esc(category ? category.name : 'Uncategorised') + ' \u00b7 Qty ' + item.quantity + '</p>' +
                    '</div>' +
                    '<span class="badge ' + meta.badge + '">' + meta.label + '</span>' +
                '</div>';
            }).join('');
        }
    }

    function localISODate(date) {
        return new Date(date.getTime() - date.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    }

    function initDate() {
        const today = new Date();
        const preferred = new Date();
        preferred.setDate(preferred.getDate() + 2);
        form.elements.preferred_date.min = localISODate(today);
        form.elements.preferred_date.value = localISODate(preferred);
    }

    if (picker) {
        picker.addEventListener('click', function (event) {
            const button = event.target.closest('[data-add-category]');
            if (button) addItemRow(button.getAttribute('data-add-category'));
        });
    }

    if (search) {
        search.addEventListener('input', function () {
            const query = search.value.trim().toLowerCase();
            picker.querySelectorAll('[data-add-category]').forEach(function (button) {
                const match = !query || button.getAttribute('data-name').indexOf(query) !== -1;
                button.classList.toggle('hidden', !match);
            });
        });
    }

    const addButton = document.getElementById('add-item');
    if (addButton) addButton.addEventListener('click', function () { addItemRow(); });

    form.addEventListener('click', function (event) {
        const next = event.target.closest('[data-next]');
        if (next) { goTo(parseInt(next.getAttribute('data-next'), 10)); return; }

        const back = event.target.closest('[data-back]');
        if (back) { goTo(parseInt(back.getAttribute('data-back'), 10)); return; }

        const remove = event.target.closest('[data-remove]');
        if (remove) {
            const row = remove.closest('.item-row');
            if (row) {
                row.remove();
                renumberItems();
                updateSummary();
            }
            return;
        }

        const qtyButton = event.target.closest('[data-qty]');
        if (qtyButton) {
            const row = qtyButton.closest('.item-row');
            const input = row.querySelector('.js-qty');
            const delta = qtyButton.getAttribute('data-qty') === 'inc' ? 1 : -1;
            let value = parseInt(input.value, 10);
            if (isNaN(value)) value = 1;
            input.value = Math.min(1000, Math.max(1, value + delta));
            markField(input, true);
            updateSummary();
        }
    });

    container.addEventListener('change', function (event) {
        if (event.target.classList.contains('js-cat-select')) {
            refreshItemHeader(event.target.closest('.item-row'));
            markField(event.target, true);
        }
    });

    container.addEventListener('input', function (event) {
        if (event.target.classList.contains('js-qty')) {
            updateSummary();
        }
        if (event.target.matches('.js-item-name, .js-qty, .js-cat-select')) {
            markField(event.target, true);
        }
    });

    form.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && event.target.tagName !== 'TEXTAREA' && event.target.type !== 'submit') {
            event.preventDefault();
        }
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        ui.clearErrors(form);

        const items = collectItems();
        if (!items.length) {
            window.EcoTrace.toast('Add at least one item.', 'error');
            return;
        }
        if (!form.elements.preferred_date.value) {
            window.EcoTrace.toast('Choose a preferred pickup date.', 'error');
            return;
        }

        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;

        api.post('/customer/requests', {
            pickup_address: form.elements.pickup_address.value.trim(),
            pickup_city: form.elements.pickup_city.value.trim(),
            pickup_postal_code: form.elements.pickup_postal_code.value.trim(),
            preferred_date: form.elements.preferred_date.value,
            preferred_time_slot: form.elements.preferred_time_slot.value,
            special_instructions: form.elements.special_instructions.value.trim() || null,
            items: items,
        }).then(function (response) {
            window.EcoTrace.toast('Pickup request created successfully.', 'success');
            const uuid = response.data && response.data.uuid;
            window.location.href = uuid ? '/customer/requests/' + encodeURIComponent(uuid) : '/customer/requests';
        }).catch(function (error) {
            const errors = error.errors || {};
            const firstKey = Object.keys(errors)[0];
            window.EcoTrace.toast(firstKey ? (Array.isArray(errors[firstKey]) ? errors[firstKey][0] : errors[firstKey]) : error.message, 'error');
            Object.keys(errors).forEach(function (key) {
                if (key.indexOf('items.') === 0) return;
                ui.fieldError(form, key, Array.isArray(errors[key]) ? errors[key][0] : errors[key]);
            });
        }).finally(function () {
            button.disabled = false;
        });
    });

    initDate();

    api.get('/categories').then(function (response) {
        categories = response.data || [];
        renderCategoryPicker();
    }).catch(function (error) {
        if (picker) {
            picker.innerHTML = '<p class="col-span-full text-xs text-rose-600 py-3">Unable to load categories. Please refresh the page.</p>';
            picker.setAttribute('aria-busy', 'false');
        }
        window.EcoTrace.toast('Unable to load e-waste categories: ' + error.message, 'error');
    });
})();
