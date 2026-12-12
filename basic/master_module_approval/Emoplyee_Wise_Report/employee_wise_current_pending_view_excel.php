<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('current_pending_helper.php');

$empId = isset($_REQUEST['emp_id']) ? (int)$_REQUEST['emp_id'] : 0;
$empDetails = ($empId > 0) ? ewar_getEmployeeDetails($con, $empId) : null;
$pendingData = ecpr_computeCurrentPendingData($con, '', '', false);

$filters = array(
    'module_name'    => isset($_REQUEST['module_name']) ? $_REQUEST['module_name'] : '',
    'pending_filter' => isset($_REQUEST['pending_filter']) ? $_REQUEST['pending_filter'] : 'has_pending',
    'search'         => isset($_REQUEST['search']) ? $_REQUEST['search'] : '',
    'sort_col'       => isset($_REQUEST['sort_col']) ? $_REQUEST['sort_col'] : 'pending_count',
    'sort_dir'       => isset($_REQUEST['sort_dir']) ? $_REQUEST['sort_dir'] : 'DESC',
);

$rows = ecpr_getEmployeeMenuWiseRows($empId, $filters, $pendingData);

$empSlug = $empDetails ? preg_replace('/[^a-zA-Z0-9_-]+/', '_', $empDetails['fullname']) : (string)$empId;
$filename = 'employee_current_pending_menu_wise_' . $empSlug . '_' . date('Y-m-d') . '.csv';

header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: text/csv; charset=UTF-8");

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");

if ($empDetails) {
    fputcsv($out, array(
        'Employee Name', $empDetails['fullname'],
        'Employee Code', $empDetails['employee_code'],
        'Department', $empDetails['dept_name'],
        'Designation', $empDetails['designation'],
    ));
    fputcsv($out, array());
}

fputcsv($out, array(
    'Sl No.',
    'Module',
    'Approval / Pending Menu',
    'Menu ID',
    'Menu URL',
    'Current Pending Count',
));

$i = 1;
$totalPending = 0;
foreach ($rows as $row) {
    $cnt = (int)$row['pending_count'];
    $totalPending += $cnt;
    fputcsv($out, array(
        $i,
        $row['module'],
        $row['label'],
        $row['menu_id'],
        $row['url'],
        $cnt,
    ));
    $i++;
}

fputcsv($out, array('', '', '', '', 'TOTAL CURRENT PENDING', $totalPending));

fclose($out);
exit();
