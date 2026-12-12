<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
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

$mpdf = new mPDF(
    'c',
    'A3-L',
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
$mpdf->SetHTMLHeader('<div style="text-align:center;font-weight:bold;font-size:12px;">EMPLOYEE WISE SET APPROVAL COUNT REPORT</div>');
$mpdf->setFooter('Generated on ' . date('d-m-Y h:i A') . ' | Page {PAGENO} of {nbpg}');

ob_start();
?>
<div>
    <p style="font-size:10px;margin:0 0 8px 0;">
        <b>Total Employees:</b> <?php echo count($rows); ?> |
        <b>Generated On:</b> <?php echo date('d-m-Y h:i A'); ?>
    </p>
    <table>
        <thead>
            <tr>
                <th>Sl No.</th>
                <th>Employee Name</th>
                <th>Code</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Status</th>
                <th>Total Menus</th>
                <th>Total Stages</th>
                <?php foreach ($positions as $abbr => $pname) { ?>
                    <th><?php echo htmlspecialchars($abbr); ?></th>
                <?php } ?>
                <th>Approval Types</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rows)) {
                $i = 1;
                foreach ($rows as $row) {
                    $typeParts = array();
                    foreach ($approvalTypes as $tCode => $tLabel) {
                        $tCnt = isset($row['type_menu_counts'][$tCode]) ? (int)$row['type_menu_counts'][$tCode] : 0;
                        if ($tCnt > 0) {
                            $typeParts[] = $tLabel . ': ' . $tCnt;
                        }
                    }
                    $typeStr = !empty($typeParts) ? implode(', ', $typeParts) : 'None';
            ?>
                    <tr>
                        <td style="text-align:center;"><?php echo $i; ?></td>
                        <td><b><?php echo htmlspecialchars($row['fullname']); ?></b></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars(!empty($row['employee_code']) ? $row['employee_code'] : '-'); ?></td>
                        <td><?php echo htmlspecialchars(!empty($row['dept_name']) ? $row['dept_name'] : '-'); ?></td>
                        <td><?php echo htmlspecialchars(!empty($row['designation']) ? $row['designation'] : '-'); ?></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars(ewar_formatEmpStatusLabel($row['status'])); ?></td>
                        <td style="text-align:center;"><b><?php echo (int)$row['total_menus']; ?></b></td>
                        <td style="text-align:center;"><?php echo (int)$row['total_stages']; ?></td>
                        <?php foreach (array_keys($positions) as $abbr) { ?>
                            <td style="text-align:center;"><?php echo isset($row['pos_menu_counts'][$abbr]) ? (int)$row['pos_menu_counts'][$abbr] : 0; ?></td>
                        <?php } ?>
                        <td><?php echo htmlspecialchars($typeStr); ?></td>
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="<?php echo 9 + count($positions); ?>" style="text-align:center;color:red;"><b>NO RECORDS FOUND</b></td>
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
$mpdf->Output('employee_wise_approval_report_' . date('Y-m-d') . '.pdf', 'D');
exit();
