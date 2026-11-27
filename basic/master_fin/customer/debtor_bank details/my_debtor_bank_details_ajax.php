<?php
// Ajax for MY tabs (my_debtor_bank_details.php)
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") session_start();

// DEBUG: shows the real PHP / MySQL error in the table instead of a blank 500 (remove after it works)
mysqli_report(MYSQLI_REPORT_OFF);
set_exception_handler(function ($e) {
  echo json_encode(["tbl" => '<tr><td colspan="20" style="color:red;text-align:left;">' . htmlspecialchars($e->getMessage()) . ' (line ' . $e->getLine() . ' in ' . basename($e->getFile()) . ')</td></tr>', "tbl1" => '', "pgHtml" => '']);
}); 

/* ---------- Table / column settings ---------- */
$url             = 'master_fin/customer/debtor_bank_details/approve_debtor_bank_details.php'; // approval menu url
$table           = "debtor_bank_details_history";  // approval history table
$fieldname       = "dd_id";                   // history -> debtor_bank_details.id
$refcolmn        = "status";
$getfield        = "remark";
$hstg_nm         = "stage_no";
$dtlsapprovercol = "created_by";              // history row creator = approver
$group_id_nm     = "group_id";
$maintable       = 'debtor_bank_details';
$maintbl_status  = 'status';
$maintbl_stage   = 'stage_no';

// 19 fixed columns + Operations
$totalCols = 20;
/* --------------------------------------------- */

$limit   = max(1,  (int) ($_POST['limit'] ?? 10));
$pp      =  (int) ($_POST['page'] ?? 0);
$page    = ($pp > 1) ? $pp : 1;
$start   = ($page - 1) * $limit;
$query   = $_POST['query'];
$pg_type = $_POST['pg_type'] ?? '';
$menuid  = getMenuById($con, $url);

$colors = [
  '-1' => ['--bg-clr:#fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'color:#cf8e09'],
  '0'  => ['--bg-clr:#fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'color:#cf8e09'],
  '1'  => ['--bg-clr:#4ee1043d;--font-clr-white-rglr:#419f0f;--width100', 'color:#419f0f'],
  '3'  => ['--bg-clr:#f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'color:#ed063ed6'],
  '6'  => ['--bg-clr:#f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'color:red'],
];
$defColor = ['--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'color:#696cff'];

$check = mysqli_query($con, $query);
if (!$check) {
  // query failed -> show MySQL error in the table
  echo json_encode(["tbl" => '<tr><td colspan="' . $totalCols . '" style="color:red;text-align:left;">SQL Error: ' . htmlspecialchars(mysqli_error($con)) . '</td></tr>', "tbl1" => '', "pgHtml" => '']);
  exit;
}
$total_data = mysqli_num_rows($check);
$statement  = mysqli_query($con, $query . " LIMIT $start, $limit");
$output     = "";
$sl         = $start + 1;

if ($total_data > 0) {
  while ($f = mysqli_fetch_object($statement)) {
    $refid  = $f->id;
    $stat   = $f->status;
    $empid  = $f->created_by;
    $stage_no   = $f->stage_no;
  $project_id = $f->project_id ?? 0;   // project id
    $subproj_id = $f->subproj_id ?? 0;   // sub project id
    $org_id     = $f->org_id ?? 0;
    $amount     = 0;
    $deptid     = getdeptid($con, $empid);

    $created_on   = !empty($f->created_date) ? date('d-m-Y H:i:s', strtotime($f->created_date)) : 'NA';
    $stage_remark = getDbResult($con, $getfield, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1") ?: 'Not Available';
    $group_id     = getDbResult($con, $group_id_nm, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1");
    $status_txt   = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

  
    $data = in_array($stat, [-1, 0, 2])
      ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $org_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
      : statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);

    $c = $colors[$stat] ?? $defColor;

    // NOTE: the <td> order must match the <th> order in my_debtor_bank_details.php exactly
    $output .= '<tr class="text-center">
      <td>' . $sl++ . '</td>
      <td>' . htmlspecialchars($f->org_name ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->debtor_name ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->req_no ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->project_name ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->subproject_name ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->old_account_no ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->old_banknm ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->old_branchnam ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->old_domtic_ifsc ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->new_account_no ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->new_banknm ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->new_branchnam ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->new_domtic_ifsc ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->created_by_name ?: 'Not Available') . '</td>
      <td>' . $created_on . '</td>
      <td><span class="badgepending" style="' . $c[0] . '">' . $status_txt . '</span></td>
      <td><span style="' . $c[1] . '"><b>' . $data . '</b></span></td>
      <td>' . htmlspecialchars($stage_remark) . '</td>
      <td style="white-space:nowrap;">'
      . (($stat == 3 || $stat == 0) ? '<a href="add_debtor_bank_details.php?id=' . $refid . '" class="btn btn-warning btn-xs mr-1"><i class="fa fa-pencil"></i> Edit</a>' : '')
      . '<a href="view_debtor_bank_details.php?id=' . $refid . '&type=' . $pg_type . '" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View</a>
      </td></tr>';
  }
} else {
  $output = '<tr><td colspan="' . $totalCols . '" style="color:red;"><center>Record Not Found</center></td></tr>';
}

/* ---------- Pagination ---------- */
$end         = min($start + $limit, $total_data);
$total_links =  ceil($total_data / $limit);
$pages = '';
for ($p = 1; $p <= $total_links; $p++) {
  $pages .= '<li class="page-item ' . ($p == $page ? 'active' : '') . '"><a class="page-link" href="javascript:void(0)" data-page_number="' . $p . '" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
}
$prev = '<li class="page-item ' . ($page <= 1 ? 'disabled' : '') . '"><a class="page-link" href="javascript:void(0)" onClick="' . ($page > 1 ? 'navPage(' . ($page - 1) . ')' : '') . '">Previous</a></li>';
$next = '<li class="page-item ' . ($page >= $total_links ? 'disabled' : '') . '"><a class="page-link" href="javascript:void(0)" onClick="' . ($page < $total_links ? 'navPage(' . ($page + 1) . ')' : '') . '">Next</a></li>';

$pgHtml = '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">Showing ' . ($total_data > 0 ? $start + 1 : 0) . " to $end of $total_data entries" . '</div>
  <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right"><div class="pagination-container"><nav><ul class="pagination">' . $prev . $pages . $next . '</ul></nav></div></div>';

echo json_encode(["tbl" => $output, "tbl1" => '', "pgHtml" => $pgHtml]);
exit;
?>