<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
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
$totalPending = 0;
foreach ($rows as $r) {
    $totalPending += (int)$r['pending_count'];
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
$empTitle = $empDetails ? htmlspecialchars($empDetails['fullname']) : 'Unknown Employee';
$mpdf->SetHTMLHeader('<div style="text-align:center;font-weight:bold;font-size:12px;">EMPLOYEE CURRENT PENDING COUNT (MENU WISE) : ' . $empTitle . '</div>');
$mpdf->setFooter('Generated on ' . date('d-m-Y h:i A') . ' | Page {PAGENO} of {nbpg}');

ob_start();
?>
<div>
    <?php if ($empDetails) { ?>
        <table style="margin-bottom:10px;">
            <tr>
                <th style="width:15%;text-align:left;">Employee Name</th>
                <td style="width:35%;"><?php echo htmlspecialchars($empDetails['fullname']); ?></td>
                <th style="width:15%;text-align:left;">Employee Code</th>
                <td style="width:35%;"><?php echo htmlspecialchars(!empty($empDetails['employee_code']) ? $empDetails['employee_code'] : 'N/A'); ?></td>
            </tr>
            <tr>
                <th style="text-align:left;">Department</th>
                <td><?php echo htmlspecialchars(!empty($empDetails['dept_name']) ? $empDetails['dept_name'] : 'N/A'); ?></td>
                <th style="text-align:left;">Designation</th>
                <td><?php echo htmlspecialchars(!empty($empDetails['designation']) ? $empDetails['designation'] : 'N/A'); ?></td>
            </tr>
            <tr>
                <th style="text-align:left;">Menus Shown</th>
                <td><b><?php echo count($rows); ?></b></td>
                <th style="text-align:left;">Total Current Pending</th>
                <td><b><?php echo $totalPending; ?></b></td>
            </tr>
        </table>
    <?php } ?>

    <table>
        <thead>
            <tr>
                <th style="width:6%;">Sl No.</th>
                <th style="width:16%;">Module</th>
                <th style="width:34%;">Approval / Pending Menu</th>
                <th style="width:32%;">Menu URL</th>
                <th style="width:12%;">Pending Count</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rows)) {
                $i = 1;
                foreach ($rows as $row) { ?>
                    <tr>
                        <td style="text-align:center;"><?php echo $i; ?></td>
                        <td><?php echo htmlspecialchars($row['module']); ?></td>
                        <td><b><?php echo htmlspecialchars($row['label']); ?></b></td>
                        <td><?php echo htmlspecialchars($row['url']); ?></td>
                        <td style="text-align:center;"><b><?php echo (int)$row['pending_count']; ?></b></td>
                    </tr>
                <?php $i++;
                } ?>
                <tr>
                    <td colspan="4" style="text-align:right;font-weight:bold;">TOTAL CURRENT PENDING</td>
                    <td style="text-align:center;font-weight:bold;"><?php echo $totalPending; ?></td>
                </tr>
            <?php } else { ?>
                <tr>
                    <td colspan="5" style="text-align:center;color:red;"><b>NO RECORDS FOUND</b></td>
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
    table { border-collapse: collapse; width: 100%; font-size: 9px; font-family: Arial, sans-serif; }
    th, td { border: 1px solid #444; padding: 4px; vertical-align: middle; }
    th { background-color: #bce8f1; font-weight: bold; }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output('employee_current_pending_menu_wise_' . $empId . '_' . date('Y-m-d') . '.pdf', 'D');
exit();
