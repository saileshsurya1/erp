<?php
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_export.php');
mma_require_admin();

$id = mma_int_param('id', 0, 'GET');

// Case 1: Single matrix detail PDF
if ($id > 0) {
    $matrix = mma_db_one(
        $con,
        "SELECT m.*,
                COALESCE(mm.menu_nme, 'N/A') AS module_name,
                COALESCE(pm.menu_nme, 'N/A') AS submodule_name,
                COALESCE(fm.menu_nme, 'N/A') AS menu_name,
                COALESCE(fm.menu_link, 'N/A') AS menu_link,
                COALESCE(e.fullname, 'N/A') AS creator_name
         FROM module_approval_matrix m
         LEFT JOIN master_menu mm ON mm.id = m.main_menu_id
         LEFT JOIN master_menu pm ON pm.id = m.parent_menu_id
         LEFT JOIN master_menu fm ON fm.id = m.menu_id
         LEFT JOIN mstr_emp e ON e.id = m.created_by
         WHERE m.id = ? LIMIT 1",
        'i',
        array($id)
    );
    if (!$matrix) {
        mma_set_flash('error', 'Approval matrix record not found.');
        mma_redirect('approval_matrix.php');
    }

    $stages = mma_db_all(
        $con,
        "SELECT id, stage_no, stage, emp_type, empid, remarks, tat, min_amt, max_amt, is_parallel
         FROM module_approval_matrix_details
         WHERE parent_id = ? AND status = '1'
         ORDER BY min_amt ASC, stage_no ASC, id ASC",
        'i',
        array($id)
    );
    if ($stages === false) {
        $stages = array();
    }

    $pdf = new MmaSimplePdf('A4', 'L');
    $pdf->setTitle('APPROVAL MATRIX DETAILS', 'Matrix #' . $id . '  |  Menu: ' . $matrix['menu_name']);
    $pdf->addPage();
    $pdf->addSectionHeading('Primary Details');
    $pdf->addKeyValueGrid(array(
        array('Module', $matrix['module_name']),
        array('Sub-Module', $matrix['submodule_name']),
        array('Form Menu', $matrix['menu_name']),
        array('Menu Link', $matrix['menu_link']),
        array('Auditor Required', mma_yes_no_label($matrix['audit_req'])),
        array('Audit Priority', mma_priority_label($matrix['priority_req'])),
        array('One Stage After Final', mma_yes_no_label($matrix['final_stage_req'])),
        array('Financial Status', mma_yes_no_label($matrix['financial_status'])),
        array('Cash Range Required', mma_yes_no_label($matrix['cash_range_req'])),
        array('Created By', $matrix['creator_name']),
        array('Created On', $matrix['created_on']),
        array('Total Active Stages', (string)count($stages)),
    ), 4);

    $pdf->addSectionHeading('Approval Stages');
    $headers = array('#', 'Stage No.', 'Stage Name', 'Position', 'Approver(s)', 'Range (Min - Max)', 'Mode', 'TAT', 'Remarks');
    $rows = array();
    $n = 1;
    foreach ($stages as $s) {
        $rangeStr = ((float)$s['min_amt'] > 0 || (float)$s['max_amt'] > 0)
            ? number_format((float)$s['min_amt'], 2) . ' - ' . number_format((float)$s['max_amt'], 2)
            : 'N/A';
        $rows[] = array(
            $n++,
            mma_stage_ordinal($s['stage_no']),
            $s['stage'],
            mma_position_label($s['emp_type']),
            mma_get_stage_approvers_text($con, $s),
            $rangeStr,
            mma_parallel_label($s['is_parallel']),
            $s['tat'] !== '' ? $s['tat'] : '-',
            $s['remarks'] !== '' ? $s['remarks'] : '-',
        );
    }
    $pdf->addTable($headers, $rows, array(4, 9, 13, 12, 22, 13, 10, 6, 11), 7.2);
    $pdf->output('approval_matrix_' . $id . '.pdf', 'D');
}

// Case 2: Full filtered listing PDF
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

$sql = "SELECT m.id, m.audit_req, m.priority_req, m.final_stage_req, m.financial_status, m.cash_range_req, m.created_on,
               COALESCE(mm.menu_nme, 'N/A') AS module_name,
               COALESCE(pm.menu_nme, 'N/A') AS submodule_name,
               COALESCE(fm.menu_nme, 'N/A') AS menu_name,
               COALESCE(e.fullname, 'N/A') AS creator_name,
               (SELECT COUNT(*) FROM module_approval_matrix_details d WHERE d.parent_id = m.id AND d.status = '1') AS stage_count
        FROM module_approval_matrix m
        LEFT JOIN master_menu mm ON mm.id = m.main_menu_id
        LEFT JOIN master_menu pm ON pm.id = m.parent_menu_id
        LEFT JOIN master_menu fm ON fm.id = m.menu_id
        LEFT JOIN mstr_emp e ON e.id = m.created_by
        WHERE " . implode(' AND ', $where) . "
        ORDER BY m.id DESC";
$data = mma_db_all($con, $sql, $types, $params);
if ($data === false) {
    $data = array();
}

$headers = array('#', 'Module', 'Sub-Module', 'Form Menu', 'Auditor', 'Priority', 'Cash Rel.', 'Financial', 'Cash Range', 'Stages', 'Created On', 'Created By');
$rows = array();
$i = 1;
foreach ($data as $r) {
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
        (string)$r['stage_count'],
        $r['created_on'],
        $r['creator_name'],
    );
}
$subtitle = 'Total Matrices: ' . count($rows);
if ($date1 !== '' || $date2 !== '') {
    $subtitle .= '  |  Date Range: ' . ($date1 ?: 'Any') . ' to ' . ($date2 ?: 'Any');
}
mma_output_pdf_table('approval_matrix_' . date('Y-m-d') . '.pdf', 'APPROVAL MATRIX REPORT', $subtitle, $headers, $rows, array(4, 12, 12, 15, 7, 7, 7, 7, 7, 5, 9, 8), 'A4', 'L');
