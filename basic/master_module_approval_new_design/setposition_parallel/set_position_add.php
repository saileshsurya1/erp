<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();

$tabs = mma_position_tabs();
$custType = mma_param('cust_type', 'bsns_head', 'REQUEST');
if (!array_key_exists($custType, $tabs)) {
    $custType = 'bsns_head';
}
$tabMeta = $tabs[$custType];
$abbr = $tabMeta['abbr'];
$errors = array();

// Handle POST insert for all non-RA position roles cleanly with prepared statements & transactions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pos_submit'])) {
    if (!mma_verify_csrf()) {
        $errors[] = 'Security token mismatch. Please refresh the page and try again.';
    } else {
        $custType = mma_param('cust_type', 'bsns_head', 'POST');
        if (!array_key_exists($custType, $tabs) || $custType === 'reprt_auth') {
            $errors[] = 'Invalid position type.';
        } else {
            $tabMeta = $tabs[$custType];
            $abbr = $tabMeta['abbr'];
            $entityId = mma_int_param('position_id', 0, 'POST');
            $subPrjId = mma_int_param('sub_prj_id', 0, 'POST');
            $headId   = mma_int_param('head_id', -1, 'POST');
            $mainMenuId = mma_int_param('module_id', 0, 'POST');
            $sub1 = mma_int_param('sub1', 0, 'POST');
            $sub2 = mma_int_param('sub2', 0, 'POST');
            $sub3 = mma_int_param('sub3', 0, 'POST');
            $sub4 = mma_int_param('sub4', 0, 'POST');
            $parentMenuId = 0;
            $menuId = 0;

            if ($entityId <= 0) {
                $errors[] = 'Please select a ' . $tabMeta['entity_label'] . '.';
            }
            if (in_array($abbr, array('PM', 'PI'), true) && $subPrjId <= 0) {
                $errors[] = 'Please select a Sub-Project.';
            }
            if ($headId < 0) {
                $errors[] = 'Please select an employee for ' . $tabMeta['label'] . '.';
            }
            if ($abbr === 'OM') {
                if ($mainMenuId <= 0) {
                    $errors[] = 'Please select a Main Module.';
                } else {
                    if ($sub4 > 0) { $menuId = $sub4; $parentMenuId = $sub3 > 0 ? $sub3 : $mainMenuId; }
                    elseif ($sub3 > 0) { $menuId = $sub3; $parentMenuId = $sub2 > 0 ? $sub2 : $mainMenuId; }
                    elseif ($sub2 > 0) { $menuId = $sub2; $parentMenuId = $sub1 > 0 ? $sub1 : $mainMenuId; }
                    elseif ($sub1 > 0) { $menuId = $sub1; $parentMenuId = $mainMenuId; }
                    else { $errors[] = 'Please select a Form Menu for Organisation Manager.'; }
                }
            }

            // Duplicate check
            if (empty($errors)) {
                if (in_array($abbr, array('PM', 'PI'), true)) {
                    $dup = mma_db_one($con, "SELECT id FROM module_set_position WHERE abbreviation = ? AND position = ? AND sub_prj = ? AND status = '1' LIMIT 1", 'sii', array($abbr, $entityId, $subPrjId));
                } elseif ($abbr === 'OM') {
                    $dup = mma_db_one($con, "SELECT id FROM module_set_position WHERE abbreviation = 'OM' AND main_menu_id = ? AND parent_menu_id = ? AND menu_id = ? AND position = ? AND status = '1' LIMIT 1", 'iiii', array($mainMenuId, $parentMenuId, $menuId, $entityId));
                } else {
                    $dup = mma_db_one($con, "SELECT id FROM module_set_position WHERE abbreviation = ? AND position = ? AND status = '1' LIMIT 1", 'si', array($abbr, $entityId));
                }
                if ($dup === false) {
                    $errors[] = 'Unable to verify existing assignments.';
                } elseif ($dup !== null) {
                    $errors[] = $tabMeta['label'] . ' is already assigned for this selection.';
                }
            }

            if (empty($errors)) {
                $userId = mma_current_user_id();
                $now = date('Y-m-d H:i:s');
                $ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';
                $subPrjVal = in_array($abbr, array('PM', 'PI'), true) ? (string)$subPrjId : '';

                mysqli_begin_transaction($con);
                try {
                    if ($abbr === 'OM') {
                        $ins = mma_db_exec(
                            $con,
                            "INSERT INTO module_set_position (type, abbreviation, position, main_menu_id, parent_menu_id, menu_id, sub_prj, head_name, status, created_on, created_by)
                             VALUES (?, ?, ?, ?, ?, ?, '', ?, '1', ?, ?)",
                            'ssiiiiisi',
                            array($tabMeta['type_val'], $abbr, $entityId, $mainMenuId, $parentMenuId, $menuId, $headId, $now, $userId)
                        );
                    } else {
                        $ins = mma_db_exec(
                            $con,
                            "INSERT INTO module_set_position (type, abbreviation, position, sub_prj, head_name, status, created_on, created_by)
                             VALUES (?, ?, ?, ?, ?, '1', ?, ?)",
                            'ssiiisi',
                            array($tabMeta['type_val'], $abbr, $entityId, (int)$subPrjVal, $headId, $now, $userId)
                        );
                    }
                    if (!$ins['ok'] || $ins['insert_id'] <= 0) {
                        throw new Exception('Failed to insert position record.');
                    }
                    $insId = $ins['insert_id'];

                    // Preserve HR & Project Manpower synchronization from legacy workflow
                    if ($abbr === 'DH') {
                        mma_db_exec($con, "UPDATE hr_employee_service_register SET dept_head = ? WHERE department_id = ?", 'ii', array($headId, $entityId));
                        mma_db_exec($con, "UPDATE hr_assignment_promotion_archive_new SET dept_head = ? WHERE department = ?", 'ii', array($headId, $entityId));
                    } elseif ($abbr === 'VH') {
                        mma_db_exec($con, "UPDATE hr_department SET vertical_head = ? WHERE id = ?", 'ii', array($headId, $entityId));
                        mma_db_exec($con, "UPDATE hr_employee_service_register SET vertical_head = ? WHERE department_id = ?", 'ii', array($headId, $entityId));
                        mma_db_exec($con, "UPDATE hr_assignment_promotion_archive_new SET vertical_hd = ? WHERE department = ?", 'ii', array($headId, $entityId));
                    } elseif ($abbr === 'PM') {
                        $mp = mma_db_one(
                            $con,
                            "SELECT a.id, b.id AS order_id
                             FROM prj_manpower a
                             INNER JOIN prj_order b ON a.prj_id = b.id
                             INNER JOIN prj_order_details c ON b.unique_id = c.unique_id
                             WHERE b.project_name = ? AND c.sp_name = ? LIMIT 1",
                            'ii',
                            array($entityId, $subPrjId)
                        );
                        if ($mp) {
                            mma_db_exec($con, "UPDATE prj_manpower SET project_manager = ?, position_sts = '1' WHERE id = ?", 'ii', array($headId, (int)$mp['id']));
                            mma_db_exec($con, "INSERT INTO prj_manpwr_hist (p_id, created_on, created_by, project_manager, msg, ip_address) VALUES (?, ?, ?, ?, 'Update From Approval Matrix Set Position', ?)", 'isiis', array((int)$mp['order_id'], $now, $userId, $headId, $ip));
                        } else {
                            $ord = mma_db_one(
                                $con,
                                "SELECT b.id FROM prj_order b INNER JOIN prj_order_details c ON b.unique_id = c.unique_id WHERE b.project_name = ? AND c.sp_name = ? LIMIT 1",
                                'ii',
                                array($entityId, $subPrjId)
                            );
                            if ($ord) {
                                mma_db_exec($con, "INSERT INTO prj_manpower (prj_id, project_manager, created_on, status, position_sts) VALUES (?, ?, ?, '1', '1')", 'iis', array((int)$ord['id'], $headId, $now));
                                mma_db_exec($con, "INSERT INTO prj_manpwr_hist (p_id, created_on, created_by, project_manager, msg, ip_address) VALUES (?, ?, ?, ?, 'Added From Approval Matrix Set Position', ?)", 'isiis', array((int)$ord['id'], $now, $userId, $headId, $ip));
                            }
                        }
                    }

                    mma_db_exec(
                        $con,
                        "INSERT INTO module_set_position_records (set_posn_id, updated_by, msg, updated_on, status, ip_address)
                         VALUES (?, ?, 'Added From Approval Matrix Set Position', ?, '1', ?)",
                        'iiss',
                        array($insId, $userId, $now, $ip)
                    );

                    mysqli_commit($con);
                    mma_log_activity($con, 'Set Position', 'master_module_approval/setposition_parallel/set_position_view.php?id=' . $insId, $tabMeta['label'] . ' Added');
                    mma_set_flash('success', $tabMeta['label'] . ' assigned successfully.');
                    mma_redirect('set_position.php?cust_type=' . urlencode($custType));
                } catch (Exception $ex) {
                    mysqli_rollback($con);
                    mma_log_error('set_position_add', $ex->getMessage());
                    $errors[] = 'Failed to save position assignment. Please try again.';
                }
            }
        }
    }
}

$tbl = $tabMeta['table'];
$nameCol = $tabMeta['name_col'];
$entityOpts = mma_db_all($con, "SELECT id, `$nameCol` AS label FROM `$tbl` ORDER BY `$nameCol` ASC");
$employees = ($abbr !== 'RA') ? mma_get_employees_catalog($con) : array();
$modules = ($abbr === 'OM') ? mma_db_all($con, "SELECT id, menu_nme FROM master_menu WHERE parent_id = 0 AND active_status = '1' ORDER BY menu_nme ASC") : array();

require_once('../../new_header.php');
?>
<title>Add Set Position : Suryam Group</title>
<link rel="stylesheet" href="../css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('position', '../'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Set Position &mdash; <?php echo mma_e($tabMeta['label']); ?></h1>
                        <p class="mma-card-subtitle">Assign an authority employee for any approval role</p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="set_position.php?cust_type=<?php echo mma_e($custType); ?>" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <!-- 11 Role Switcher Tabs -->
                <div class="mma-tabs-bar" role="tablist">
                    <?php foreach ($tabs as $key => $tMeta): ?>
                        <a class="mma-tab<?php echo ($key === $custType) ? ' active' : ''; ?>"
                           href="set_position_add.php?cust_type=<?php echo mma_e($key); ?>">
                            <?php echo mma_e($tMeta['label']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php echo mma_render_flash(); ?>
                <?php if (!empty($errors)): ?>
                    <div class="mma-alert mma-alert-error" role="alert">
                        <span class="mma-alert-badge">Error</span>
                        <div class="mma-alert-text">
                            <ul class="mma-error-list">
                                <?php foreach ($errors as $err): ?><li><?php echo mma_e($err); ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                        <button type="button" class="mma-alert-close" aria-label="Close">&times;</button>
                    </div>
                <?php endif; ?>

                <div class="mma-card-body">
                    <?php if ($custType === 'reprt_auth'): ?>
                        <h2 class="mma-section-title">Set Reporting Authority by Department</h2>
                        <div class="mma-form-grid">
                            <div class="mma-field">
                                <label for="auth_dept">Select Department <span class="mma-req">*</span></label>
                                <select id="auth_dept" class="mma-select select2">
                                    <option value="">-- Select Department --</option>
                                    <?php if ($entityOpts): foreach ($entityOpts as $o): ?>
                                        <option value="<?php echo (int)$o['id']; ?>"><?php echo mma_e($o['label']); ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                            </div>
                        </div>
                        <div id="raEmployeesBox" class="mma-section-gap"></div>
                    <?php else: ?>
                        <form method="POST" action="set_position_add.php?cust_type=<?php echo mma_e($custType); ?>" id="addPosForm" novalidate>
                            <?php echo mma_csrf_field(); ?>
                            <input type="hidden" name="cust_type" value="<?php echo mma_e($custType); ?>">
                            <h2 class="mma-section-title">Assign <?php echo mma_e($tabMeta['label']); ?></h2>
                            <div class="mma-form-grid">
                                <?php if ($abbr === 'OM'): ?>
                                    <div class="mma-field">
                                        <label for="module_id">Main Module <span class="mma-req">*</span></label>
                                        <select name="module_id" id="module_id" class="mma-select select2" required>
                                            <option value="">-- Select Module --</option>
                                            <?php if ($modules): foreach ($modules as $m): ?>
                                                <option value="<?php echo (int)$m['id']; ?>"><?php echo mma_e($m['menu_nme']); ?></option>
                                            <?php endforeach; endif; ?>
                                        </select>
                                    </div>
                                    <div class="mma-field" id="wrap_sub1" style="display:none;">
                                        <label for="sub1">Sub-Module <span class="mma-req">*</span></label>
                                        <select name="sub1" id="sub1" class="mma-select select2"><option value="">-- Select --</option></select>
                                    </div>
                                    <div class="mma-field" id="wrap_sub2" style="display:none;">
                                        <label for="sub2">Sub-Sub Module</label>
                                        <select name="sub2" id="sub2" class="mma-select select2"><option value="">-- Select --</option></select>
                                    </div>
                                    <div class="mma-field" id="wrap_sub3" style="display:none;">
                                        <label for="sub3">Level 3 Menu</label>
                                        <select name="sub3" id="sub3" class="mma-select select2"><option value="">-- Select --</option></select>
                                    </div>
                                    <div class="mma-field" id="wrap_sub4" style="display:none;">
                                        <label for="sub4">Level 4 Menu</label>
                                        <select name="sub4" id="sub4" class="mma-select select2"><option value="">-- Select --</option></select>
                                    </div>
                                <?php endif; ?>

                                <div class="mma-field">
                                    <label for="position_id"><?php echo mma_e($tabMeta['entity_label']); ?> <span class="mma-req">*</span></label>
                                    <select name="position_id" id="position_id" class="mma-select select2" required>
                                        <option value="">-- Select <?php echo mma_e($tabMeta['entity_label']); ?> --</option>
                                        <?php if ($entityOpts): foreach ($entityOpts as $o): ?>
                                            <option value="<?php echo (int)$o['id']; ?>"><?php echo mma_e($o['label']); ?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                    <span class="mma-field-error" id="position_id_error"></span>
                                </div>

                                <?php if (in_array($abbr, array('PM', 'PI'), true)): ?>
                                    <div class="mma-field">
                                        <label for="sub_prj_id">Sub-Project <span class="mma-req">*</span></label>
                                        <select name="sub_prj_id" id="sub_prj_id" class="mma-select select2" required>
                                            <option value="">-- Select Sub-Project --</option>
                                        </select>
                                        <span class="mma-field-error" id="sub_prj_id_error"></span>
                                    </div>
                                <?php endif; ?>

                                <div class="mma-field">
                                    <label for="head_id">Assign Employee (<?php echo mma_e($tabMeta['label']); ?>) <span class="mma-req">*</span></label>
                                    <select name="head_id" id="head_id" class="mma-select select2" required>
                                        <option value="">-- Select Employee --</option>
                                        <option value="0">Other</option>
                                        <?php foreach ($employees as $emp): ?>
                                            <option value="<?php echo (int)$emp['id']; ?>"><?php echo mma_e(mma_format_employee_option($emp)); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="mma-field-error" id="head_id_error"></span>
                                </div>
                            </div>

                            <div class="mma-form-footer">
                                <button type="submit" name="pos_submit" class="mma-btn mma-btn-success"><?php echo mma_icon('plus'); ?> Save Position</button>
                                <a href="set_position_add.php?cust_type=<?php echo mma_e($custType); ?>" class="mma-btn mma-btn-secondary"><?php echo mma_icon('refresh'); ?> Reset</a>
                                <a href="set_position.php?cust_type=<?php echo mma_e($custType); ?>" class="mma-btn mma-btn-secondary">Cancel</a>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="../js/mma_common.js"></script>
<script>
(function () {
    var csrf = <?php echo json_encode(mma_csrf_token()); ?>;
    var abbr = <?php echo json_encode($abbr); ?>;

    // PM / PI cascading sub-projects
    if (abbr === 'PM' || abbr === 'PI') {
        var prjSel = document.getElementById('position_id');
        var subSel = document.getElementById('sub_prj_id');
        if (prjSel && subSel) {
            prjSel.addEventListener('change', function () {
                subSel.innerHTML = '<option value="">-- Loading... --</option>';
                if (!prjSel.value) {
                    subSel.innerHTML = '<option value="">-- Select Sub-Project --</option>';
                    return;
                }
                MMA.postForm('ajax.php', { parameter: 'subprojects', pid: prjSel.value }, csrf)
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        var html = '<option value="">-- Select Sub-Project --</option>';
                        if (res.ok && Array.isArray(res.options)) {
                            res.options.forEach(function (o) {
                                html += '<option value="' + MMA.esc(o.id) + '">' + MMA.esc(o.spname) + '</option>';
                            });
                        }
                        subSel.innerHTML = html;
                    })
                    .catch(function () {
                        subSel.innerHTML = '<option value="">-- Failed to load --</option>';
                    });
            });
        }
    }

    // OM cascading menu loader
    if (abbr === 'OM') {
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
                if (!step.sel.value) return;
                MMA.postForm('apprsub_module_data.php', { parent_id: step.sel.value }, csrf)
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        var nw = document.getElementById(step.wrap);
                        var ns = document.getElementById(step.next);
                        if (res.ok && res.options && res.options.length > 0 && nw && ns) {
                            var html = '<option value="">-- Select --</option>';
                            res.options.forEach(function (o) {
                                html += '<option value="' + MMA.esc(o.id) + '">' + MMA.esc(o.menu_nme) + '</option>';
                            });
                            ns.innerHTML = html;
                            nw.style.display = '';
                        }
                    });
            });
        });
    }

    // Reporting Authority department loader
    if (abbr === 'RA') {
        var deptSel = document.getElementById('auth_dept');
        var box = document.getElementById('raEmployeesBox');
        if (deptSel && box) {
            deptSel.addEventListener('change', function () {
                if (!deptSel.value) {
                    box.innerHTML = '';
                    return;
                }
                box.innerHTML = '<div class="mma-loading">Loading department employees...</div>';
                MMA.postForm('ajax_employee_authority.php', { dept_id: deptSel.value }, csrf)
                    .then(function (r) { return r.text(); })
                    .then(function (html) {
                        box.innerHTML = html;
                        var jsonEl = box.querySelector('#raCatalogJson');
                        var catalog = jsonEl ? JSON.parse(jsonEl.textContent || '[]') : [];
                        box.querySelectorAll('.ra-emp-select').forEach(function (sel) {
                            function fill() {
                                if (sel.getAttribute('data-populated') === '1') return;
                                sel.setAttribute('data-populated', '1');
                                var cur = String(sel.getAttribute('data-selected') || '0');
                                var frag = document.createDocumentFragment();
                                var noneOpt = document.createElement('option');
                                noneOpt.value = '0';
                                noneOpt.textContent = '-- None / Select Authority --';
                                if (cur === '0') noneOpt.selected = true;
                                frag.appendChild(noneOpt);
                                for (var k = 0; k < catalog.length; k++) {
                                    var opt = document.createElement('option');
                                    opt.value = String(catalog[k].id);
                                    opt.textContent = catalog[k].name;
                                    if (String(catalog[k].id) === cur) opt.selected = true;
                                    frag.appendChild(opt);
                                }
                                sel.innerHTML = '';
                                sel.appendChild(frag);
                            }
                            sel.addEventListener('focus', fill);
                            sel.addEventListener('mousedown', fill);
                            if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.select2 === 'function') {
                                window.jQuery(sel).select2({ width: '100%' });
                                window.jQuery(sel).on('select2:opening', fill);
                            }
                        });
                    })
                    .catch(function () {
                        box.innerHTML = '<div class="mma-alert mma-alert-error"><span class="mma-alert-text">Failed to load department employees.</span></div>';
                    });
            });
        }
    }

    // Client-side validation for standard position form
    var form = document.getElementById('addPosForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            var ok = true;
            var pos = document.getElementById('position_id');
            var head = document.getElementById('head_id');
            MMA.setError(pos, '');
            MMA.setError(head, '');
            if (!pos.value) {
                MMA.setError(pos, 'Please make a selection.');
                pos.focus();
                ok = false;
            }
            var sp = document.getElementById('sub_prj_id');
            if (sp) {
                MMA.setError(sp, '');
                if (!sp.value) {
                    MMA.setError(sp, 'Please select a Sub-Project.');
                    if (ok) sp.focus();
                    ok = false;
                }
            }
            if (head.value === '') {
                MMA.setError(head, 'Please select an employee.');
                if (ok) head.focus();
                ok = false;
            }
            if (!ok) e.preventDefault();
        });
    }
})();
</script>
<?php require_once('../../new_footer.php'); ?>
