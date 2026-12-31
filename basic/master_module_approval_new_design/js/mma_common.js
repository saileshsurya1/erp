/**
 * Master Module Approval v2 - Pure Vanilla JavaScript Helpers
 * Zero external libraries or frameworks.
 */
(function () {
    'use strict';

    window.MMA = {
        /**
         * Safely escape HTML text in JS-generated DOM strings.
         */
        esc: function (str) {
            return String(str === null || str === undefined ? '' : str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },

        /**
         * Show/clear inline validation error for a field element.
         */
        setError: function (inputEl, message) {
            if (!inputEl) return;
            var errEl = document.getElementById(inputEl.id + '_error');
            if (!errEl && inputEl.parentElement) {
                errEl = inputEl.parentElement.querySelector('.mma-field-error');
            }
            if (message) {
                inputEl.classList.add('mma-is-invalid');
                if (errEl) errEl.textContent = message;
            } else {
                inputEl.classList.remove('mma-is-invalid');
                if (errEl) errEl.textContent = '';
            }
        },

        /**
         * Validate date range inputs before submitting filter form.
         */
        validateDateRange: function (fromId, toId) {
            var d1 = document.getElementById(fromId);
            var d2 = document.getElementById(toId);
            if (!d1 || !d2) return true;
            var v1 = d1.value.trim();
            var v2 = d2.value.trim();
            this.setError(d1, '');
            this.setError(d2, '');
            if (v1 && v2 && v1 > v2) {
                this.setError(d1, 'From Date cannot be after To Date.');
                d1.focus();
                return false;
            }
            return true;
        },

        /**
         * Show floating alert message inside a container element.
         */
        showAlert: function (container, type, message) {
            if (!container) return;
            var safeType = ['success', 'error', 'warning', 'info'].indexOf(type) >= 0 ? type : 'info';
            var div = document.createElement('div');
            div.className = 'mma-alert mma-alert-' + safeType;
            div.setAttribute('role', 'alert');
            div.innerHTML =
                '<span class="mma-alert-badge">' + this.esc(safeType.toUpperCase()) + '</span>' +
                '<span class="mma-alert-text">' + this.esc(message) + '</span>' +
                '<button type="button" class="mma-alert-close" aria-label="Close">&times;</button>';
            div.querySelector('.mma-alert-close').addEventListener('click', function () {
                div.remove();
            });
            container.innerHTML = '';
            container.appendChild(div);
            container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        },

        /**
         * Open pure-JS modal dialog.
         */
        openModal: function (modalId, title, htmlBody) {
            var backdrop = document.getElementById(modalId);
            if (!backdrop) return;
            var titleEl = backdrop.querySelector('.mma-modal-title');
            var bodyEl = backdrop.querySelector('.mma-modal-body');
            if (titleEl && title !== undefined) titleEl.textContent = title;
            if (bodyEl && htmlBody !== undefined) bodyEl.innerHTML = htmlBody;
            backdrop.classList.add('open');
            backdrop.setAttribute('aria-hidden', 'false');
        },

        /**
         * Close pure-JS modal dialog.
         */
        closeModal: function (modalId) {
            var backdrop = document.getElementById(modalId);
            if (!backdrop) return;
            backdrop.classList.remove('open');
            backdrop.setAttribute('aria-hidden', 'true');
        },

        /**
         * POST form data with CSRF token and return Promise<Response>.
         */
        postForm: function (url, dataObj, csrfToken) {
            var fd = new FormData();
            Object.keys(dataObj || {}).forEach(function (k) {
                var val = dataObj[k];
                if (Array.isArray(val)) {
                    val.forEach(function (item) { fd.append(k + '[]', item); });
                } else {
                    fd.append(k, val === null || val === undefined ? '' : val);
                }
            });
            if (csrfToken && !fd.has('csrf_token')) {
                fd.append('csrf_token', csrfToken);
            }
            var headers = { 'X-Requested-With': 'XMLHttpRequest' };
            if (csrfToken) headers['X-CSRF-Token'] = csrfToken;
            return fetch(url, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin',
                headers: headers
            });
        },

        /**
         * Non-blocking activity logger using native fetch.
         */
        logActivity: function (url, payload) {
            if (!url) return;
            var fd = new FormData();
            Object.keys(payload || {}).forEach(function (k) {
                fd.append(k, payload[k]);
            });
            fetch(url, { method: 'POST', body: fd, credentials: 'same-origin' }).catch(function () {
                /* Silent fallback so UI actions are never blocked */
            });
        },

        /**
         * Attach live filter input to any large <select> element (pure JS alternative to Select2).
         */
        attachSelectSearch: function (selectEl, placeholder) {
            if (!selectEl || selectEl.dataset.searchAttached === '1' || selectEl.classList.contains('select2')) return;
            selectEl.dataset.searchAttached = '1';

            var allOptions = Array.prototype.slice.call(selectEl.options).map(function (opt) {
                return { value: opt.value, text: opt.text, selected: opt.selected, disabled: opt.disabled, className: opt.className };
            });

            var filterInput = document.createElement('input');
            filterInput.type = 'search';
            filterInput.className = 'mma-input mma-select-filter';
            filterInput.placeholder = placeholder || 'Type to filter options...';
            filterInput.setAttribute('autocomplete', 'off');

            selectEl.parentNode.insertBefore(filterInput, selectEl);

            filterInput.addEventListener('input', function () {
                var q = filterInput.value.trim().toLowerCase();
                var selectedValues = {};
                Array.prototype.forEach.call(selectEl.options, function (o) {
                    if (o.selected) selectedValues[o.value] = true;
                });
                selectEl.innerHTML = '';
                allOptions.forEach(function (item) {
                    if (q === '' || item.value === '' || item.text.toLowerCase().indexOf(q) !== -1 || selectedValues[item.value]) {
                        var opt = document.createElement('option');
                        opt.value = item.value;
                        opt.text = item.text;
                        opt.selected = !!selectedValues[item.value];
                        opt.disabled = item.disabled;
                        if (item.className) opt.className = item.className;
                        selectEl.appendChild(opt);
                    }
                });
            });
        },

        /**
         * Column visibility toggle matching All_individual_Operator_rate.php.
         */
        initColumnToggle: function (tableSelector) {
            if (!window.jQuery) return;
            var $ = window.jQuery;
            var $table = $(tableSelector);
            var $toggles = $('.table_column_filter .toggles');
            if ($table.length === 0 || $toggles.length === 0) return;
            if ($toggles.data('mmaInit') === 1) return;
            $toggles.data('mmaInit', 1);

            var headers = $table.find('thead th').map(function () {
                return $.trim($(this).text());
            }).get();

            var extraHtml = headers.map(function (label, idx) {
                return '<label><input type="checkbox" data-col-idx="' + idx + '" value="' + idx + '" checked><span>' + window.MMA.esc(label) + '</span></label>';
            }).join('');
            $toggles.append(extraHtml);
            $toggles.find(':checkbox').prop('checked', true);

            $toggles.on('change', ':checkbox', function () {
                var val = this.value;
                var checked = this.checked;
                if (val === 'all') {
                    $toggles.find(':checkbox').prop('checked', checked);
                    $table.find('th, td').toggle(checked);
                } else {
                    var nth = parseInt(val, 10) + 1;
                    $table.find('tr').each(function () {
                        $(this).children('th:nth-child(' + nth + '), td:nth-child(' + nth + ')').toggle(checked);
                    });
                    var total = $toggles.find(':checkbox[value!="all"]').length;
                    var onCount = $toggles.find(':checkbox[value!="all"]:checked').length;
                    $toggles.find(':checkbox[value="all"]').prop('checked', onCount === total);
                }
            });

            $('.table_filtericon').off('click.mmaCol').on('click.mmaCol', function (e) {
                e.stopPropagation();
                $('.table_column_filter').toggleClass('open');
            });

            $(document).off('click.mmaColClose').on('click.mmaColClose', function (e) {
                if ($(e.target).closest('.mma-col-filter-wrap').length === 0) {
                    $('.table_column_filter').removeClass('open');
                }
            });
        },

        /**
         * Wire alert dismiss buttons, modal backdrops, and searchable selects on DOMContentLoaded.
         */
        init: function () {
            document.addEventListener('click', function (e) {
                if (e.target.classList.contains('mma-alert-close')) {
                    var alertBox = e.target.closest('.mma-alert');
                    if (alertBox) alertBox.remove();
                }
                if (e.target.classList.contains('mma-modal-close') || e.target.hasAttribute('data-modal-close')) {
                    var backdrop = e.target.closest('.mma-modal-backdrop');
                    if (backdrop) {
                        backdrop.classList.remove('open');
                        backdrop.setAttribute('aria-hidden', 'true');
                    }
                }
                if (e.target.classList.contains('mma-modal-backdrop')) {
                    e.target.classList.remove('open');
                    e.target.setAttribute('aria-hidden', 'true');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    var openModals = document.querySelectorAll('.mma-modal-backdrop.open');
                    openModals.forEach(function (m) {
                        m.classList.remove('open');
                        m.setAttribute('aria-hidden', 'true');
                    });
                }
            });

            // Auto-dismiss success banners after 6 seconds
            document.querySelectorAll('.mma-alert[data-auto-dismiss="1"]').forEach(function (el) {
                if (el.classList.contains('mma-alert-success')) {
                    setTimeout(function () {
                        if (el.parentNode) el.remove();
                    }, 6000);
                }
            });

            // Auto-attach search inputs to marked selects
            document.querySelectorAll('select[data-searchable="1"]').forEach(function (sel) {
                MMA.attachSelectSearch(sel, sel.getAttribute('data-search-placeholder') || 'Type to filter...');
            });

            // Safely ensure Select2 dropdowns fit their container and handle auto-submit
            if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.select2 === 'function') {
                var $ = window.jQuery;
                $('select.select2').each(function () {
                    var $sel = $(this);
                    if (!$sel.hasClass('select2-hidden-accessible')) {
                        $sel.select2({ width: '100%' });
                    }
                });
                $('select[data-auto-submit="1"]').off('change.mmaSubmit').on('change.mmaSubmit', function () {
                    if (this.form) this.form.submit();
                });
            }
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.MMA.init);
    } else {
        window.MMA.init();
    }
})();
