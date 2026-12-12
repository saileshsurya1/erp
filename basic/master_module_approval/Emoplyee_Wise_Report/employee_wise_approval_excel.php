<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('approval_report_helper.php');

$filters = array(
    'emp_id'        => isset($_REQUEST['emp_id']) ? $_REQUEST['emp_id'] : '',
    'dept_id'       => isset($_REQUEST['dept_id']) ? $_REQUEST['dept_id'] : '',
    'emp_status'    => isset($_REQUEST['emp_status']) ? $_REQUEST['emp_status'] : '1',
    'menu_id'       => isset($_REQUEST['menu_id']) ? $_REQUEST['menu_id'] : '',
    'position_type' => isset($_REQUEST['position_type']) ? $_REQUEST['position_type'] : '',
    'approval_type' => isset($_REQUEST['approval_type']) ? $_REQUEST['approval_type'] : '',
    'search'        => isset($_REQUEST['search']) ? $_REQUEST['search'] : '',
    'sort_col'      => isset($_REQUEST['sort_col']) ? $_REQUEST['sort_col'] : 'total_menus',
    'sort_dir'      => isset($_REQUEST['sort_dir']) ? $_REQUEST['sort_dir'] : 'DESC',
);

$context = ewar_loadApprovalContext($con);
$positions = $context['positions'];
$approvalTypes = $context['approval_types'];
$rows = ewar_getEmployeeReportRows($con, $filters, $context);

$filename = 'employee_wise_approval_report_' . date('Y-m-d') . '.csv';
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: text/csv; charset=UTF-8");

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");

$headers = array(
    'Sl No.',
    'Employee Name',
    'Employee Code',
    'Designation',
    'Department',
    'Status',
    'Total Pending Menus',
    'Total Stages',
);
foreach ($positions as $abbr => $pname) {
    $headers[] = $abbr . ' (' . $pname . ')';
}
foreach ($approvalTypes as $tLabel) {
    $headers[] = $tLabel;
}
fputcsv($out, $headers);

$i = 1;
foreach ($rows as $row) {
    $line = array(
        $i,
        $row['fullname'],
        $row['employee_code'],
        $row['designation'],
        $row['dept_name'],
        ewar_formatEmpStatusLabel($row['status']),
        $row['total_menus'],
        $row['total_stages'],
    );
    foreach (array_keys($positions) as $abbr) {
        $line[] = isset($row['pos_menu_counts'][$abbr]) ? (int)$row['pos_menu_counts'][$abbr] : 0;
    }
    foreach (array_keys($approvalTypes) as $tCode) {
        $line[] = isset($row['type_menu_counts'][$tCode]) ? (int)$row['type_menu_counts'][$tCode] : 0;
    }
    fputcsv($out, $line);
    $i++;
}

fclose($out);
exit();
