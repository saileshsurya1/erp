<?php
ob_start();                      // must be the very first line
ini_set('display_errors', '0');  // warnings must not enter the CSV file

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") session_start();
mysqli_report(MYSQLI_REPORT_OFF);

$query = isset($_POST['query']) ? $_POST['query'] : '';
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

// approver delay columns
$maxApprover = getmaxapprover($con, $table, 'created_by', 'dd_id', 'status', 'stage_no');

$heads = ['SL.NO', 'Organisation', 'Debtor', 'Req. No.', 'Project', 'Sub Project', 'Old Account No', 'Old Bank Name', 'Old Branch', 'Old IFSC', 'New Account No', 'New Bank Name', 'New Branch', 'New IFSC', 'Created By', 'Created On', 'Status', 'Status Details', 'Stage Remark'];

// Excel = only the columns that are visible on the listing (column filter) + approver delay columns
$vis = [];
foreach (explode(',', isset($_POST['cols']) ? trim($_POST['cols']) : '') as $i) {
  if ($i !== '' && (int) $i >= 0 && (int) $i <= 18) $vis[(int) $i] = (int) $i;
}
$vis = $vis ? array_values($vis) : range(0, 18);
$headsVis = [];
foreach ($vis as $i) $headsVis[] = $heads[$i];
$headsVis = array_merge($headsVis, getApprovalCsvHeaders($maxApprover));

$result = mysqli_query($con, $query);
if (!$result) die('SQL Error: ' . mysqli_error($con));

// throw away anything printed so far (BOM, spaces, warnings)
while (ob_get_level()) { ob_end_clean(); }

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="approve_debtor_bank_details_' . time() . '.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, $headsVis);

// keep long account numbers as text in Excel (no 1.23E+11)
function txt($v) { return ($v === '' || $v === null || $v === '-') ? '-' : '="' . str_replace('"', '""', $v) . '"'; }

$sl = 1;
while ($f = mysqli_fetch_object($result)) {
  $refid = $f->id; $stat = $f->status; $empid = $f->created_by; $stage_no = $f->stage_no;
  $project_id = isset($f->project_id) ? $f->project_id : 0;
  $subproj_id = isset($f->subproj_id) ? $f->subproj_id : 0;
  $org_id     = isset($f->org_id) ? $f->org_id : 0;
  $deptid = getdeptid($con, $empid);
  $group_id = getDbResult($con, $group_id_nm, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1");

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
    txt($f->old_account_no),
    $f->old_banknm ?: '-',
    $f->old_branchnam ?: '-',
    $f->old_domtic_ifsc ?: '-',
    txt($f->new_account_no),
    $f->new_banknm ?: '-',
    $f->new_branchnam ?: '-',
    $f->new_domtic_ifsc ?: '-',
    $f->created_by_name ?: 'Not Available',
    $created_on,
    $status_txt,
    $data,
    $stage_remark
  ];

  $rowVis = [];
  foreach ($vis as $i) $rowVis[] = $row[$i];
  $row = $rowVis;

  // approver delay
  $approver_array = getApprover_delay($con, $table, 'dd_id', 'status', 'stage_no', 'created_by', 'created_on', $refid);
  $row = array_merge($row, getApprovalCsvData($approver_array, $maxApprover));

  fputcsv($out, $row);
}

fclose($out);
exit;
