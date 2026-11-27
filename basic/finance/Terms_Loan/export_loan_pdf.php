<?php
// Download PDF = current tab + current filters + only visible (unhidden) columns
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

$tab = $_POST['tab'] ?? 'all';

$f = [];
foreach (['from_date', 'to_date', 'reffno', 'orgid', 'prj_id', 'subprj_id', 'loan_category', 'loan_type', 'inst_type', 'bankname', 'nbfcname', 'amount', 'search'] as $k) {
    $f[$k] = mysqli_real_escape_string($con, trim($_POST[$k] ?? ''));
}

$where = " WHERE flm.userid = '" . mysqli_real_escape_string($con, $sessionid) . "'";
$tabs = [
    'pending'  => " AND flm.status IN ('0','2')",
    'approved' => " AND flm.status = '1'",
    'hold'     => " AND flm.status = '4'",
    'recheck'  => " AND flm.status = '3'",
    'reject'   => " AND flm.status = '6'"
];
if (isset($tabs[$tab])) {
    $where .= $tabs[$tab];
}
if ($f['from_date'] !== '') $where .= " AND DATE(flm.`sancdate`) >= '{$f['from_date']}'";
if ($f['to_date']   !== '') $where .= " AND DATE(flm.`sancdate`) <= '{$f['to_date']}'";
$eq = [
    'reffno' => 'reffno', 'orgid' => 'orgid', 'prj_id' => 'prj_id', 'subprj_id' => 'subprj_id',
    'loan_category' => 'loan_category', 'loan_type' => 'loan_type', 'inst_type' => 'inst_type',
    'bankname' => 'bankname', 'nbfcname' => 'nbfcname', 'amount' => 'rcvamnt'
];
foreach ($eq as $key => $col) {
    if ($f[$key] !== '') $where .= " AND flm.`$col` = '{$f[$key]}'";
}
if ($f['search'] !== '') {
    $s = $f['search'];
    $where .= " AND (flm.`reffno` LIKE '%$s%' OR po.`organisation` LIKE '%$s%' OR flm.`loan_category` LIKE '%$s%' OR flm.`loan_type` LIKE '%$s%' OR flm.`inst_type` LIKE '%$s%' OR bn.`bankname` LIKE '%$s%' OR nf.`nbfcname` LIKE '%$s%' OR flm.`loan_accntno` LIKE '%$s%')";
}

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
        $where ORDER BY flm.id DESC";
$res = mysqli_query($con, $sql);
if (!$res) {
    die('Export query error: ' . mysqli_error($con));
}

// visible columns only
$allHeaders = ['SN', 'Ref No', 'Organization', 'Project', 'Sub Project', 'Category', 'Loan Type', 'Institution', 'Account No', 'Received Amount', 'Sanction Date', 'Status', 'Status Details', 'Status Remark'];
$posted = json_decode($_POST['columns'] ?? '[]', true);
$cols = [];
foreach ($allHeaders as $h) {
    if (is_array($posted) && in_array($h, $posted)) $cols[] = $h;
}
if (empty($cols)) $cols = $allHeaders;

$menuid     = getMenuById($con, $menu_link);
$statusName = [0 => 'Pending', 1 => 'Approved', 2 => 'Pending', 3 => 'Recheck', 4 => 'Hold', 6 => 'Rejected'];

$html  = '<table border="1" cellspacing="0" cellpadding="4" width="100%" style="border-collapse:collapse;font-family:Arial;font-size:10px;">';
$html .= '<thead><tr style="background:#222;color:#fff;">';
foreach ($cols as $c) {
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
        'Received Amount' => number_format((float)$r->rcvamnt, 2),
        'Sanction Date'   => !empty($r->sancdate) ? date('d-m-Y', strtotime($r->sancdate)) : '',
        'Status'          => $statusName[(int)$r->status] ?? '',
        'Status Details'  => strip_tags((string)$stsDtls),
        'Status Remark'   => strip_tags((string)$stsRemark)
    ];

    $html .= '<tr>';
    foreach ($cols as $c) {
        $align = ($c === 'Received Amount') ? ' align="right"' : '';
        $html .= '<td' . $align . '>' . htmlspecialchars((string)$row[$c]) . '</td>';
    }
    $html .= '</tr>';
}
if ($sn == 0) {
    $html .= '<tr><td colspan="' . count($cols) . '" align="center">No records found</td></tr>';
}
$html .= '</tbody></table>';

$filename = 'Loan_Details_' . date('Ymd_His');
$pdfHtml  = '<h3 style="font-family:Arial;text-align:center;">My Loan Details List</h3>' . $html;

// mPDF (if installed in your project)
@include_once('../../vendor/autoload.php');
if (class_exists('\Mpdf\Mpdf')) {
    $mpdf = new \Mpdf\Mpdf(['orientation' => 'L', 'format' => 'A4']);
    $mpdf->WriteHTML($pdfHtml);
    $mpdf->Output($filename . '.pdf', 'D');
    exit;
}

// fallback: print-ready page, choose "Save as PDF" in the print dialog
echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' . $filename . '</title>
      <style>@page{size:A4 landscape;margin:8mm}</style></head><body>' . $pdfHtml .
    '<script>window.onload=function(){window.print();}</script></body></html>';
exit;
