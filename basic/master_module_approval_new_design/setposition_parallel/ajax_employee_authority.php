<?php
/**
 * Secure Department Employee Reporting Authority Loader
 * Emits employee catalog once (JSON) for lightweight lazy dropdown population.
 */
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !mma_verify_csrf()) {
    http_response_code(403);
    exit('<div class="mma-alert mma-alert-error"><span class="mma-alert-text">Security token mismatch. Please refresh the page.</span></div>');
}

$deptId = mma_int_param('dept_id', 0, 'POST');
if ($deptId <= 0) {
    exit('<div class="mma-alert mma-alert-warning"><span class="mma-alert-text">Please select a valid department.</span></div>');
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

if (!$deptEmps) {
    exit('<div class="mma-alert mma-alert-info"><span class="mma-alert-text">No active employees found in the selected department.</span></div>');
}

$existingAuth = array();
$raRows = mma_db_all($con, "SELECT emp_id, auth_emp_id FROM module_set_reporting_auth WHERE abbreviation = 'RA' AND auth_dept = ?", 'i', array($deptId));
if ($raRows) {
    foreach ($raRows as $r) {
        $existingAuth[(int)$r['emp_id']] = (int)$r['auth_emp_id'];
    }
}

$allEmps = mma_db_all($con, "SELECT id, fullname FROM mstr_emp WHERE status = '1' ORDER BY fullname ASC");
if (!$allEmps) {
    $allEmps = array();
}
$empLookup = array();
$empOptionsJs = array();
foreach ($allEmps as $ae) {
    $aid = (int)$ae['id'];
    $empLookup[$aid] = (string)$ae['fullname'];
    $empOptionsJs[] = array('id' => $aid, 'name' => (string)$ae['fullname']);
}

echo '<form method="POST" action="submit_reporting_athority.php">';
echo mma_csrf_field();
echo '<input type="hidden" name="auth_dept" value="' . (int)$deptId . '">';
echo '<div class="mma-table-wrap"><table class="mma-table"><thead><tr><th class="text-center">#</th><th>Employee Name</th><th>Reporting Authority</th></tr></thead><tbody>';
$i = 1;
foreach ($deptEmps as $emp) {
    $eid = (int)$emp['empID'];
    $current = isset($existingAuth[$eid]) ? $existingAuth[$eid] : 0;
    $currentName = ($current > 0 && isset($empLookup[$current])) ? $empLookup[$current] : '-- None / Select Authority --';
    echo '<tr>';
    echo '<td class="text-center">' . $i++ . '</td>';
    echo '<td><strong>' . mma_e($emp['fullname']) . '</strong><input type="hidden" name="emp_id[]" value="' . $eid . '"></td>';
    echo '<td><select name="authority[]" class="mma-select select2 ra-emp-select" data-selected="' . $current . '" data-populated="0">';
    echo '<option value="' . $current . '" selected>' . mma_e($currentName) . '</option>';
    echo '</select></td></tr>';
}
echo '</tbody></table></div>';
echo '<script type="application/json" id="raCatalogJson">' . json_encode($empOptionsJs, JSON_UNESCAPED_UNICODE) . '</script>';
echo '<div class="mma-form-footer"><button type="submit" name="rasbmt" class="mma-btn mma-btn-success">' . mma_icon('edit') . ' Save Reporting Authority</button></div>';
echo '</form>';
