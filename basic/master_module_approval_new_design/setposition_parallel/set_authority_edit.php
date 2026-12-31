<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();

$deptId = mma_int_param('auth_dept', 0, 'GET');
if ($deptId <= 0) {
    mma_set_flash('error', 'Invalid department ID.');
    mma_redirect('set_position.php?cust_type=reprt_auth');
}

$deptName = (string)mma_db_scalar($con, "SELECT dept_name FROM hr_department WHERE id = ? LIMIT 1", 'i', array($deptId), '');
if ($deptName === '') {
    mma_set_flash('error', 'Department not found.');
    mma_redirect('set_position.php?cust_type=reprt_auth');
}

$deptEmps = mma_db_all(
    $con,
    "SELECT y.id AS empID, y.fullname AS fullname
     FROM hr_employee_service_register x
     INNER JOIN mstr_emp y ON x.emp_name = y.id
     WHERE x.ref_id = 0 AND y.status = '1' AND x.department_id = ?
     UNION
     SELECT y.id AS empID, x.emp_name AS fullname
     FROM hr_employee_service_register x
     INNER JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
     WHERE x.ref_id <> 0 AND y.status = '1' AND x.department_id = ?
     ORDER BY fullname ASC",
    'ii',
    array($deptId, $deptId)
);
if ($deptEmps === false) {
    $deptEmps = array();
}

$existingAuth = array();
$raRows = mma_db_all($con, "SELECT emp_id, auth_emp_id FROM module_set_reporting_auth WHERE abbreviation = 'RA' AND auth_dept = ?", 'i', array($deptId));
if ($raRows) {
    foreach ($raRows as $r) {
        $existingAuth[(int)$r['emp_id']] = (int)$r['auth_emp_id'];
    }
}

$allEmps = mma_db_all($con, "SELECT id, fullname FROM mstr_emp WHERE status = '1' ORDER BY fullname ASC");
if ($allEmps === false) {
    $allEmps = array();
}
$empLookup = array();
$empOptionsJs = array();
foreach ($allEmps as $ae) {
    $aid = (int)$ae['id'];
    $empLookup[$aid] = (string)$ae['fullname'];
    $empOptionsJs[] = array('id' => $aid, 'name' => (string)$ae['fullname']);
}

require_once('../../new_header.php');
?>
<title>Edit Reporting Authority : Suryam Group</title>
<link rel="stylesheet" href="../css/mma_modern.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="mma-wrap">
            <?php echo mma_render_module_nav('position', '../'); ?>

            <div class="mma-card">
                <div class="mma-card-header">
                    <div class="mma-card-title-group">
                        <h1>Edit Reporting Authority</h1>
                        <p class="mma-card-subtitle">Department: <?php echo mma_e($deptName); ?> (<?php echo count($deptEmps); ?> active employees)</p>
                    </div>
                    <div class="mma-header-actions">
                        <a href="set_authority_view.php?auth_dept=<?php echo (int)$deptId; ?>" class="mma-btn mma-btn-light"><?php echo mma_icon('view'); ?> View</a>
                        <a href="set_position.php?cust_type=reprt_auth" class="mma-btn mma-btn-light"><?php echo mma_icon('back'); ?> Back to List</a>
                    </div>
                </div>

                <div class="mma-card-body">
                    <?php if (!empty($deptEmps)): ?>
                        <div class="mma-field" style="max-width:340px;margin-bottom:12px;">
                            <label for="raFilter">Filter Employees</label>
                            <input type="search" id="raFilter" class="mma-input" placeholder="Type employee name to filter rows...">
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="submit_reporting_athority.php">
                        <?php echo mma_csrf_field(); ?>
                        <input type="hidden" name="auth_dept" value="<?php echo (int)$deptId; ?>">

                        <div class="mma-table-wrap">
                            <table class="mma-table" id="raTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Employee Name</th>
                                        <th>Reporting Authority</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($deptEmps)): ?>
                                        <tr><td colspan="3" class="mma-empty-cell">No active employees found in this department.</td></tr>
                                    <?php else: $i = 1; foreach ($deptEmps as $emp):
                                        $eid = (int)$emp['empID'];
                                        $current = isset($existingAuth[$eid]) ? $existingAuth[$eid] : 0;
                                        $currentName = ($current > 0 && isset($empLookup[$current])) ? $empLookup[$current] : '-- None / Select Authority --';
                                    ?>
                                        <tr data-emp-name="<?php echo mma_e(strtolower((string)$emp['fullname'])); ?>">
                                            <td class="text-center"><?php echo $i++; ?></td>
                                            <td>
                                                <strong><?php echo mma_e($emp['fullname']); ?></strong>
                                                <input type="hidden" name="emp_id[]" value="<?php echo $eid; ?>">
                                            </td>
                                            <td>
                                                <select name="authority[]" class="mma-select select2 ra-emp-select" data-selected="<?php echo $current; ?>" data-populated="0">
                                                    <option value="<?php echo $current; ?>" selected><?php echo mma_e($currentName); ?></option>
                                                </select>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if (!empty($deptEmps)): ?>
                            <div class="mma-form-footer">
                                <button type="submit" name="rasbmt" class="mma-btn mma-btn-success"><?php echo mma_icon('edit'); ?> Save Reporting Authority</button>
                                <a href="set_position.php?cust_type=reprt_auth" class="mma-btn mma-btn-secondary">Cancel</a>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="../js/mma_common.js"></script>
<script>
(function () {
    // Emit employee catalog once and populate selects lazily on focus/click (cuts HTML from >10MB to ~400KB)
    var catalog = <?php echo json_encode($empOptionsJs, JSON_UNESCAPED_UNICODE); ?>;

    function populateSelect(sel) {
        if (sel.getAttribute('data-populated') === '1') return;
        sel.setAttribute('data-populated', '1');
        var currentVal = String(sel.getAttribute('data-selected') || '0');
        var frag = document.createDocumentFragment();
        var noneOpt = document.createElement('option');
        noneOpt.value = '0';
        noneOpt.textContent = '-- None / Select Authority --';
        if (currentVal === '0') noneOpt.selected = true;
        frag.appendChild(noneOpt);
        for (var i = 0; i < catalog.length; i++) {
            var opt = document.createElement('option');
            opt.value = String(catalog[i].id);
            opt.textContent = catalog[i].name;
            if (String(catalog[i].id) === currentVal) opt.selected = true;
            frag.appendChild(opt);
        }
        sel.innerHTML = '';
        sel.appendChild(frag);
    }

    document.querySelectorAll('.ra-emp-select').forEach(function (sel) {
        sel.addEventListener('focus', function () { populateSelect(sel); });
        sel.addEventListener('mousedown', function () { populateSelect(sel); });
        if (window.jQuery) {
            window.jQuery(sel).on('select2:opening', function () { populateSelect(sel); });
        }
    });

    var filterInput = document.getElementById('raFilter');
    if (filterInput) {
        filterInput.addEventListener('input', function () {
            var q = filterInput.value.trim().toLowerCase();
            document.querySelectorAll('#raTable tbody tr[data-emp-name]').forEach(function (tr) {
                tr.style.display = (q === '' || tr.getAttribute('data-emp-name').indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }
})();
</script>
<?php require_once('../../new_footer.php'); ?>
