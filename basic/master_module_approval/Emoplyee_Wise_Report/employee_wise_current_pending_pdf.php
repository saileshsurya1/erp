<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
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

$grandPending = 0;
foreach ($rows as $r) {
    $grandPending += (int)$r['total_pending'];
}

$mpdf = new mPDF(
    'c',
    'A4-L',
    9,
    'Calibri',
    8,
    8,
    14,
    12,
    5,
    5,
    'L'
);
$mpdf->SetHTMLHeader('<div style="text-align:center;font-weight:bold;font-size:12px;">EMPLOYEE WISE CURRENT PENDING COUNT (MENU WISE) REPORT</div>');
$mpdf->setFooter('Generated on ' . date('d-m-Y h:i A') . ' | Page {PAGENO} of {nbpg}');

ob_start();
?>
<div>
    <p style="font-size:10px;margin:0 0 8px 0;">
        <b>Total Employees:</b> <?php echo count($rows); ?> |
        <b>Total Current Pending Approvals:</b> <?php echo $grandPending; ?> |
        <b>Snapshot Time:</b> <?php echo htmlspecialchars(isset($pendingData['refreshed_label']) ? $pendingData['refreshed_label'] : date('d-m-Y h:i:s A')); ?>
    </p>
    <table>
        <thead>
            <tr>
                <th style="width:5%;">Sl No.</th>
                <th style="width:17%;">Employee Name</th>
                <th style="width:8%;">Code</th>
                <th style="width:12%;">Department</th>
                <th style="width:12%;">Designation</th>
                <th style="width:7%;">Status</th>
                <th style="width:7%;">Pending Menus</th>
                <th style="width:7%;">Total Pending</th>
                <th style="width:25%;">Menu-Wise Current Pending Breakdown</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rows)) {
                $i = 1;
                foreach ($rows as $row) {
                    $breakdownText = ecpr_formatMenuBreakdownText($row['menu_counts'], $menusByKey);
            ?>
                    <tr>
                        <td style="text-align:center;"><?php echo $i; ?></td>
                        <td><b><?php echo htmlspecialchars($row['fullname']); ?></b></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars(!empty($row['employee_code']) ? $row['employee_code'] : '-'); ?></td>
                        <td><?php echo htmlspecialchars(!empty($row['dept_name']) ? $row['dept_name'] : '-'); ?></td>
                        <td><?php echo htmlspecialchars(!empty($row['designation']) ? $row['designation'] : '-'); ?></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars(ewar_formatEmpStatusLabel($row['status'])); ?></td>
                        <td style="text-align:center;"><b><?php echo (int)$row['pending_menus']; ?></b></td>
                        <td style="text-align:center;"><b><?php echo (int)$row['total_pending']; ?></b></td>
                        <td><?php echo htmlspecialchars($breakdownText); ?></td>
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="9" style="text-align:center;color:red;"><b>NO RECORDS FOUND</b></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();

$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    table { border-collapse: collapse; width: 100%; font-size: 8px; font-family: Arial, sans-serif; }
    th, td { border: 1px solid #444; padding: 4px; vertical-align: middle; }
    th { background-color: #bce8f1; text-align: center; font-weight: bold; }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output('employee_wise_current_pending_report_' . date('Y-m-d') . '.pdf', 'D');
exit();
