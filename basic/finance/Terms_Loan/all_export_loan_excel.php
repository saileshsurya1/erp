<?php
ob_start();
ini_set('display_errors', '0');
mysqli_report(MYSQLI_REPORT_OFF);
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

$query = $_POST['query'] ?? '';
if (stripos(trim($query), 'SELECT flm.id, flm.reffno') !== 0 || strpos($query, ';') !== false || strpos($query, '--') !== false)
  die('Invalid request');

$table = 'fin_loan_history';
$fieldname = 'parent_id';
$statuscol = 'status';
$stage_nm = 'stage_no';
$getfield_id = 'approved_by';
$hdate = 'approve_date'; // $hdate = history action date column
$menuid = getMenuById($con, 'finance/Terms_Loan/pending_term_loan.php');
$statusList = ['0' => 'Pending', '1' => 'Approved', '2' => 'Pending', '3' => 'Recheck', '4' => 'Hold', '6' => 'Reject'];
$maxApprover = getmaxapprover($con, $table, $getfield_id, $fieldname, $statuscol, $stage_nm);
$maxStage = getmaxStage($con, $table, $stage_nm);

// visible column indexes (0-13 fixed columns, 14+ delay stage columns, last = Action)
$cols = trim($_POST['cols'] ?? '');
$sel = $cols === '' ? range(0, 13 + $maxStage) : array_map('intval', explode(',', $cols));
$withDelay = count(array_filter($sel, fn($i) => $i >= 14 && $i < 14 + $maxStage)) > 0;
$keep = array_flip($sel);

$heads = array_intersect_key(['SN', 'Ref No', 'Organization', 'Project', 'Sub Project', 'Category', 'Loan Type', 'Institution', 'Account No', 'Received Amount', 'Sanction Date', 'Status', 'Status Details', 'Status Remark'], $keep);
if ($withDelay)
  $heads = array_merge($heads, getApprovalCsvHeaders($maxApprover));

$result = mysqli_query($con, $query);
if (!$result)
  die('SQL Error: ' . mysqli_error($con));
while (ob_get_level()) {
  ob_end_clean();
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="All_Loan_Details_Excel_' . time() . '.csv"');
header('Pragma: no-cache');
header('Expires: 0');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, $heads);

$sl = 1;
while ($f = mysqli_fetch_object($result)) {
  $id = (int) $f->id;
  $stat = (string) $f->status;
  $stage_no = $f->stage_no;
  $empid = $f->userid;
  $prj_id = $f->prj_id;
  $subprj_id = $f->subprj_id;
  $org_id = $f->orgid;
  $prj_name = getDbResult($con, 'pname', 'prj_project', "id='" . mysqli_real_escape_string($con, $prj_id) . "'") ?: '';
  $sub_name = getDbResult($con, 'spname', 'prj_subproject', "id='" . mysqli_real_escape_string($con, $subprj_id) . "'") ?: '';
  $institution = strtoupper(trim($f->inst_type ?? '')) == 'BANK' ? ($f->bank_name ?? '') : ($f->nbfc_name ?? '');
  $sanc = (!empty($f->sancdate) && $f->sancdate != '0000-00-00') ? date('d-m-Y', strtotime($f->sancdate)) : 'Not Available';
  $deptid = getdeptid($con, $empid);
  $groupid = getDbResult($con, 'group_id', $table, "$fieldname='$id' ORDER BY id DESC LIMIT 1");
  $data = ($stat == '0' || $stat == '2')
    ? payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, '', $empid, $table, $fieldname, $getfield_id, $statuscol, 'id', $id, $stage_nm, $org_id, 'group_id', $groupid, 'fin_loan_master', 'status', 'stage_no')
    : statuswithother($con, $table, $fieldname, $id, $stat, $getfield_id, $statuscol);
  $remark = getapprovalremark($con, $menuid, $table, $id, $stage_no, $fieldname, $stage_nm, $statuscol, '');

  $row = [$sl++, $f->reffno, $f->orgname, $prj_name, $sub_name, $f->loan_category, $f->loan_type, $institution, $f->loan_accntno, number_format((float) $f->rcvamnt, 2, '.', ''), $sanc, $statusList[$stat] ?? 'Not Available', is_array($data) ? implode(' ', $data) : $data, is_array($remark) ? implode(' ', $remark) : $remark];
  $row = array_intersect_key($row, $keep);

  if ($withDelay) {
    $approver_array = getApprover_delay($con, $table, $fieldname, $statuscol, $stage_nm, $getfield_id, $hdate, $id);
    $row = array_merge($row, getApprovalCsvData($approver_array, $maxApprover));
  }
  fputcsv($out, $row);
}
fclose($out);
exit;
