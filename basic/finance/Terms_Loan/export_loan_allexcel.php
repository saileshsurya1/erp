<?php
// Download All Excel = all my loans (no tab / filter), all columns + approver trail columns
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

/* ===== CONFIG - CHECK AGAINST YOUR fin_loan_history TABLE ===== */
$menu_link  = 'viewloandetails.php';  // menu_link in master_menu that has the loan approval matrix
$h_table    = 'fin_loan_history';
$h_ref      = 'parent_id';
$h_status   = 'status';
$h_stage    = 'stage_no';
$h_approver = 'approved_by';
$h_remark   = 'sts_remark';
/* ============================================================== */

$sql = "SELECT flm.id, flm.reffno, po.organisation AS orgname, flm.orgid, flm.prj_id, flm.subprj_id,
               p.pname, sp.spname, flm.loan_category, flm.loan_type, flm.inst_type,
               bn.bankname AS bank_name, nf.nbfcname AS nbfc_name, flm.loan_accntno,
               flm.rcvamnt, flm.sancdate, flm.status, flm.stage_no, flm.userid
        FROM fin_loan_master flm
        LEFT JOIN prj_organisation po ON po.id = flm.orgid
        LEFT JOIN prj_project p ON p.id = flm.prj_id
        LEFT JOIN prj_subproject sp ON sp.id = flm.subprj_id
        LEFT JOIN fin_bankname bn ON bn.id = flm.bankname
        LEFT JOIN fin_nbfc nf ON nf.id = flm.nbfcname
        WHERE flm.userid = '" . mysqli_real_escape_string($con, $sessionid) . "'
        ORDER BY flm.id DESC";
$res = mysqli_query($con, $sql);
if (!$res) {
    die('Export query error: ' . mysqli_error($con));
}

$cols = ['SN', 'Ref No', 'Organization', 'Project', 'Sub Project', 'Category', 'Loan Type', 'Institution', 'Account No', 'Received Amount', 'Sanction Date', 'Status', 'Status Details', 'Status Remark'];

// approver trail headers (P-1_action_by, P-1_action_date, P-1_delay ...)
$maxApprover = getmaxapprover($con, $h_table, $h_approver, $h_ref, $h_status, $h_stage);
$apprHeads   = getApprovalCsvHeaders($maxApprover);

$menuid     = getMenuById($con, $menu_link);
$statusName = [0 => 'Pending', 1 => 'Approved', 2 => 'Pending', 3 => 'Recheck', 4 => 'Hold', 6 => 'Rejected'];

$html  = '<table border="1" cellspacing="0" cellpadding="4" style="border-collapse:collapse;font-family:Arial;font-size:11px;">';
$html .= '<thead><tr style="background:#222;color:#fff;">';
foreach ($cols as $c) {
    $html .= '<th>' . htmlspecialchars($c) . '</th>';
}
foreach ($apprHeads as $c) {
    $html .= '<th>' . htmlspecialchars($c) . '</th>';
}
$html .= '</tr></thead><tbody>';

$sn = 0;
while ($r = mysqli_fetch_object($res)) {
    $sn++;

    if ($r->status == '0' || $r->status == '2') {
        $dept_id = getdeptid($con, $r->userid);
        $stsDtls = payliststatuswith($con, $menuid, $r->stage_no, $r->status, $r->prj_id, $r->subprj_id, $dept_id, $r->rcvamnt, $r->userid, $h_table, $h_ref, $h_approver, $h_status, 'id', $r->id, $h_stage, $r->orgid);
    } else {
        $stsDtls = statuswithother($con, $h_table, $h_ref, $r->id, $r->status, $h_approver, $h_status);
    }
    $stsRemark = getstatus($con, $h_table, $h_ref, $r->id, $h_remark, $h_status);

    $institution = $r->inst_type;
    $instName = !empty($r->bank_name) ? $r->bank_name : $r->nbfc_name;
    if (!empty($instName)) $institution .= ' - ' . $instName;

    $row = [
        'SN'              => $sn,
        'Ref No'          => $r->reffno,
        'Organization'    => $r->orgname,
        'Project'         => !empty($r->pname) ? $r->pname : $r->prj_id,
        'Sub Project'     => !empty($r->spname) ? $r->spname : $r->subprj_id,
        'Category'        => $r->loan_category,
        'Loan Type'       => $r->loan_type,
        'Institution'     => $institution,
        'Account No'      => $r->loan_accntno,
        'Received Amount' => number_format((float)$r->rcvamnt, 2, '.', ''),
        'Sanction Date'   => !empty($r->sancdate) ? date('d-m-Y', strtotime($r->sancdate)) : '',
        'Status'          => $statusName[(int)$r->status] ?? '',
        'Status Details'  => strip_tags((string)$stsDtls),
        'Status Remark'   => strip_tags((string)$stsRemark)
    ];

    $html .= '<tr>';
    foreach ($cols as $c) {
        $style = ($c === 'Account No') ? ' style="mso-number-format:\'\@\';"' : '';
        $align = ($c === 'Received Amount') ? ' align="right"' : '';
        $html .= '<td' . $style . $align . '>' . htmlspecialchars((string)$row[$c]) . '</td>';
    }

    // approver trail data for this loan
    if ($maxApprover > 0) {
        $trail    = getApprover_delay($con, $h_table, $h_ref, $h_status, $h_stage, $h_approver, $h_date, $r->id);
        $apprData = getApprovalCsvData($trail, $maxApprover);
        foreach ($apprData as $v) {
            $html .= '<td>' . htmlspecialchars((string)$v) . '</td>';
        }
    }
    $html .= '</tr>';
}
if ($sn == 0) {
    $html .= '<tr><td colspan="' . (count($cols) + count($apprHeads)) . '" align="center">No records found</td></tr>';
}
$html .= '</tbody></table>';

$filename = 'Loan_Details_ALL_' . date('Ymd_His');
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
header('Pragma: no-cache');
header('Expires: 0');
echo "\xEF\xBB\xBF" . '<html><head><meta charset="utf-8"></head><body>' . $html . '</body></html>';
exit;
