<?php
// Ajax for ALL debtor details (all_debtor_details.php)
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") session_start();

// Show the real MySQL / PHP error in the table instead of a blank "Error 500"
// (PHP 8.1+ throws mysqli exceptions by default). Remove after everything works.
mysqli_report(MYSQLI_REPORT_OFF);
set_exception_handler(function ($e) {
  echo json_encode(["tbl" => '<tr><td colspan="30" style="color:red;text-align:left;">' . htmlspecialchars($e->getMessage()) . ' (line ' . $e->getLine() . ' in ' . basename($e->getFile()) . ')</td></tr>', "tbl1" => '', "pgHtml" => '']);
});

/* ---------- Table / column settings ---------- */
$url             = 'master_fin/customer/debtor_details/approve_debtor_details.php?type=pending'; // approval menu url
$table           = "debtor_details_history";  // approval history table
$fieldname       = "dd_id";                   // history -> debtor_details.id
$refcolmn        = "status";
$getfield        = "remark";
$hstg_nm         = "stage_no";
$dtlsapprovercol = "created_by";              // history row creator = approver
$group_id_nm     = "group_id";
$maintable       = 'debtor_details';
$maintbl_status  = 'status';
$maintbl_stage   = 'stage_no';
 
// approver delay columns (same helpers as the rent approval page)
$histrytable     = "debtor_details_history";
$history_stage   = "stage_no";
$maxStage        = getmaxStage($con, $histrytable, $history_stage);

// 16 fixed columns + delay columns + Operations
$totalCols = 17 + (int) $maxStage;
/* --------------------------------------------- */

$limit   = max(1, (int) ($_POST['limit'] ?? 10));
$pp      = (int) ($_POST['page'] ?? 0);
$page    = ($pp > 1) ? $pp : 1;
$start   = ($page - 1) * $limit;
$query   = $_POST['query'];
$pg_type = $_POST['pg_type'] ?? '';
$menuid  = getMenuById($con, $url);

$changeType = [1 => 'PAN', 2 => 'GSTIN', 3 => 'PAN & GSTIN'];
$colors = [
  '-1' => ['--bg-clr:#fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'color:#cf8e09'],
  '0'  => ['--bg-clr:#fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'color:#cf8e09'],
  '2'  => ['--bg-clr:#fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'color:#cf8e09'],
  '1'  => ['--bg-clr:#4ee1043d;--font-clr-white-rglr:#419f0f;--width100', 'color:#419f0f'],
  '3'  => ['--bg-clr:#f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'color:#ed063ed6'],
];
$defColor = ['--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'color:#696cff'];

$check = mysqli_query($con, $query);
if (!$check) {
  echo json_encode(["tbl" => '<tr><td colspan="' . $totalCols . '" style="color:red;text-align:left;">SQL Error: ' . htmlspecialchars(mysqli_error($con)) . '</td></tr>', "tbl1" => '', "pgHtml" => '']);
  exit;
}
$total_data = mysqli_num_rows($check);
$statement  = mysqli_query($con, $query . " LIMIT $start, $limit");
$output     = "";
$sl         = $start + 1;

if ($total_data > 0) {
  while ($f = mysqli_fetch_object($statement)) {
    $refid      = $f->id;
    $stat       = $f->status;
    $empid      = $f->created_by;
    $stage_no   = $f->stage_no;
    // ids come from the joined tables (aliases created in the page query), so no column names needed here
    $project_id = $f->prj_id_val ?? 0;
    $subproj_id = $f->sub_id_val ?? 0;
    $org_id     = $f->org_id_val ?? 0;
    $amount     = 0; 
    $deptid     = getdeptid($con, $empid);

    $created_on   = !empty($f->created_date) ? date('d-m-Y H:i:s', strtotime($f->created_date)) : 'NA';
    $stage_remark = getDbResult($con, $getfield, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1") ?: 'Not Available';
    $group_id     = getDbResult($con, $group_id_nm, $table, "$fieldname='$refid' ORDER BY id DESC LIMIT 1");
    $status_txt   = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

    // pending (-1 / 0 / 2) -> pending-with-whom, otherwise approved / other text
    $data = in_array((string) $stat, ['-1', '0', '2'], true)
      ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $org_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
      : statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);

    $c = $colors[(string) $stat] ?? $defColor;

    // approver delay (same call as the rent approval page, debtor history columns)
    $history_fornid    = "dd_id";       // history -> debtor_details.id
    $histry_apvlid     = "created_by";  // history table: approver id
    $histry_act_status = "status";      // history table: action status
    $stagenocol        = "stage_no";    // history table: stage no
    $approve_dt        = "created_on";  // history table: action date
    $approver_array = getApprover_delay($con, $histrytable, $history_fornid, $histry_act_status, $stagenocol, $histry_apvlid, $approve_dt, $refid);

    // NOTE: the <td> order must match the <th> order in all_debtor_details.php exactly
    $output .= '<tr class="text-center">
      <td>' . $sl++ . '</td>
      <td>' . htmlspecialchars($f->org_name ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->debtor_name ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->deb_req ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->project_name ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->subproject_name ?: 'NA') . '</td>
      <td>' . ($changeType[$f->change_type] ?? 'NA') . '</td>
      <td>' . htmlspecialchars($f->old_pan ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->old_gstin ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->pan_number ?: 'NA') . '</td>
      <td>' . htmlspecialchars($f->gstin_number ?: '-') . '</td>
      <td>' . htmlspecialchars($f->created_by_name ?: 'Not Available') . '</td>
      <td>' . $created_on . '</td>
      <td><span class="badgepending" style="' . $c[0] . '">' . $status_txt . '</span></td>
      <td><span style="' . $c[1] . '"><b>' . $data . '</b></span></td>
      <td>' . htmlspecialchars($stage_remark) . '</td>'
      . getApprover_delay_dynamic_td($approver_array, $maxStage) .
      '<td style="white-space:nowrap;">
        <a href="view_debtor_details.php?id=' . $refid . '&type=' . $pg_type . '" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> View</a>
      </td></tr>';
  }
} else {
  $output = '<tr><td colspan="' . $totalCols . '" style="color:red;"><center>Record Not Found</center></td></tr>';
}
 
/* ---------- Pagination ---------- */
$end         = min($start + $limit, $total_data);
$total_links = ceil($total_data / $limit);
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