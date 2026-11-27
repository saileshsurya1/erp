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
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
  if ($_POST['page'] > 1) {
    // $start = (($_POST['page'] - 1) * $limit);
    $page = max(1, (int) $_POST['page']);
    $start = (($page - 1) * $limit);
    $page = $_POST['page'];
  } else {
    $start = 0;
  }
} else if (isset($_SESSION['pgNum'])) {
  if ($_POST['start'] == 0) {
    $start = 0;
  } else {
    $start = (($_SESSION['pgNum'] - 1) * $limit);
    $page = $_SESSION['pgNum'];
  }

} else {
  $start = 0;
}

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$pg_type = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';

//error_log("Received pg_type: " . $pg_type);


$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();

$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";



//From here changes start as per requirment
if ($pageName == "all_rent") {
  // $url = "rent/rent_details/mng_rent_dtls.php";
  $url = "rent/rent_details/mng_rent_apprvl.php?lo_type=pending";
  
  $menuid = getMenuById($con, $url);

  if ($total_data > 0) {
    //error_log("Total Data Found: $total_data");
    $i = $start + 1;

    


    while ($fetch = mysqli_fetch_object($statement)) {

      $rent_code = $fetch->rent_code ?: 'Not Found';
      $rent_rate = $fetch->rent_rate ?: 'Not Found';
      $companynm = $fetch->companynm ?: 'Not Found';
      $organisation = $fetch->organisation ?: 'Not Found';
      $pname = $fetch->pname ?: 'Not Found';
      $spname = $fetch->spname ?: 'Not Found';
      $fullname = $fetch->fullname ?: 'Not Found';

      $rent_start_dt = $fetch->rent_start_dt;
      $rent_start_datefomat = getdateformat($con); //D-M-Y
      $rent_strt_dt = date($rent_start_datefomat, strtotime($rent_start_dt));


      $rent_end_dt = $fetch->rent_end_dt;
      $rent_end_datefomat = getdateformat($con); //D-M-Y
      $rent_ends_dt = date($rent_end_datefomat, strtotime($rent_end_dt));

      $rent_dtls_date = $fetch->created_on;
      $rent_dtls_datefomat = getdateformat($con); //D-M-Y
      $rent_dtls_dt = date($rent_dtls_datefomat, strtotime($rent_dtls_date));

      $refid = $fetch->id;
      $empid = $fetch->created_by;
      $url = "rent/rent_details/mng_rent_apprvl.php?lo_type=pending";
      // $url = "rent/rent_details/mng_rent_dtls.php";
      $stat = $fetch->ent_status;
      $stage_no = $fetch->stage_no;
      $dt = $fetch->created_at;
      $menuid = getmenubyid($con, $url);
      $stageno = $fetch->stage_no;
      $table = "rent_details_approval_history";
      $fieldname = "parent_id";
      $prj_id = $fetch->prj_id;
      $sp_id = $fetch->sp_id;
      $rent_rate = $fetch->rent_rate;
      $datefomat = getdateformat($con); //D-M-Y
      $dts = date($datefomat, strtotime($dt));
      $table = "rent_details_approval_history";
      $fieldname = "parent_id";
      $refid = $fetch->id;
      $refcolmn = "approve_status";
      $deptid = getdeptid($con, $empid);
      $approver_array = [];
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $sp_id, $deptid, $rent_rate, $empid);
      $approver_array[] = $employeeid;
      $getfield_id = "created_by";
      $statuscol = "approve_status";
      $tblid = "id";
      $orgn_id = $fetch->org_id;
      $stage_nm = "stage_no";

      $getfield = "remark";
      $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      if ($stat == 1) {
        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $refid, $stat, 'created_by');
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
        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $refid, $stat, 'created_by');
        $badgeClass = 'badgecancelled';
        $bgColor = '#f5c0cd';
        $fontColor = '#ed063ed6';
        $color1 = 'red';
      } elseif ($stat == 4) {
        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $refid, $stat, 'created_by');
        $badgeClass = 'badgereview';
        $bgColor = '#e7e7ff';
        $fontColor = '#696cff';
        $color1 = 'blue';
      } elseif ($stat == 3) {
        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $refid, $stat, 'created_by');
        $badgeClass = 'badgereview';
        $bgColor = '#ffbe93';
        $fontColor = '#a74402';
        $color1 = '#fc5603';
      }
      $created_on = date('Y-m-d');
      $startdt = 60;
      $expdtt = date("Y-m-d", strtotime($fetch->rent_end_dt));
      $cdate = new DateTime($expdtt);
      $cdate->modify("-" . ($startdt) . " day");
      $bdate = $cdate->format('Y-m-d');
      $dbDate = $fetch->rent_end_dt;


      $all_menu = ['all', 'all_inprogress', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject'];
      $approval_menu = ['pending', 'recheck', 'hold'];
      $report_menu = ['auto_matching', 'manual_matching'];

      //---------28-9-26
      // $table2="rent_apprvl_stgs";
      //     $approver_array=getApprover_delay($con, $table2, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'act_time', $refid);
      //     if (in_array($pg_type, $all_menu)) {
      //       $dynamic_td= getApprover_delay($approver_array, $maxStage);
      //     }else{
      //       $dynamic_td='';
      //     }
      //---------28-9-26

      $output .= '
      <tr>                     
        <td class="text-center">' . $i++ . '</td>
        <td class="text-center">' . $rent_code . '</td>
        <td class="text-center">' . $rent_rate . '</td>
        <td class="text-center">' . $companynm . '</td>
        <td class="text-center">' . $organisation . '</td>
        <td class="text-center">' . $pname . '</td>
        <td class="text-center">' . $spname . '</td>
        <td class="text-center">' . $rent_strt_dt . '</td>
        <td class="text-center">' . $rent_ends_dt . '</td>
        <td class="text-center">' . $fullname . '</td>
        <td class="text-center">' . $rent_dtls_dt . '</td>
        <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>
        <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>
        <td class="text-center">';
   
        if (($fetch->ent_status == '0' || $fetch->ent_status == '3') && $fetch->created_by == $sessionid) {
          $output .= '<a href="add_rent_dtls.php?id=' . $refid . '" style="text-decoration:none;" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>&nbsp;';
        }
      $output .= '<a href="vw_rent_dtls.php?id=' . $refid . '&pg_type=' . $pg_type . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i><b>View</b></a>';//28-11-26
      if ($pg_type == "my") {
        if ($fetch->status == 1 && $sessionid == '536') {
          $output .= '<a href="javascript:void(0)" class="btn btn-warning btn-xs text-decoration-none" onclick="updateStatusActive(' . $refid . ',' . $fetch->status . ')" ><b>Inctive</b></a>&nbsp;';
        } else {
          $output .= '<a href="javascript:void(0)" class="btn btn-success btn-xs text-decoration-none" onclick="updateStatusActive( ' . $refid . ', ' . $fetch->status . ')" ><b>Active</b></a>&nbsp;';
        }
      }
      // if (strtotime($created_on) >= strtotime($bdate) && $fetch->ent_status == '1') {
      //   $output .= '<button type="button" class="btn btn-danger btn-xs text-decoration-none" data-toggle="modal" data-target="#myModals' . $refid . '"> Renew</button>';
      // }

      $output .= '
        </td>
      </tr>';

    }
  } else {
    $output .= '<tr><td colspan="15" class="text-center">No record found</td></tr>';
  }
}
//changes end here 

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
$page_link = $previous_link = $next_link = '';

if ($total_links > 4) {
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