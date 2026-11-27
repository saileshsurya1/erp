<?php
// Ajax for APPROVE tabs (approve_debtor_bank_details.php) : pending / recheck / hold
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

if (!function_exists('breakWords')) {
  function breakWords($text, $limit = 2)
  {
    $words = explode(' ', $text);
    return implode('<br>', array_map(function ($chunk) {
      return implode(' ', $chunk);
    }, array_chunk($words, $limit)));
  }
}

if (session_id() == "") {
  session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
 
/* ---------------- paging ---------------- */
$limit = max(1,  ($_POST['limit'] ?? 10));
$pp = $_POST['page'] ?? '';
$page = ($pp &&  $pp > 1) ?  $pp : 1;
$start = ($page - 1) * $limit;

$query = $_POST['query'];
$pg_type = $_POST['pg_type'] ?? 'pending';

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

/* ---------------- approval settings (same names as the approve page) ---------------- */
$url = 'master_fin/customer/debtor_bank_details/approve_debtor_bank_details.php';
$menuid = getMenuById($con, $url);

$table = "debtor_bank_details_history"; // history table
$fieldname = "dd_id";           // history table -> parent id column
$refcolmn = "status";                       // history table -> approval status
$getfield = "remark";                      // history table -> remark column
$hstg_nm = "stage_no";                      // history table -> stage no
$dtlsapprovercol = "created_by";           // history table -> approver id
$group_id_nm = "group_id";
$maintable = 'debtor_bank_details';
$maintbl_status = 'status';
$maintbl_stage = 'stage_no';

// 19 fixed columns + Operations
$totalCols = 20;

$ColorOptions = [
  '-1' => ['style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
  '0' => ['style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
  '3' => ['style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'stage' => 'color:#ed063ed6'],
  '1' => ['style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100', 'stage' => 'color:#419f0f'],
  '6'  => ['--bg-clr:#f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'color:red'],
];
$default = ['style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'stage' => 'color:#696cff'];

$statement = mysqli_query($con, $query);
if (!$statement) {
  echo json_encode(["tbl" => '<tr><td colspan="' . $totalCols . '" style="color:red;text-align:left;">SQL Error: ' . htmlspecialchars(mysqli_error($con)) . '</td></tr>', "tbl1" => '', "pgHtml" => '']);
  exit;
}

$all_arr = [];
while ($fetch = mysqli_fetch_object($statement)) {
  $refid = $fetch->req_id;
  $stat = $fetch->status;
  $stage_no = $fetch->stage_no;
  $empid = $fetch->created_by;
  $deptid = getdeptid($con, $empid);

  // project / sub project / org from the request row
  // $project_id = 0;
  // $subproj_id = 0;
  $org_id =  $fetch->org_id;
  $project_id =  $fetch->project_id;
  $subproj_id = $fetch->subproj_id;
  $amount = 0;

  $group_id = getDbResult($con, $group_id_nm, $table, "$fieldname = '$refid' ORDER BY id DESC LIMIT 1");

  // pending tab: show only rows where the logged-in user is the current approver
  if ($pg_type == 'pending') {
    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, 0, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, 0, $group_id_nm, $group_id);
    $approver_values = explode(',', $employeeid);
    if (!in_array($sessionid, $approver_values)) {
      continue;
    }
  }

  // Stage Remark = remark of the latest approval history row
  $stage_remark = getDbResult($con, 'remark', $table, "$fieldname = '$refid' ORDER BY id DESC LIMIT 1");
  $stage_remark = !empty($stage_remark) ? htmlspecialchars($stage_remark) : 'Not Available';

  // Status
  $status_txt = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

  // Status details (pending -> current stage / approver, others -> final status)
  $data = ($stat == -1 || $stat == 0 || $stat == 2)
    ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $org_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
    : statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);

  $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;
  $viewUrl = 'view_pending_debtor_bank_details.php?id=' . $refid . '&type=' . $pg_type;

  $created_on = (!empty($fetch->created_date) && $fetch->created_date != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_date)) : 'NA';

  $all_arr[] = [
    "org" => !empty($fetch->org_name) ? breakWords(htmlspecialchars($fetch->org_name), 3) : 'NA',
    "debtor" => !empty($fetch->debtor_name) ? breakWords(htmlspecialchars($fetch->debtor_name), 3) : 'NA',
    "project" => !empty($fetch->project_name) ? breakWords(htmlspecialchars($fetch->project_name), 3) : 'NA',
    "subproject" => !empty($fetch->subproject_name) ? breakWords(htmlspecialchars($fetch->subproject_name), 3) : 'NA',
    "req_no" => !empty($fetch->req_no) ? htmlspecialchars($fetch->req_no) : 'NA',
    "old_accno" => !empty($fetch->old_account_no) ? htmlspecialchars($fetch->old_account_no) : '-',
    "old_bank" => !empty($fetch->old_banknm) ? htmlspecialchars($fetch->old_banknm) : '-',
    "old_branch" => !empty($fetch->old_branchnam) ? htmlspecialchars($fetch->old_branchnam) : '-',
    "old_ifsc" => !empty($fetch->old_domtic_ifsc) ? htmlspecialchars($fetch->old_domtic_ifsc) : '-',
    "new_accno" => !empty($fetch->new_account_no) ? htmlspecialchars($fetch->new_account_no) : '-',
    "new_bank" => !empty($fetch->new_banknm) ? htmlspecialchars($fetch->new_banknm) : '-',
    "new_branch" => !empty($fetch->new_branchnam) ? htmlspecialchars($fetch->new_branchnam) : '-',
    "new_ifsc" => !empty($fetch->new_domtic_ifsc) ? htmlspecialchars($fetch->new_domtic_ifsc) : '-',
    "createdby" => breakWords(htmlspecialchars($fetch->created_by_name ?: 'Not Available'), 3),
    "created_on" => breakWords($created_on, 1),
    "status_all" => '<span class="badgepending" style="' . $colors['style'] . '">' . $status_txt . '</span>',
    "data_all" => '<span style="' . $colors['stage'] . '"><b>' . breakWords($data, 3) . '</b></span>',
    "stage_remark" => breakWords($stage_remark, 3),
    "action_html_all" => '<a href="' . $viewUrl . '"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
  ];
}

// paginate in PHP (approver filter is done in PHP)
$total_data = count($all_arr);
$output = "";
if ($total_data > 0) {
  $sl = $start + 1;
  foreach (array_slice($all_arr, $start, $limit) as $v) {
    // NOTE: the <td> order must match the <th> order in approve_debtor_bank_details.php exactly
    $output .= '<tr class="text-center">
                  <td>' . $sl++ . '</td>
                  <td>' . $v['org'] . '</td>
                  <td>' . $v['debtor'] . '</td>
                  <td>' . $v['req_no'] . '</td>
                  <td>' . $v['project'] . '</td>
                  <td>' . $v['subproject'] . '</td>
                  <td>' . $v['old_accno'] . '</td>
                  <td>' . $v['old_bank'] . '</td>
                  <td>' . $v['old_branch'] . '</td>
                  <td>' . $v['old_ifsc'] . '</td>
                  <td>' . $v['new_accno'] . '</td>
                  <td>' . $v['new_bank'] . '</td>
                  <td>' . $v['new_branch'] . '</td>
                  <td>' . $v['new_ifsc'] . '</td>
                  <td>' . $v['createdby'] . '</td>
                  <td>' . $v['created_on'] . '</td>
                  <td>' . $v['status_all'] . '</td>
                  <td class="text-center">' . $v['data_all'] . '</td>
                  <td>' . $v['stage_remark'] . '</td>
                  <td class="side">' . $v['action_html_all'] . '</td>
                </tr>';
  } 
} else {
  $output = '<tr><td colspan="' . $totalCols . '" style="color:red;"><center>Record Not Found</center></td></tr>';
}

/* ---------------- pagination ---------------- */
$end = min($start + $limit, $total_data);
$string = "Showing " . ($total_data > 0 ? ($start + 1) : 0) . " to $end of $total_data entries";

$output1 = '
  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
  <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
      <div class="pagination-container">
          <nav>
              <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$page_array = [];
$page_link = '';

if ($total_links > 4) {
  if ($page < 5) {
    for ($c = 1; $c <= 5; $c++)
      $page_array[] = $c;
    $page_array[] = '...';
    $page_array[] = $total_links;
  } elseif ($page > $total_links - 4) {
    $page_array[] = 1;
    $page_array[] = '...';
    for ($c = $total_links - 4; $c <= $total_links; $c++)
      $page_array[] = $c;
  } else {
    $page_array[] = 1;
    $page_array[] = '...';
    for ($c = $page - 1; $c <= $page + 1; $c++)
      $page_array[] = $c;
    $page_array[] = '...';
    $page_array[] = $total_links;
  }
} else {
  for ($c = 1; $c <= $total_links; $c++)
    $page_array[] = $c;
}

$previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
$next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
foreach ($page_array as $p) {
  if ($page == $p) {
    $page_link .= '<li class="page-item active"><a class="page-link" href="#" data-page_number="' . $p . '">' . $p . ' <span class="sr-only">(current)</span></a></li>';
    $prev_id = $p - 1;
    $next_id = $p + 1;
    if ($prev_id > 0)
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $prev_id . ')">Previous</a></li>';
    if ($next_id <= $total_links)
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $next_id . ')">Next</a></li>';
  } elseif ($p === '...') {
    $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
  } else {
    $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $p . '" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
  }
}

$output1 .= $previous_link . $page_link . $next_link . '
            </ul>
        </nav>
    </div>
</div>';

echo json_encode(["tbl" => $output, "tbl1" => '', "pgHtml" => $output1]);
exit;
?>