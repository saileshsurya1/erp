/**
 * Approval Matrix Dynamic Stage Builder - Pure Vanilla JavaScript
 * Zero external dependencies. Supports Non-Financial, Financial/Cash Range,
 * Non-Parallel, Parallel, Joint Parallel (JP), Sequence Parallel (SP), and Common Parallel (CP).
 */
(function () {
    'use strict';

    var boot = window.MMA_MATRIX_BOOT;
    if (!boot) return;

    var rangesEl = document.getElementById('rangesContainer');
    var addRangeBtn = document.getElementById('addRangeBtn');
    var addFlatStageBtn = document.getElementById('addFlatStageBtn');
    var cashRangeWrap = document.getElementById('cashRangeWrap');
    var alertsEl = document.getElementById('formAlerts');
    var form = document.getElementById('matrixForm');
    var submitBtn = document.getElementById('submitBtn');

    function getRadioValue(name, fallback) {
        var el = document.querySelector('input[name="' + name + '"]:checked');
        return el ? el.value : fallback;
    }

    function isCashRangeMode() {
        return getRadioValue('financial_status', '0') === '1' && getRadioValue('cash_range_req', '0') === '1';
    }

    function buildPositionOptionsHtml(selectedCode, includeIn) {
        var html = '<option value="">-- Select Position --</option>';
        boot.positions.forEach(function (p) {
            if (!includeIn && p.code === 'IN') return;
            var sel = (selectedCode === p.code) ? ' selected' : '';
            html += '<option value="' + MMA.esc(p.code) + '"' + sel + '>' + MMA.esc(p.label) + '</option>';
        });
        return html;
    }

    function buildPositionMultiOptionsHtml(selectedArr) {
        var selMap = {};
        (selectedArr || []).forEach(function (c) { selMap[c] = true; });
        var html = '';
        boot.positions.forEach(function (p) {
            if (p.code === 'IN') return;
            html += '<option value="' + MMA.esc(p.code) + '"' + (selMap[p.code] ? ' selected' : '') + '>' + MMA.esc(p.label) + '</option>';
        });
        return html;
    }

    function buildEmployeeMultiOptionsHtml(selectedIds) {
        var selMap = {};
        (selectedIds || []).forEach(function (id) { selMap[String(id)] = true; });
        var html = '';
        boot.employees.forEach(function (emp) {
            html += '<option value="' + MMA.esc(emp.id) + '"' + (selMap[String(emp.id)] ? ' selected' : '') + '>' + MMA.esc(emp.label) + '</option>';
        });
        return html;
    }

    function getSelectedValues(selectEl) {
        if (!selectEl) return [];
        var vals = [];
        Array.prototype.forEach.call(selectEl.options, function (o) {
            if (o.selected && o.value !== '') vals.push(o.value);
        });
        return vals;
    }

    function attachEmployeeSearch(selectEl) {
        if (!selectEl) return;
        selectEl.classList.add('select2');
        if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.select2 === 'function') {
            window.jQuery(selectEl).select2({ width: '100%' });
        } else {
            MMA.attachSelectSearch(selectEl, 'Search employee by name / code / dept...');
        }
    }

    function createSpGroupEl(groupData) {
        var g = groupData || { type: '1', abbr: [], employees: [] };
        var div = document.createElement('div');
        div.className = 'mma-sp-group';
        div.innerHTML =
            '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">' +
                '<strong class="mma-sp-group-title" style="font-size:12px;">Group</strong>' +
                '<button type="button" class="mma-btn mma-btn-danger mma-btn-sm mma-remove-sp-group">Remove Group</button>' +
            '</div>' +
            '<div class="mma-form-grid">' +
                '<div class="mma-field">' +
                    '<label>Group Approver Source</label>' +
                    '<select class="mma-select sp-type">' +
                        '<option value="1"' + (String(g.type) === '1' ? ' selected' : '') + '>Position Role(s)</option>' +
                        '<option value="2"' + (String(g.type) === '2' ? ' selected' : '') + '>Individual Employee(s)</option>' +
                    '</select>' +
                '</div>' +
                '<div class="mma-field sp-abbr-wrap" style="' + (String(g.type) === '1' ? '' : 'display:none;') + '">' +
                    '<label>Positions (Hold Ctrl/Cmd for multiple)</label>' +
                    '<select class="mma-select sp-abbr" multiple>' + buildPositionMultiOptionsHtml(g.abbr) + '</select>' +
                '</div>' +
                '<div class="mma-field sp-emp-wrap" style="' + (String(g.type) === '2' ? '' : 'display:none;') + '">' +
                    '<label>Employees (Hold Ctrl/Cmd for multiple)</label>' +
                    '<select class="mma-select sp-emp" multiple>' + buildEmployeeMultiOptionsHtml(g.employees) + '</select>' +
                '</div>' +
            '</div>';

        var typeSel = div.querySelector('.sp-type');
        var abbrWrap = div.querySelector('.sp-abbr-wrap');
        var empWrap = div.querySelector('.sp-emp-wrap');
        typeSel.addEventListener('change', function () {
            if (typeSel.value === '1') {
                abbrWrap.style.display = '';
                empWrap.style.display = 'none';
            } else {
                abbrWrap.style.display = 'none';
                empWrap.style.display = '';
            }
        });
        div.querySelector('.mma-remove-sp-group').addEventListener('click', function () {
            var parent = div.parentNode;
            div.remove();
            renumberSpGroups(parent);
        });
        attachEmployeeSearch(div.querySelector('.sp-emp'));
        return div;
    }

    function renumberSpGroups(container) {
        if (!container) return;
        container.querySelectorAll('.mma-sp-group-title').forEach(function (el, idx) {
            el.textContent = 'Group ' + (idx + 1);
        });
    }

    function createStageCard(stageData, defaultNo) {
        var s = stageData || {
            stage_no: defaultNo || 1,
            stage_name: '',
            is_parallel: 0,
            abbr: '',
            employees: [],
            jp_abbr: [],
            sp_groups: [],
            tat: '',
            remarks: ''
        };

        var card = document.createElement('div');
        card.className = 'mma-stage-card';
        card.innerHTML =
            '<div class="mma-stage-card-header">' +
                '<span class="mma-stage-title">Stage</span>' +
                '<button type="button" class="mma-btn mma-btn-danger mma-btn-sm mma-remove-stage">Remove Stage</button>' +
            '</div>' +
            '<div class="mma-form-grid">' +
                '<div class="mma-field">' +
                    '<label>Stage Number <span class="mma-req">*</span></label>' +
                    '<select class="mma-select st-no">' +
                        (function () {
                            var opts = '';
                            for (var i = 1; i <= 10; i++) {
                                opts += '<option value="' + i + '"' + (parseInt(s.stage_no, 10) === i ? ' selected' : '') + '>Stage ' + i + '</option>';
                            }
                            return opts;
                        })() +
                    '</select>' +
                '</div>' +
                '<div class="mma-field">' +
                    '<label>Stage Name <span class="mma-req">*</span></label>' +
                    '<input type="text" class="mma-input st-name" maxlength="150" value="' + MMA.esc(s.stage_name) + '" placeholder="e.g. Manager Approval">' +
                '</div>' +
                '<div class="mma-field">' +
                    '<label>Approval Mode</label>' +
                    '<select class="mma-select st-parallel">' +
                        '<option value="0"' + (parseInt(s.is_parallel, 10) === 0 ? ' selected' : '') + '>Non-Parallel</option>' +
                        '<option value="1"' + (parseInt(s.is_parallel, 10) === 1 ? ' selected' : '') + '>Parallel</option>' +
                        '<option value="2"' + (parseInt(s.is_parallel, 10) === 2 ? ' selected' : '') + '>Joint Parallel (JP)</option>' +
                        '<option value="3"' + (parseInt(s.is_parallel, 10) === 3 ? ' selected' : '') + '>Sequence Parallel (SP)</option>' +
                        '<option value="4"' + (parseInt(s.is_parallel, 10) === 4 ? ' selected' : '') + '>Common Parallel (CP)</option>' +
                    '</select>' +
                '</div>' +
                '<div class="mma-field st-std-pos">' +
                    '<label>Position <span class="mma-req">*</span></label>' +
                    '<select class="mma-select st-abbr">' + buildPositionOptionsHtml(s.abbr, true) + '</select>' +
                '</div>' +
                '<div class="mma-field">' +
                    '<label>TAT (Hours/Days)</label>' +
                    '<input type="text" class="mma-input st-tat" maxlength="30" value="' + MMA.esc(s.tat) + '" placeholder="e.g. 24">' +
                '</div>' +
                '<div class="mma-field">' +
                    '<label>Remarks</label>' +
                    '<input type="text" class="mma-input st-remarks" maxlength="255" value="' + MMA.esc(s.remarks) + '" placeholder="Optional stage note">' +
                '</div>' +
            '</div>' +
            '<div class="mma-form-grid st-ind-emp-wrap" style="margin-top:10px;display:none;">' +
                '<div class="mma-field">' +
                    '<label>Select Individual Employee(s) <span class="mma-req">*</span></label>' +
                    '<select class="mma-select st-emp-single" multiple>' + buildEmployeeMultiOptionsHtml(s.employees) + '</select>' +
                '</div>' +
            '</div>' +
            '<div class="mma-form-grid st-jp-wrap" style="margin-top:10px;display:none;">' +
                '<div class="mma-field">' +
                    '<label>Positions (Hold Ctrl/Cmd for multiple)</label>' +
                    '<select class="mma-select st-jp-abbr" multiple>' + buildPositionMultiOptionsHtml(s.jp_abbr) + '</select>' +
                '</div>' +
                '<div class="mma-field">' +
                    '<label>Employees (Hold Ctrl/Cmd for multiple)</label>' +
                    '<select class="mma-select st-jp-emp" multiple>' + buildEmployeeMultiOptionsHtml(s.employees) + '</select>' +
                '</div>' +
            '</div>' +
            '<div class="st-sp-wrap" style="margin-top:10px;display:none;">' +
                '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">' +
                    '<strong style="font-size:12px;">Sequence Parallel Groups</strong>' +
                    '<button type="button" class="mma-btn mma-btn-blue mma-btn-sm mma-add-sp-group">+ Add Group</button>' +
                '</div>' +
                '<div class="st-sp-groups"></div>' +
            '</div>';

        var modeSel = card.querySelector('.st-parallel');
        var stdPos = card.querySelector('.st-std-pos');
        var abbrSel = card.querySelector('.st-abbr');
        var indWrap = card.querySelector('.st-ind-emp-wrap');
        var jpWrap = card.querySelector('.st-jp-wrap');
        var spWrap = card.querySelector('.st-sp-wrap');
        var spGroupsEl = card.querySelector('.st-sp-groups');

        function syncStageMode() {
            var mode = parseInt(modeSel.value, 10);
            stdPos.style.display = (mode === 0 || mode === 1) ? '' : 'none';
            indWrap.style.display = ((mode === 0 || mode === 1) && abbrSel.value === 'IN') ? '' : 'none';
            jpWrap.style.display = (mode === 2 || mode === 4) ? '' : 'none';
            spWrap.style.display = (mode === 3) ? '' : 'none';
            if (mode === 3 && spGroupsEl.children.length === 0) {
                spGroupsEl.appendChild(createSpGroupEl({ type: '1', abbr: [], employees: [] }));
                renumberSpGroups(spGroupsEl);
            }
        }

        if (s.sp_groups && s.sp_groups.length > 0) {
            s.sp_groups.forEach(function (g) {
                spGroupsEl.appendChild(createSpGroupEl(g));
            });
            renumberSpGroups(spGroupsEl);
        }

        modeSel.addEventListener('change', syncStageMode);
        abbrSel.addEventListener('change', syncStageMode);
        card.querySelector('.mma-add-sp-group').addEventListener('click', function () {
            spGroupsEl.appendChild(createSpGroupEl({ type: '1', abbr: [], employees: [] }));
            renumberSpGroups(spGroupsEl);
        });
        card.querySelector('.mma-remove-stage').addEventListener('click', function () {
            var list = card.parentNode;
            card.remove();
            renumberStages(list);
        });

        attachEmployeeSearch(card.querySelector('.st-emp-single'));
        attachEmployeeSearch(card.querySelector('.st-jp-emp'));
        syncStageMode();
        return card;
    }

    function renumberStages(stagesContainer) {
        if (!stagesContainer) return;
        stagesContainer.querySelectorAll('.mma-stage-card .mma-stage-title').forEach(function (el, idx) {
            el.textContent = 'Stage Entry #' + (idx + 1);
        });
    }

    function createRangeBlock(rangeData, showHeader) {
        var r = rangeData || { min_amt: '0', max_amt: '', stages: [] };
        var wrap = document.createElement('div');
        wrap.className = showHeader ? 'mma-range-card' : 'mma-flat-card';
        if (showHeader) {
            wrap.innerHTML =
                '<div class="mma-range-header">' +
                    '<div class="mma-filter-grid" style="flex:1;">' +
                        '<div class="mma-field">' +
                            '<label>Min Amount <span class="mma-req">*</span></label>' +
                            '<input type="number" step="0.01" min="0" class="mma-input rg-min" value="' + MMA.esc(r.min_amt) + '" placeholder="0.00">' +
                        '</div>' +
                        '<div class="mma-field">' +
                            '<label>Max Amount <span class="mma-req">*</span></label>' +
                            '<input type="number" step="0.01" min="0" class="mma-input rg-max" value="' + MMA.esc(r.max_amt) + '" placeholder="100000.00">' +
                        '</div>' +
                    '</div>' +
                    '<div style="display:flex;gap:8px;">' +
                        '<button type="button" class="mma-btn mma-btn-blue mma-btn-sm mma-rg-add-stage">+ Add Stage</button>' +
                        '<button type="button" class="mma-btn mma-btn-danger mma-btn-sm mma-rg-remove">Remove Range</button>' +
                    '</div>' +
                '</div>' +
                '<div class="rg-stages"></div>';
            wrap.querySelector('.mma-rg-add-stage').addEventListener('click', function () {
                var box = wrap.querySelector('.rg-stages');
                box.appendChild(createStageCard(null, box.children.length + 1));
                renumberStages(box);
            });
            wrap.querySelector('.mma-rg-remove').addEventListener('click', function () {
                wrap.remove();
            });
        } else {
            wrap.innerHTML = '<div class="rg-stages"></div>';
        }

        var stagesBox = wrap.querySelector('.rg-stages');
        if (r.stages && r.stages.length > 0) {
            r.stages.forEach(function (st, idx) {
                stagesBox.appendChild(createStageCard(st, idx + 1));
            });
        } else {
            stagesBox.appendChild(createStageCard(null, 1));
        }
        renumberStages(stagesBox);
        return wrap;
    }

    function syncWorkflowUI() {
        var fin = getRadioValue('financial_status', '0');
        if (cashRangeWrap) {
            cashRangeWrap.style.display = (fin === '1') ? '' : 'none';
        }
        var rangeMode = isCashRangeMode();
        if (addRangeBtn) addRangeBtn.style.display = rangeMode ? '' : 'none';
        if (addFlatStageBtn) addFlatStageBtn.style.display = rangeMode ? 'none' : '';

        // Rebuild container only if structure mode changed
        var currentlyRange = rangesEl.querySelector('.mma-range-card') !== null;
        if (rangesEl.children.length === 0 || currentlyRange !== rangeMode) {
            rangesEl.innerHTML = '';
            rangesEl.appendChild(createRangeBlock(null, rangeMode));
        }
    }

    // Bind workflow radio switches
    document.querySelectorAll('input[name="financial_status"], input[name="cash_range_req"]').forEach(function (radio) {
        radio.addEventListener('change', syncWorkflowUI);
    });

    if (addRangeBtn) {
        addRangeBtn.addEventListener('click', function () {
            rangesEl.appendChild(createRangeBlock(null, true));
        });
    }
    if (addFlatStageBtn) {
        addFlatStageBtn.addEventListener('click', function () {
            var box = rangesEl.querySelector('.rg-stages');
            if (!box) {
                rangesEl.appendChild(createRangeBlock(null, false));
                box = rangesEl.querySelector('.rg-stages');
            }
            box.appendChild(createStageCard(null, box.children.length + 1));
            renumberStages(box);
        });
    }

    // Initial render
    if (boot.initial && Array.isArray(boot.initial.ranges) && boot.initial.ranges.length > 0) {
        var initRangeMode = (boot.initial.financial_status === '1' && boot.initial.cash_range_req === '1');
        rangesEl.innerHTML = '';
        boot.initial.ranges.forEach(function (rg) {
            rangesEl.appendChild(createRangeBlock(rg, initRangeMode));
        });
        if (addRangeBtn) addRangeBtn.style.display = initRangeMode ? '' : 'none';
        if (addFlatStageBtn) addFlatStageBtn.style.display = initRangeMode ? 'none' : '';
    } else {
        syncWorkflowUI();
    }

    // Cascading menu loader for Add mode
    if (boot.mode === 'add') {
        var chain = [
            { sel: document.getElementById('module_id'), next: 'sub1', wrap: 'wrap_sub1' },
            { sel: document.getElementById('sub1'), next: 'sub2', wrap: 'wrap_sub2' },
            { sel: document.getElementById('sub2'), next: 'sub3', wrap: 'wrap_sub3' },
            { sel: document.getElementById('sub3'), next: 'sub4', wrap: 'wrap_sub4' }
        ];
        chain.forEach(function (step, idx) {
            if (!step.sel) return;
            step.sel.addEventListener('change', function () {
                for (var j = idx; j < chain.length; j++) {
                    var nw = document.getElementById(chain[j].wrap);
                    var ns = document.getElementById(chain[j].next);
                    if (nw) nw.style.display = 'none';
                    if (ns) ns.innerHTML = '<option value="">-- Select --</option>';
                }
                var val = step.sel.value;
                if (!val) return;
                MMA.postForm('apprsub_module_data.php', { parent_id: val }, boot.csrf)
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        var nextWrap = document.getElementById(step.wrap);
                        var nextSel = document.getElementById(step.next);
                        if (res.ok && Array.isArray(res.options) && res.options.length > 0 && nextSel && nextWrap) {
                            var html = '<option value="">-- Select --</option>';
                            res.options.forEach(function (o) {
                                html += '<option value="' + MMA.esc(o.id) + '">' + MMA.esc(o.menu_nme) + '</option>';
                            });
                            nextSel.innerHTML = html;
                            nextWrap.style.display = '';
                        }
                    })
                    .catch(function () {});
            });
        });
    }

    // Collect & submit JSON payload securely
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        alertsEl.innerHTML = '';

        var payload = {
            aprid: boot.aprid || 0,
            audit_req: getRadioValue('audit_req', '0'),
            priority_req: document.getElementById('priority_req').value,
            final_stage_req: getRadioValue('final_stage_req', '0'),
            financial_status: getRadioValue('financial_status', '0'),
            cash_range_req: getRadioValue('cash_range_req', '0'),
            aprvl_message: document.getElementById('aprvl_message').value.trim(),
            ranges: []
        };

        if (boot.mode === 'add') {
            var m = document.getElementById('module_id').value;
            var s1 = document.getElementById('sub1').value;
            var s2 = document.getElementById('sub2').value;
            var s3 = document.getElementById('sub3').value;
            var s4 = document.getElementById('sub4').value;
            if (!m) {
                MMA.showAlert(alertsEl, 'error', 'Please select a Main Module.');
                return;
            }
            payload.module_id = parseInt(m, 10);
            if (s4) { payload.menu_id = parseInt(s4, 10); payload.parent_menu_id = parseInt(s3 || m, 10); }
            else if (s3) { payload.menu_id = parseInt(s3, 10); payload.parent_menu_id = parseInt(s2 || m, 10); }
            else if (s2) { payload.menu_id = parseInt(s2, 10); payload.parent_menu_id = parseInt(s1 || m, 10); }
            else if (s1) { payload.menu_id = parseInt(s1, 10); payload.parent_menu_id = parseInt(m, 10); }
            else {
                MMA.showAlert(alertsEl, 'error', 'Please select a Sub-Module / Form Menu.');
                return;
            }
        }

        var blocks = rangesEl.querySelectorAll('.mma-range-card, .mma-flat-card');
        if (blocks.length === 0) {
            MMA.showAlert(alertsEl, 'error', 'Please add at least one stage.');
            return;
        }

        blocks.forEach(function (blk) {
            var minEl = blk.querySelector('.rg-min');
            var maxEl = blk.querySelector('.rg-max');
            var rgObj = {
                min_amt: minEl ? minEl.value : '0',
                max_amt: maxEl ? maxEl.value : '0',
                stages: []
            };
            blk.querySelectorAll('.mma-stage-card').forEach(function (card) {
                var mode = parseInt(card.querySelector('.st-parallel').value, 10);
                var stObj = {
                    stage_no: parseInt(card.querySelector('.st-no').value, 10),
                    stage_name: card.querySelector('.st-name').value.trim(),
                    is_parallel: mode,
                    abbr: card.querySelector('.st-abbr').value,
                    tat: card.querySelector('.st-tat').value.trim(),
                    remarks: card.querySelector('.st-remarks').value.trim(),
                    employees: [],
                    jp_abbr: [],
                    sp_groups: []
                };
                if (mode === 0 || mode === 1) {
                    if (stObj.abbr === 'IN') {
                        stObj.employees = getSelectedValues(card.querySelector('.st-emp-single'));
                    }
                } else if (mode === 2 || mode === 4) {
                    stObj.jp_abbr = getSelectedValues(card.querySelector('.st-jp-abbr'));
                    stObj.employees = getSelectedValues(card.querySelector('.st-jp-emp'));
                } else if (mode === 3) {
                    card.querySelectorAll('.mma-sp-group').forEach(function (grp) {
                        stObj.sp_groups.push({
                            type: grp.querySelector('.sp-type').value,
                            abbr: getSelectedValues(grp.querySelector('.sp-abbr')),
                            employees: getSelectedValues(grp.querySelector('.sp-emp'))
                        });
                    });
                }
                rgObj.stages.push(stObj);
            });
            payload.ranges.push(rgObj);
        });

        submitBtn.disabled = true;
        var origText = submitBtn.innerHTML;
        submitBtn.textContent = 'Saving...';

        MMA.postForm(boot.submitUrl, { payload: JSON.stringify(payload) }, boot.csrf)
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.ok) {
                    window.location.href = res.redirect || 'approval_matrix.php';
                } else {
                    MMA.showAlert(alertsEl, 'error', res.error || 'Unable to save approval matrix.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = origText;
                }
            })
            .catch(function () {
                MMA.showAlert(alertsEl, 'error', 'Network error while saving approval matrix. Please try again.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = origText;
            });
    });
})();
