<?php
ob_start();                      // must be the very first line
ini_set('display_errors', '0');  // warnings must not enter the CSV file

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") {
  session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

$query   = isset($_POST['query']) ? $_POST['query'] : '';
$colsRaw = isset($_POST['cols']) ? $_POST['cols'] : '';
$cols    = array_filter(explode(',', $colsRaw), 'strlen');
$pgType  = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';

if (stripos(trim($query), 'SELECT x.*') !== 0 || stripos($query, 'FROM debtor_details x') === false) {
  die('Invalid request');
}

// pending tab => export only rows where the logged-in user is the current approver
$isPending = (stripos($query, 'x.status IN (-1,0,2)') !== false) || ($pgType === 'pending');

$url = 'master_fin/customer/debtor_details/approve_debtor_details.php?type=pending';
$table = "debtor_details_history"; $fieldname = "dd_id"; $refcolmn = "status"; $getfield = "remark";
$hstg_nm = "stage_no"; $dtlsapprovercol = "created_by"; $group_id_nm = "group_id";
$maintable = 'debtor_details'; $maintbl_status = 'status'; $maintbl_stage = 'stage_no';
$menuid = getMenuById($con, $url);
$changeType = [1 => 'PAN', 2 => 'GSTIN', 3 => 'PAN & GSTIN'];

$heads = ['SL.NO', 'Organisation', 'Debtor', 'Debtor Req. No.', 'Project', 'Sub Project', 'Change Type', 'Old PAN', 'Old GSTIN', 'New PAN', 'New GSTIN', 'Created By', 'Created On', 'Status', 'Status Details', 'Stage Remark'];

// only un-hidden columns
$show = [];
foreach ($cols as $c) {
  if ($c >= 0 && $c < count($heads)) $show[] = (int) $c;
}
if (!$show) $show = array_keys($heads);
sort($show);

$result = mysqli_query($con, $query);
if (!$result) die('SQL Error: ' . mysqli_error($con));

// throw away anything printed so far (BOM, spaces, warnings)
while (ob_get_level()) { ob_end_clean(); }

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="Approve_Debtor_Details_Excel_' . time() . '.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");

// heading row (visible columns only)
$headRow = [];
foreach ($show as $i) { $headRow[] = $heads[$i]; }
fputcsv($out, $headRow);

$sl = 1;
while ($f = mysqli_fetch_object($result)) {
  $refid = $f->id; $stat = $f->status; $empid = $f->created_by; $stage_no = $f->stage_no;
  // same values as the listing (approve_debtor_details_ajax.php)
  $project_id = 0; $subproj_id = 0; $org_id = (int) $f->org_id;
  $deptid = getdeptid($con, $empid);

  $group_id = getDbResult($con, $group_id_nm, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1");

  // pending tab: only rows where the logged-in user is the current approver
  if ($isPending) {
    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, 0, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, 0, $group_id_nm, $group_id);
    $approver_values = explode(',', (string) $employeeid);
    if (!in_array($sessionid, $approver_values)) {
      continue;
    }
  }

  $created_on = (!empty($f->created_date) && $f->created_date != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($f->created_date)) : 'NA';
  $stage_remark = getDbResult($con, $getfield, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1");
  if (!$stage_remark) $stage_remark = 'Not Available';
  $status_txt = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

  if (in_array((string) $stat, ['-1', '0', '2'], true)) {
    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, 0, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $org_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage);
  } else {
    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
  }

  $ct = isset($changeType[$f->change_type]) ? $changeType[$f->change_type] : 'NA';

  $row = [
    $sl++,
    $f->org_name ?: 'NA',
    $f->debtor_name ?: 'NA',
    $f->deb_req ?: 'NA',
    $f->project_name ?: 'NA',
    $f->subproject_name ?: 'NA',
    $ct,
    $f->old_pan ?: 'NA',
    $f->old_gstin ?: 'NA',
    $f->pan_number ?: 'NA',
    $f->gstin_number ?: '-',
    $f->created_by_name ?: 'Not Available',
    $created_on,
    $status_txt,
    $data,
    $stage_remark
  ];

  // write only the visible columns
  $line = [];
  foreach ($show as $i) { $line[] = $row[$i]; }
  fputcsv($out, $line);
}

fclose($out);
exit;