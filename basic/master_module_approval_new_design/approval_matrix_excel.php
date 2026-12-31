<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_export.php');
mma_require_admin();

$dr = mma_validate_date_range(mma_param('date1', '', 'GET'), mma_param('date2', '', 'GET'));
$date1  = $dr['date1'];
$date2  = $dr['date2'];
$mod    = mma_int_param('mod', 0, 'GET');
$sbmod  = mma_int_param('sbmod', 0, 'GET');
$assnBy = mma_int_param('assn_by', 0, 'GET');
$finSts = mma_param('fin_sts', '', 'GET');
$q      = mma_param('q', '', 'GET');

$where = array('1=1');
$types = '';
$params = array();
if ($date1 !== '' && $date2 !== '') {
    $where[] = 'DATE(m.created_on) BETWEEN ? AND ?'; $types .= 'ss'; $params[] = $date1; $params[] = $date2;
} elseif ($date1 !== '') {
    $where[] = 'DATE(m.created_on) >= ?'; $types .= 's'; $params[] = $date1;
} elseif ($date2 !== '') {
    $where[] = 'DATE(m.created_on) <= ?'; $types .= 's'; $params[] = $date2;
}
if ($mod > 0)    { $where[] = 'm.main_menu_id = ?'; $types .= 'i'; $params[] = $mod; }
if ($sbmod > 0)  { $where[] = 'm.menu_id = ?';      $types .= 'i'; $params[] = $sbmod; }
if ($assnBy > 0) { $where[] = 'm.created_by = ?';   $types .= 'i'; $params[] = $assnBy; }
if ($finSts === '0' || $finSts === '1') {
    $where[] = 'm.financial_status = ?'; $types .= 's'; $params[] = $finSts;
}
if ($q !== '') {
    $like = '%' . $q . '%';
    $where[] = '(mm.menu_nme LIKE ? OR pm.menu_nme LIKE ? OR fm.menu_nme LIKE ? OR e.fullname LIKE ?)';
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}

$sql = "SELECT m.id AS matrix_id, m.audit_req, m.priority_req, m.final_stage_req, m.financial_status, m.cash_range_req, m.created_on,
               COALESCE(mm.menu_nme, 'N/A') AS module_name,
               COALESCE(pm.menu_nme, 'N/A') AS submodule_name,
               COALESCE(fm.menu_nme, 'N/A') AS menu_name,
               COALESCE(e.fullname, 'N/A') AS creator_name,
               d.id AS detail_id, d.stage_no, d.stage, d.emp_type, d.empid, d.remarks, d.tat, d.min_amt, d.max_amt, d.is_parallel
        FROM module_approval_matrix m
        LEFT JOIN module_approval_matrix_details d ON d.parent_id = m.id AND d.status = '1'
        LEFT JOIN master_menu mm ON mm.id = m.main_menu_id
        LEFT JOIN master_menu pm ON pm.id = m.parent_menu_id
        LEFT JOIN master_menu fm ON fm.id = m.menu_id
        LEFT JOIN mstr_emp e ON e.id = m.created_by
        WHERE " . implode(' AND ', $where) . "
        ORDER BY m.id DESC, d.min_amt ASC, d.stage_no ASC";
$data = mma_db_all($con, $sql, $types, $params);
if ($data === false) {
    $data = array();
}

$headers = array(
    'Sl. No.', 'Module', 'Sub-Module', 'Form Menu', 'Auditor Req', 'Priority',
    'Cash Related', 'Financial Status', 'Cash Range', 'Stage No.', 'Min Amt', 'Max Amt',
    'Stage Name', 'Position', 'Approver(s)', 'Mode', 'TAT', 'Remarks', 'Created On', 'Created By'
);
$rows = array();
$i = 1;
foreach ($data as $r) {
    $approver = !empty($r['detail_id']) ? mma_get_stage_approvers_text($con, array(
        'id'          => $r['detail_id'],
        'emp_type'    => $r['emp_type'],
        'empid'       => $r['empid'],
        'is_parallel' => $r['is_parallel'],
    )) : '----';
    $rows[] = array(
        $i++,
        $r['module_name'],
        $r['submodule_name'],
        $r['menu_name'],
        mma_yes_no_label($r['audit_req']),
        mma_priority_label($r['priority_req']),
        mma_yes_no_label($r['final_stage_req']),
        mma_yes_no_label($r['financial_status']),
        mma_yes_no_label($r['cash_range_req']),
        $r['detail_id'] ? mma_stage_ordinal($r['stage_no']) : '-',
        $r['min_amt'] !== null ? $r['min_amt'] : '0',
        $r['max_amt'] !== null ? $r['max_amt'] : '0',
        $r['stage'] !== null ? $r['stage'] : '-',
        $r['emp_type'] !== null ? mma_position_label($r['emp_type']) : '-',
        $approver,
        $r['detail_id'] ? mma_parallel_label($r['is_parallel']) : '-',
        $r['tat'] !== null ? $r['tat'] : '-',
        $r['remarks'] !== null ? $r['remarks'] : '-',
        $r['created_on'],
        $r['creator_name'],
    );
}
$meta = array('Approval Matrix Report - Generated: ' . date('d-m-Y h:i A'));
if ($date1 !== '' || $date2 !== '') {
    $meta[] = 'Date Range: ' . ($date1 ?: 'Any') . ' to ' . ($date2 ?: 'Any');
}
mma_output_excel_csv('approval_matrix_' . date('Y-m-d') . '.csv', $headers, $rows, $meta);
