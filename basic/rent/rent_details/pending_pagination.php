<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

if (session_id() == "") {
  session_start();
}
// error_reporting(E_ALL);
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');

$sessionid = $_SESSION['ERP_SESS_ID'];

// ---- PAGINATION ----
$limit = (isset($_POST['limit']) && (int)$_POST['limit'] > 0) ? (int)$_POST['limit'] : 10;
$page  = (isset($_POST['page']) && (int)$_POST['page'] > 0) ? (int)$_POST['page'] : 1;
$start = ($page - 1) * $limit;

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$pg_type = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['pg_type'] = $pg_type;

// total count (without LIMIT)
$statement = mysqli_query($con, $query);
if (!$statement) {
  echo json_encode(array(
    "tbl" => '<tr><td colspan="14" class="text-center text-danger">Query Error: ' . mysqli_error($con) . '</td></tr>',
    "pgHtml" => ''
  ));
  exit;
}
$total_data = mysqli_num_rows($statement);

// stale page hele page 1 ku pathao
if ($total_data > 0 && $start >= $total_data) {
  $page = 1;
  $start = 0;
  $_SESSION['pgNum'] = $page;
}

// paginated query
$filter_query = $query . " LIMIT " . (int)$start . ", " . (int)$limit;
// echo"filter_query==".$filter_query;
$statement = mysqli_query($con, $filter_query);
if (!$statement) {
  echo json_encode(array(
    "tbl" => '<tr><td colspan="14" class="text-center text-danger">Query Error: ' . mysqli_error($con) . '</td></tr>',
    "pgHtml" => ''
  ));
  exit;
}

$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";


/* ============================================================
   RENT DETAILS LIST (pending / recheck / hold)
   ============================================================ */
if ($pageName == "all_rent" || $pageName == "rent_entry_details") {
  $url = 'rent/rent_details/mng_rent_apprvl.php?lo_type=pending';
  $menuid = getMenuById($con, $url);
  $datefomat = getdateformat($con); //D-M-Y

  if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

      $rent_code = !empty($fetch->rent_code) ? $fetch->rent_code : 'Not Found';
      $rent_rate_show = !empty($fetch->rent_rate) ? $fetch->rent_rate : 'Not Found';
      $companynm = !empty($fetch->companynm) ? $fetch->companynm : 'Not Found';
      $organisation = !empty($fetch->organisation) ? $fetch->organisation : 'Not Found';
      $pname = !empty($fetch->pname) ? $fetch->pname : 'Not Found';
      $spname = !empty($fetch->spname) ? $fetch->spname : 'Not Found';
      $fullname = !empty($fetch->fullname) ? $fetch->fullname : 'Not Found';

      $rent_strt_dt = date($datefomat, strtotime($fetch->rent_start_dt));
      $rent_ends_dt = date($datefomat, strtotime($fetch->rent_end_dt));
      $rent_dtls_dt = date($datefomat, strtotime($fetch->created_on));

      $id = $fetch->id;
      $stat = (int) $fetch->ent_status;

      // ---------- HISTORY: Status remark + Approval Status Details ----------
      $table = "rent_details_approval_history";
      $fieldname = "parent_id";
      $getfield = "remark";
      $refcolmn = "approve_status";
      $refid = $id;
      $stage_nm = "stage_no";
      $getfield_id = "created_by";
      $statuscol = "approve_status";
      $tblid = "id";

      $empid = $fetch->created_by;
      $deptid = getdeptid($con, $empid);
      $orgn_id = $fetch->org_id;
      $prj_id = $fetch->prj_id;
      $sp_id = $fetch->sp_id;
      $rent_rate = $fetch->rent_rate;
      $stage_no = ($fetch->stage_no === '' || $fetch->stage_no === null) ? 0 : (int) $fetch->stage_no;

      $remark = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

      $data = '';
      $badgeClass = 'badgepending';
      $bgColor = '#fbb10f3d';
      $fontColor = '#cf8e09';
      $color1 = '#e8a807';

      if ($stat == 1) {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id);
        $badgeClass = 'badgeapproved';
        $bgColor = '#4ee1043d';
        $fontColor = '#419f0f';
        $color1 = 'primary';
      } elseif ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sp_id, $deptid, $rent_rate, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id);
        $badgeClass = 'badgepending';
        $bgColor = '#fbb10f3d';
        $fontColor = '#cf8e09';
        $color1 = '#e8a807';
      } elseif ($stat == 6) {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id);
        $badgeClass = 'badgecancelled';
        $bgColor = '#f5c0cd';
        $fontColor = '#ed063ed6';
        $color1 = 'red';
      } elseif ($stat == 4) {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id);
        $badgeClass = 'badgereview';
        $bgColor = '#e7e7ff';
        $fontColor = '#696cff';
        $color1 = 'blue';
      } elseif ($stat == 3) {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id);
        $badgeClass = 'badgereview';
        $bgColor = '#ffbe93';
        $fontColor = '#a74402';
        $color1 = '#fc5603';
      }

      $viewUrl = 'pend_vw_rent_dtls.php?id=' . $id . '&pg_type=' . $pg_type;

      $output .= '<tr>
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center">' . htmlspecialchars($rent_code) . '</td>
                      <td class="text-center">' . htmlspecialchars($rent_rate_show) . '</td>
                      <td class="text-center">' . htmlspecialchars($companynm) . '</td>
                      <td class="text-center">' . htmlspecialchars($organisation) . '</td>
                      <td class="text-center">' . htmlspecialchars($pname) . '</td>
                      <td class="text-center">' . htmlspecialchars($spname) . '</td>
                      <td class="text-center">' . $rent_strt_dt . '</td>
                      <td class="text-center">' . $rent_ends_dt . '</td>
                      <td class="text-center">' . htmlspecialchars($fullname) . '</td>
                      <td class="text-center">' . $rent_dtls_dt . '</td>
                      <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . ';">' . $remark . '</span></td>
                      <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>
                      <td class="noprint text-center">
                         <a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                            <i class="fa-solid fa-eye"></i> View
                         </a>
                      </td>
                  </tr>';
    }
  } else {
    $output .= '<tr><td colspan="14" class="text-center">No record found</td></tr>';
  }
}


/* ============================================================
   PAGINATION
   ============================================================ */
$end = min($start + $limit, $total_data);
$string = "Showing " . ($total_data > 0 ? ($start + 1) : 0) . " to $end of $total_data entries";

$output1 = '
  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
  <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
      <div class="pagination-container">
          <nav>
              <ul class="pagination">';

$total_links = (!empty($limit) && $limit > 0) ? ceil($total_data / $limit) : 0;
$page_array = [];
$page_link = $previous_link = $next_link = '';

// "..." only when more than 5 pages (avoids duplicate last page number)
if ($total_links > 5) {
  if ($page < 5) {
    for ($count = 1; $count <= 5; $count++)
      $page_array[] = $count;
    $page_array[] = '...';
    $page_array[] = $total_links;
  } elseif ($page > $total_links - 4) {
    $page_array[] = 1;
    $page_array[] = '...';
    for ($count = $total_links - 4; $count <= $total_links; $count++)
      $page_array[] = $count;
  } else {
    $page_array[] = 1;
    $page_array[] = '...';
    for ($count = $page - 1; $count <= $page + 1; $count++)
      $page_array[] = $count;
    $page_array[] = '...';
    $page_array[] = $total_links;
  }
} else {
  for ($count = 1; $count <= $total_links; $count++)
    $page_array[] = $count;
}

foreach ($page_array as $p) {
  if ($page == $p) {
    $page_link .= '<li class="page-item active"><a class="page-link" href="#">' . $p . ' <span class="sr-only">(current)</span></a></li>';
    $prev_id = $p - 1;
    $next_id = $p + 1;
    $previous_link = ($prev_id > 0) ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $prev_id . ')">Previous</a></li>' : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
    $next_link = ($next_id > $total_links) ? '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>' : '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $next_id . ')">Next</a></li>';
  } elseif ($p === '...') {
    $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
  } else {
    $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
  }
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '
            </ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;
$response["pgHtml"] = $output1;
echo json_encode($response);
exit;
?>