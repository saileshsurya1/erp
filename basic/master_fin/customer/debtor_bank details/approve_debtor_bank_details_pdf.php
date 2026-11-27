<?php
ob_start();

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") session_start();

// mPDF autoload: dev path first, then local paths
$autoloadPaths = [
   __DIR__ . '/../../../mpdf/mpdf/vendor/autoload.php',
  __DIR__ . '/../../../mpdf/vendor/autoload.php',
  __DIR__ . '/../../../vendor/autoload.php'
]; 

$autoloadFound = false;
foreach ($autoloadPaths as $p) {
  if (file_exists($p)) { require_once $p; $autoloadFound = true; break; }
}
if (!$autoloadFound) { die('mPDF autoload not found.'); }

$query   = isset($_POST['query']) ? $_POST['query'] : '';
$colsRaw = isset($_POST['cols']) ? $_POST['cols'] : '';
$cols    = array_filter(explode(',', $colsRaw), 'strlen');

if (stripos(trim($query), 'SELECT x.*') !== 0 || stripos($query, 'FROM debtor_bank_details x') === false || strpos($query, ';') !== false) {
  die('Invalid request');
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$pg_type = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';
$approver_only = true;   // approve page: pending tab = only rows where the logged-in user is the current approver

$url = 'master_fin/customer/debtor_bank_details/approve_debtor_bank_details.php';
$table = "debtor_bank_details_history"; $fieldname = "dd_id"; $refcolmn = "status"; $getfield = "remark";
$hstg_nm = "stage_no"; $dtlsapprovercol = "created_by"; $group_id_nm = "group_id";
$maintable = 'debtor_bank_details'; $maintbl_status = 'status'; $maintbl_stage = 'stage_no';
$menuid = getMenuById($con, $url);

$heads = ['SL.NO', 'Organisation', 'Debtor', 'Req. No.', 'Project', 'Sub Project', 'Old Account No', 'Old Bank Name', 'Old Branch', 'Old IFSC', 'New Account No', 'New Bank Name', 'New Branch', 'New IFSC', 'Created By', 'Created On', 'Status', 'Status Details', 'Stage Remark'];

// only un-hidden columns
$show = [];
foreach ($cols as $c) {
  if ($c >= 0 && $c < count($heads)) $show[] = (int) $c;
}
if (!$show) $show = array_keys($heads);
sort($show);

$result = mysqli_query($con, $query);
if (!$result) die('SQL Error: ' . mysqli_error($con));

$html = '<table border="1" cellspacing="0" cellpadding="4" width="100%"><thead><tr>';
foreach ($show as $i) {
  $html .= '<th>' . htmlspecialchars($heads[$i]) . '</th>';
}
$html .= '</tr></thead><tbody>';

$sl = 1;
$rowsFound = 0;

while ($f = mysqli_fetch_object($result)) {
  $refid = $f->id; $stat = $f->status; $empid = $f->created_by; $stage_no = $f->stage_no;
  $project_id = isset($f->project_id) ? $f->project_id : 0;
  $subproj_id = isset($f->subproj_id) ? $f->subproj_id : 0;
  $org_id     = isset($f->org_id) ? $f->org_id : 0;
  $deptid = getdeptid($con, $empid);

  $group_id     = getDbResult($con, $group_id_nm, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1");

  // approve page, pending tab: only rows where the logged-in user is the current approver
  if ($approver_only && $pg_type === 'pending') {
    $emp = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, 0, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, 0, $group_id_nm, $group_id);
    if (!in_array($sessionid, explode(',', (string) $emp))) continue;
  }

  $created_on   = !empty($f->created_date) ? date('d-m-Y H:i:s', strtotime($f->created_date)) : 'NA';
  $stage_remark = getDbResult($con, $getfield, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1");
  if (!$stage_remark) $stage_remark = 'Not Available';
  $status_txt   = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

  if (in_array((string) $stat, ['-1', '0', '2'], true)) {
    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, 0, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $org_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage);
  } else {
    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
  }

  $row = [
    $sl++,
    $f->org_name ?: 'NA',
    $f->debtor_name ?: 'NA',
    $f->req_no ?: 'NA',
    $f->project_name ?: 'NA',
    $f->subproject_name ?: 'NA',
    $f->old_account_no ?: '-',
    $f->old_banknm ?: '-',
    $f->old_branchnam ?: '-',
    $f->old_domtic_ifsc ?: '-',
    $f->new_account_no ?: '-',
    $f->new_banknm ?: '-',
    $f->new_branchnam ?: '-',
    $f->new_domtic_ifsc ?: '-',
    $f->created_by_name ?: 'Not Available',
    $created_on,
    $status_txt,
    $data,
    $stage_remark
  ];

  $rowsFound++;
  $html .= '<tr>';
  foreach ($show as $i) {
    $html .= '<td>' . htmlspecialchars(trim(preg_replace('/\s+/', ' ', strip_tags((string) $row[$i])))) . '</td>';
  }
  $html .= '</tr>';
}
if ($rowsFound == 0) {
  $html .= '<tr><td colspan="' . count($show) . '" style="text-align:center;">Record Not Found</td></tr>';
}
$html .= '</tbody></table>';

$stylesheet = '
  <style>
    @page { margin: 10mm; }
    body { font-family: Arial, sans-serif; font-size: 8px; }
    table { border-collapse: collapse; width: 100%; }
    th { background-color: #bce8f1; font-weight: bold; text-align: center; vertical-align: middle; }
    th, td { border: 1px solid #000; padding: 3px; }
    td { vertical-align: top; }
  </style>
';

// clear anything printed so far
while (ob_get_level()) { ob_end_clean(); }

$tmp = sys_get_temp_dir() . '/mpdf_tmp';
if (!is_dir($tmp)) { mkdir($tmp, 0777, true); }

$mpdf = new \Mpdf\Mpdf([
  'mode' => 'c',
  'format' => 'A4',
  'default_font_size' => 8,
  'default_font' => 'Arial',
  'margin_left' => 10,
  'margin_right' => 10,
  'margin_top' => 16,
  'margin_bottom' => 16,
  'margin_header' => 9,
  'margin_footer' => 9,
  'orientation' => 'L',
  'tempDir' => $tmp
]);

$mpdf->SetHTMLHeader('<div style="text-align:center; font-size:14px; font-weight:bold; padding-bottom:5px;">APPROVE DEBTOR BANK DETAILS</div>');
$mpdf->SetHTMLFooter('<div style="text-align:center; font-size:9px;">Page {PAGENO}</div>');
$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output('Approve_Debtor_Bank_Details.pdf', 'D');
exit;
