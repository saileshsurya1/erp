<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('approval_report_helper.php');

$empId = isset($_REQUEST['emp_id']) ? (int)$_REQUEST['emp_id'] : 0;
$empDetails = ($empId > 0) ? ewar_getEmployeeDetails($con, $empId) : null;
$context = ewar_loadApprovalContext($con);

if ($empDetails) {
    $summary = ewar_computeEmployeeApprovals($empId, $context);
} else {
    $summary = array(
        'total_menus'        => 0,
        'total_stages'       => 0,
        'assignments'        => array(),
        'held_position_rows' => array(),
    );
}

$posFilters = array(
    'pos_filter' => isset($_REQUEST['pos_filter']) ? $_REQUEST['pos_filter'] : '',
    'pos_search' => isset($_REQUEST['pos_search']) ? $_REQUEST['pos_search'] : '',
);
$heldRows = ewar_filterEmployeeHeldPositions($summary['held_position_rows'], $posFilters);

$filters = array(
    'main_menu_id'  => isset($_REQUEST['main_menu_id']) ? $_REQUEST['main_menu_id'] : '',
    'approval_type' => isset($_REQUEST['approval_type']) ? $_REQUEST['approval_type'] : '',
    'position_type' => isset($_REQUEST['position_type']) ? $_REQUEST['position_type'] : '',
    'search'        => isset($_REQUEST['search']) ? $_REQUEST['search'] : '',
);
$rows = ewar_filterEmployeeAssignments($summary['assignments'], $filters);

$safeEmpName = $empDetails ? preg_replace('/[^A-Za-z0-9_-]+/', '_', $empDetails['fullname']) : 'employee';
$filename = 'employee_approval_details_' . $safeEmpName . '_' . date('Y-m-d') . '.csv';

header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: text/csv; charset=UTF-8");

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");

if ($empDetails) {
    fputcsv($out, array(
        'Employee Name', $empDetails['fullname'],
        'Employee Code', !empty($empDetails['employee_code']) ? $empDetails['employee_code'] : 'N/A',
        'Department', !empty($empDetails['dept_name']) ? $empDetails['dept_name'] : 'N/A',
    ));
    fputcsv($out, array(
        'Assigned Positions', count($summary['held_position_rows']),
        'Total Pending Menus', $summary['total_menus'],
        'Total Stages', $summary['total_stages'],
        'Status', ewar_formatEmpStatusLabel($empDetails['status']),
    ));
    fputcsv($out, array());
}

// Assigned Positions / Authorities Listing
fputcsv($out, array('ASSIGNED POSITIONS / AUTHORITIES'));
fputcsv($out, array(
    'Sl No.',
    'Position Code',
    'Position Name',
    'Assigned Scope / Entity',
    'Details / Menu / Employees',
    'Assigned By',
    'Assigned On',
));

if (!empty($heldRows)) {
    $p = 1;
    foreach ($heldRows as $hRow) {
        fputcsv($out, array(
            $p,
            $hRow['abbr'],
            $hRow['position_name'],
            $hRow['scope_label'],
            $hRow['extra_details'],
            $hRow['assigned_by'],
            $hRow['assigned_on'],
        ));
        $p++;
    }
} else {
    fputcsv($out, array('No assigned positions / authorities found.'));
}

fputcsv($out, array());

// Approval / Pending Menus Listing
fputcsv($out, array('APPROVAL / PENDING MENUS & STAGES'));
$headers = array(
    'Sl No.',
    'Module',
    'Sub-Module',
    'Pending / Approval Menu',
    'Menu Link',
    'Cash Range',
    'Stage No.',
    'Stage Name',
    'Approval Type',
    'Position / Role Code',
    'Position / Role Name',
    'Sequence Group',
    'Position Scope / Details',
    'TAT (Days)',
    'Stage Remark / Status',
);
fputcsv($out, $headers);

if (!empty($rows)) {
    $i = 1;
    foreach ($rows as $row) {
        fputcsv($out, array(
            $i,
            $row['module_name'],
            $row['sub_module_name'],
            $row['menu_name'],
            $row['menu_link'],
            $row['cash_range'],
            $row['stage_no_label'],
            $row['stage_name'],
            $row['approval_type_label'],
            $row['role_abbr'],
            $row['role_name'],
            ($row['group_id'] != '') ? ('Group ' . $row['group_id']) : '-',
            $row['scope_details'],
            $row['tat'],
            $row['remarks'],
        ));
        $i++;
    }
} else {
    fputcsv($out, array('No approval menu assignments found.'));
}

fclose($out);
exit();
