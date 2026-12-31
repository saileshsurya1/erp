<?php
/**
 * Secure Shared AJAX Endpoint for master_module_approval
 * All queries use prepared statements. No raw SQL concatenation.
 */
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();

// Keep CSRF enforcement for POST calls (accept header or body token)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    mma_json_response(array('ok' => false, 'error' => 'Invalid request method.'), 405);
}
if (!mma_verify_csrf()) {
    mma_json_response(array('ok' => false, 'error' => 'Security token mismatch. Please refresh the page.'), 403);
}

$action = mma_param('parameter', mma_param('parmeter', mma_param('parmeter2', '', 'POST'), 'POST'), 'POST');

// 1. Subprojects for a Project (used by add/edit project assignment & set_position)
if (isset($_POST['pname']) || isset($_POST['pname2']) || $action === 'subprojects') {
    $pid = mma_int_param('pname', mma_int_param('pname2', mma_int_param('pid', 0, 'POST'), 'POST'), 'POST');
    if ($pid <= 0) {
        mma_json_response(array('ok' => true, 'options' => array()));
    }
    $rows = mma_db_all($con, "SELECT id, spname FROM prj_subproject WHERE pid = ? AND status = '1' ORDER BY spname ASC", 'i', array($pid));
    if ($rows === false) {
        mma_json_response(array('ok' => false, 'error' => 'Unable to load sub-projects.'), 500);
    }
    mma_json_response(array('ok' => true, 'options' => $rows));
}

// 2. Stage Modal details for approval_matrix.php
if ($action === 'stage_modal') {
    $matrixId = mma_int_param('id', 0, 'POST');
    if ($matrixId <= 0) {
        mma_json_response(array('ok' => false, 'error' => 'Invalid matrix ID.'), 400);
    }
    $stages = mma_db_all(
        $con,
        "SELECT id, stage_no, stage, emp_type, empid, remarks, tat, min_amt, max_amt, is_parallel
         FROM module_approval_matrix_details
         WHERE parent_id = ? AND status = '1'
         ORDER BY min_amt ASC, stage_no ASC, id ASC",
        'i',
        array($matrixId)
    );
    if ($stages === false) {
        mma_json_response(array('ok' => false, 'error' => 'Unable to load stage records.'), 500);
    }

    $html = '<div class="mma-table-wrap"><table class="mma-table"><thead><tr>'
          . '<th class="text-center">#</th>'
          . '<th>Stage No.</th>'
          . '<th>Stage Name</th>'
          . '<th>Position</th>'
          . '<th>Approver(s)</th>'
          . '<th>Range (Min - Max)</th>'
          . '<th>Mode</th>'
          . '<th>TAT</th>'
          . '<th>Remarks</th>'
          . '</tr></thead><tbody>';

    if (empty($stages)) {
        $html .= '<tr><td colspan="9" class="mma-empty-cell">No active stages configured.</td></tr>';
    } else {
        $n = 1;
        foreach ($stages as $s) {
            $rangeStr = ((float)$s['min_amt'] > 0 || (float)$s['max_amt'] > 0)
                ? number_format((float)$s['min_amt'], 2) . ' - ' . number_format((float)$s['max_amt'], 2)
                : 'N/A';
            $html .= '<tr>'
                   . '<td class="text-center">' . $n++ . '</td>'
                   . '<td>' . mma_e(mma_stage_ordinal($s['stage_no'])) . '</td>'
                   . '<td><strong>' . mma_e($s['stage']) . '</strong></td>'
                   . '<td><span class="mma-badge mma-badge-info">' . mma_e(mma_position_label($s['emp_type'])) . '</span></td>'
                   . '<td>' . mma_e(mma_get_stage_approvers_text($con, $s)) . '</td>'
                   . '<td>' . mma_e($rangeStr) . '</td>'
                   . '<td>' . mma_e(mma_parallel_label($s['is_parallel'])) . '</td>'
                   . '<td>' . mma_e($s['tat'] !== '' ? $s['tat'] : '-') . '</td>'
                   . '<td>' . mma_e($s['remarks'] !== '' ? $s['remarks'] : '-') . '</td>'
                   . '</tr>';
        }
    }
    $html .= '</tbody></table></div>';
    mma_json_response(array('ok' => true, 'html' => $html));
}

// 3. Employees list catalog
if ($action === 'getemployees') {
    $catalog = mma_get_employees_catalog($con);
    $items = array();
    foreach ($catalog as $row) {
        $items[] = array(
            'id'    => (int)$row['id'],
            'label' => mma_format_employee_option($row),
        );
    }
    mma_json_response(array('ok' => true, 'options' => $items));
}

// 4. Positions list by abbreviation
if ($action === 'getposition' || $action === 'getposition2') {
    $abbr = strtoupper(mma_param('abbr', mma_param('cas_abbr', '', 'POST'), 'POST'));
    if ($abbr === 'IN') {
        $catalog = mma_get_employees_catalog($con);
        $items = array();
        foreach ($catalog as $row) {
            $items[] = array('id' => (int)$row['id'], 'label' => mma_format_employee_option($row));
        }
        mma_json_response(array('ok' => true, 'options' => $items));
    }
    $allowed = array('BH', 'ZH', 'DH', 'VH', 'PM', 'PI', 'SM', 'FM', 'LM', 'OM');
    if (!in_array($abbr, $allowed, true)) {
        mma_json_response(array('ok' => true, 'options' => array()));
    }
    $rows = mma_db_all($con, "SELECT DISTINCT position FROM module_set_position WHERE abbreviation = ? AND status = '1'", 's', array($abbr));
    $items = array();
    if ($rows) {
        foreach ($rows as $r) {
            $pid = (int)$r['position'];
            $items[] = array('id' => $pid, 'label' => mma_lookup_position_entity($con, $abbr, $pid));
        }
    }
    mma_json_response(array('ok' => true, 'options' => $items));
}

// 5. Head name lookup by abbreviation + position
if ($action === 'gethead') {
    $abbr = strtoupper(mma_param('abbr', '', 'POST'));
    $posId = mma_int_param('designated', 0, 'POST');
    if ($abbr === '' || $posId <= 0) {
        mma_json_response(array('ok' => true, 'head' => ''));
    }
    $headId = (int)mma_db_scalar($con, "SELECT head_name FROM module_set_position WHERE abbreviation = ? AND position = ? AND status = '1' LIMIT 1", 'si', array($abbr, $posId), 0);
    mma_json_response(array('ok' => true, 'head_id' => $headId, 'head' => $headId > 0 ? mma_get_employee_name($con, $headId) : ''));
}

mma_json_response(array('ok' => false, 'error' => 'Unsupported action.'), 400);
