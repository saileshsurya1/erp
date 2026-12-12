<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('current_pending_helper.php');

$filters = array(
    'emp_id'         => isset($_REQUEST['emp_id']) ? $_REQUEST['emp_id'] : '',
    'dept_id'        => isset($_REQUEST['dept_id']) ? $_REQUEST['dept_id'] : '',
    'module_name'    => isset($_REQUEST['module_name']) ? $_REQUEST['module_name'] : '',
    'menu_key'       => isset($_REQUEST['menu_key']) ? $_REQUEST['menu_key'] : '',
    'pending_filter' => isset($_REQUEST['pending_filter']) ? $_REQUEST['pending_filter'] : 'all',
    'emp_status'     => isset($_REQUEST['emp_status']) ? $_REQUEST['emp_status'] : '1',
    'search'         => isset($_REQUEST['search']) ? $_REQUEST['search'] : '',
    'sort_col'       => isset($_REQUEST['sort_col']) ? $_REQUEST['sort_col'] : 'total_pending',
    'sort_dir'       => isset($_REQUEST['sort_dir']) ? $_REQUEST['sort_dir'] : 'DESC',
);

$pendingData = ecpr_computeCurrentPendingData($con, $filters['module_name'], $filters['menu_key'], false);
$menusByKey = $pendingData['menus_by_key'];
$rows = ecpr_getEmployeePendingRows($con, $filters, $pendingData);

$filename = 'employee_wise_current_pending_report_' . date('Y-m-d') . '.csv';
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
    'Pending Menus Count',
    'Total Current Pending Count',
    'Menu-Wise Current Pending Breakdown',
);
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
        $row['pending_menus'],
        $row['total_pending'],
        ecpr_formatMenuBreakdownText($row['menu_counts'], $menusByKey),
    );
    fputcsv($out, $line);
    $i++;
}

fclose($out);
exit();
