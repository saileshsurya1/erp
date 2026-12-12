<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
require_once('approval_report_helper.php');

$empId = isset($_REQUEST['emp_id']) ? (int)$_REQUEST['emp_id'] : 0;
$empDetails = ($empId > 0) ? ewar_getEmployeeDetails($con, $empId) : null;
$context = ewar_loadApprovalContext($con);
$positions = $context['positions'];
$approvalTypes = $context['approval_types'];

if ($empDetails) {
    $summary = ewar_computeEmployeeApprovals($empId, $context);
} else {
    $summary = array(
        'total_menus'        => 0,
        'total_stages'       => 0,
        'pos_menu_counts'    => array(),
        'type_menu_counts'   => array(),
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
$empTitle = $empDetails ? htmlspecialchars($empDetails['fullname']) : 'Unknown Employee';
$mpdf->SetHTMLHeader('<div style="text-align:center;font-weight:bold;font-size:12px;">EMPLOYEE APPROVAL MENU DETAILS - ' . strtoupper($empTitle) . '</div>');
$mpdf->setFooter('Generated on ' . date('d-m-Y h:i A') . ' | Page {PAGENO} of {nbpg}');

ob_start();
?>
<div>
    <?php if ($empDetails) { ?>
        <table style="margin-bottom:8px;">
            <tr>
                <td><b>Employee Name:</b> <?php echo htmlspecialchars($empDetails['fullname']); ?></td>
                <td><b>Code:</b> <?php echo htmlspecialchars(!empty($empDetails['employee_code']) ? $empDetails['employee_code'] : 'N/A'); ?></td>
                <td><b>Designation:</b> <?php echo htmlspecialchars(!empty($empDetails['hr_position']) ? $empDetails['hr_position'] : (!empty($empDetails['designation']) ? $empDetails['designation'] : 'N/A')); ?></td>
                <td><b>Department:</b> <?php echo htmlspecialchars(!empty($empDetails['dept_name']) ? $empDetails['dept_name'] : 'N/A'); ?></td>
                <td><b>Status:</b> <?php echo htmlspecialchars(ewar_formatEmpStatusLabel($empDetails['status'])); ?></td>
                <td><b>Assigned Positions:</b> <?php echo count($summary['held_position_rows']); ?></td>
                <td><b>Total Pending Menus:</b> <?php echo (int)$summary['total_menus']; ?></td>
                <td><b>Total Stages:</b> <?php echo (int)$summary['total_stages']; ?></td>
            </tr>
            <tr>
                <td colspan="8">
                    <b>Position Counts:</b>
                    <?php
                    $pParts = array();
                    foreach ($positions as $abbr => $pname) {
                        $c = isset($summary['pos_menu_counts'][$abbr]) ? (int)$summary['pos_menu_counts'][$abbr] : 0;
                        if ($c > 0) {
                            $pParts[] = $abbr . ': ' . $c;
                        }
                    }
                    echo htmlspecialchars(!empty($pParts) ? implode(' | ', $pParts) : 'None');
                    ?>
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                    <b>Approval Type Counts:</b>
                    <?php
                    $tParts = array();
                    foreach ($approvalTypes as $tCode => $tLabel) {
                        $c = isset($summary['type_menu_counts'][$tCode]) ? (int)$summary['type_menu_counts'][$tCode] : 0;
                        if ($c > 0) {
                            $tParts[] = $tLabel . ': ' . $c;
                        }
                    }
                    echo htmlspecialchars(!empty($tParts) ? implode(' | ', $tParts) : 'None');
                    ?>
                </td>
            </tr>
        </table>
    <?php } ?>

    <h4 style="margin:6px 0 4px 0;font-size:10px;">Assigned Positions / Authorities</h4>
    <table style="margin-bottom:10px;">
        <thead>
            <tr>
                <th>Sl No.</th>
                <th>Position Code</th>
                <th>Position Name</th>
                <th>Assigned Scope / Entity</th>
                <th>Details / Menu / Employees</th>
                <th>Assigned By</th>
                <th>Assigned On</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($heldRows)) {
                $p = 1;
                foreach ($heldRows as $hRow) {
            ?>
                    <tr>
                        <td style="text-align:center;"><?php echo $p; ?></td>
                        <td style="text-align:center;"><b><?php echo htmlspecialchars($hRow['abbr']); ?></b></td>
                        <td><?php echo htmlspecialchars($hRow['position_name']); ?></td>
                        <td><?php echo htmlspecialchars($hRow['scope_label']); ?></td>
                        <td><?php echo htmlspecialchars($hRow['extra_details']); ?></td>
                        <td><?php echo htmlspecialchars($hRow['assigned_by']); ?></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars($hRow['assigned_on']); ?></td>
                    </tr>
                <?php $p++;
                }
            } else { ?>
                <tr>
                    <td colspan="7" style="text-align:center;color:red;"><b>NO ASSIGNED POSITIONS / AUTHORITIES FOUND</b></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <h4 style="margin:6px 0 4px 0;font-size:10px;">Approval / Pending Menus &amp; Stages</h4>
    <table>
        <thead>
            <tr>
                <th>Sl No.</th>
                <th>Module</th>
                <th>Sub-Module</th>
                <th>Pending / Approval Menu</th>
                <th>Cash Range</th>
                <th>Stage No.</th>
                <th>Stage Name</th>
                <th>Approval Type</th>
                <th>Position / Role</th>
                <th>Position Scope / Details</th>
                <th>TAT</th>
                <th>Remark / Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rows)) {
                $i = 1;
                foreach ($rows as $row) {
                    $roleText = $row['role_abbr'] . ' - ' . $row['role_name'];
                    if ($row['group_id'] != '') {
                        $roleText .= ' (Group ' . $row['group_id'] . ')';
                    }
            ?>
                    <tr>
                        <td style="text-align:center;"><?php echo $i; ?></td>
                        <td><?php echo htmlspecialchars($row['module_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['sub_module_name']); ?></td>
                        <td><b><?php echo htmlspecialchars($row['menu_name']); ?></b></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars($row['cash_range']); ?></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars($row['stage_no_label']); ?></td>
                        <td><?php echo htmlspecialchars($row['stage_name']); ?></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars($row['approval_type_label']); ?></td>
                        <td><?php echo htmlspecialchars($roleText); ?></td>
                        <td><?php echo htmlspecialchars($row['scope_details']); ?></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars($row['tat']); ?></td>
                        <td><?php echo htmlspecialchars($row['remarks']); ?></td>
                    </tr>
                <?php $i++;
                }
            } else { ?>
                <tr>
                    <td colspan="12" style="text-align:center;color:red;"><b>NO APPROVAL MENU ASSIGNMENTS FOUND</b></td>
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
$safeEmpName = $empDetails ? preg_replace('/[^A-Za-z0-9_-]+/', '_', $empDetails['fullname']) : 'employee';
$mpdf->Output('employee_approval_details_' . $safeEmpName . '_' . date('Y-m-d') . '.pdf', 'D');
exit();
