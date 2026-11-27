<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
if (session_id() == "") {
  session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit     = $_POST['limit'];
$page      = isset($_POST['page']) ? (int)$_POST['page'] : 1;
if (isset($_POST['page']) ? (int)$_POST['page'] : 1) {
  if ($page > 1) {
    $start = (($_POST['page'] - 1) * $limit);
    $page  = isset($_POST['page']) ? (int)$_POST['page'] : 1;
  } else {
    $start = 0;
  }
} else if (isset($_SESSION['pgNum'])) {
  if (isset($_POST['start']) && $_POST['start'] == 0) {
    $start = 0;
  } else {
    $start = (($_SESSION['pgNum'] - 1) * $limit);
    $page  = $_SESSION['pgNum'];
  }
} else {
  $start = 0;
}

$response = array();
$query    = $_POST['query'];
$pageName = $_POST['pageName'];
$pg_type  = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';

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
if ($pageName == "trns_crdt_lmt") {
  $url = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
  $menuid = getMenuById($con, $url);
  // santosh new modification
  $maxStage = getmaxStage($con, "fin_transport_credit_lmt_histry", "stage_no");
  // end santosh
  if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

      $unique_id           = $fetch->unique_id  ?: 'NA';
      $transport_name      = $fetch->transport_name ?: 'NA';
      $fromdt              = $fetch->fromdt  ?: 'NA';
      $exp_dt              = $fetch->exp_dt ?: 'NA';
      $trnsprt_crdt_lmt_amnt = $fetch->trnsprt_crdt_lmt_amnt  ?: 'NA';


      $createdby        = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
      $created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';



      ////////////////////////////////////////////////////////////////
      $sessionid       = $_SESSION['ERP_SESS_ID'];
      $stat            = $fetch->approve_status;
      $stage_no        = $fetch->stage_no;
      $dt              = $fetch->created_on;
      $datefomat       = getdateformat($con); //D-M-Y
      $dts             = date($datefomat, strtotime($dt));
      $table           = "fin_transport_credit_lmt_histry";
      $fieldname       = "trnsprt_crdt_lmt_id";
      $refid           = $fetch->id;
      $refcolmn        = "aprv_status";
      $getfield        = "remark";
      $empid           = $fetch->created_by;
      $deptid          = getdeptid($con, $empid);
      $stage_nm        = "stage_no";
      $statuscol       = "approve_status";
      $stagenocol      = "stage_no";
      $main_table_nm   = "fin_transport_credit_lmt";
      $project_id      = $fetch->prj_id;
      $subproj_id      = $fetch->sub_prj_id;
      $request_amount  = $fetch->trnsprt_crdt_lmt_amnt;
      $hstg_nm         = "stage_no";
      $dtlsapprovercol = "approve_by";
      $organization_id = $fetch->org_id;
      $req_amount = $fetch->trnsprt_crdt_lmt_amnt;

      $group_id_nm = "group_id";
      $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
      $group_id = getDbResult($con, $group_id_nm, $table, $where);

      // Debug all parameters before calling getstatus

      $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

      $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, 'aprv_status', $req_amount);


      if ($stat == 1) {
        $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->final_approved_by'"));
        $data = "Approved By $upfetch->fullname";
      } else {
        $data = ($stat == 0 || $stat == 2)
          ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $main_table_nm, $statuscol, $stagenocol)
          : statuswithother($con, 'fin_transport_credit_lmt_histry', 'trnsprt_crdt_lmt_id', $fetch->id, $stat, 'approve_by', 'aprv_status');
      }

      // Status and Stage color 
      $ColorOptions = [
        '0' => [
          'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
          'stage' => 'color:#cf8e09'
        ],
        '6' => [
          'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
          'stage' => 'color:#ed063ed6'
        ],
        '3' => [
          'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
          'stage' => 'color:#a74402'
        ],
        '1' => [
          'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
          'stage' => 'color:#419f0f'
        ]
      ];

      // Default values
      $default = [
        'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
        'stage' => 'color:#696cff'
      ];

      $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;

      $st_style = $colors['style'];
      $stg_cl = $colors['stage'];

      // santosh new modification
      $approver_array = getApprover_delay($con, $table, $fieldname, $refcolmn, $stage_nm, $dtlsapprovercol, 'created_on', $refid);
      // end

      // }


      /////////////////////////////////////////////////////////////////////

      $all_menu      = ['all', 'all_inprogress', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject'];
      $approval_menu = ['pending', 'recheck', 'hold'];
      $report_menu = ['auto_matching', 'manual_matching'];
      //$creditor_display_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $creditor_display);
      $createdby_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $createdby);

      // New formatting for Organization, Project, and Sub Project
      //$organisation_formatted = preg_replace('/\s{2}/', "<br>", $organisation);
      //$pname_formatted        = preg_replace('/\s{2}/', "<br>", $pname);
      //$spname_formatted       = preg_replace('/\s{2}/', "<br>", $spname);


      $output .= '<tr>                     
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center">' . $unique_id . '</td>
                      <td class="text-center">' . $transport_name . '</td>
                      <td class="text-center">' . $fromdt . '</td>                     
                      <td class="text-center">' . $exp_dt . '</td>  
                      <td class="text-center">' . $trnsprt_crdt_lmt_amnt . '</td>
                      <td class="text-center">' . ($createdby ? $createdby_formatted : 'Not Available') . '</td>
                      <td class="text-center">' . $created_on . '</td> 
                      
                      <td><span class="badgepending" style="' . $st_style . '">' . $status . '</span></td>
                      <td><span style="' . $stg_cl . '"><b>' . ($data ?: 'No One assign to this') . '</b></span></td>';
      $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
      $output .= '<td><span style="color:red;">' . $stageremark . '</span></td>';

      /////////////////////////////////////////////////////////

      $viewUrl = 'transport_crdt_lmt_view.php?id=' . $fetch->id . '&pg_type=' . $pg_type;
      $editUrl = 'edit_form.php?id=' . $fetch->id;
      $output .= '<td class="text-center">';
      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                                      <i class="fa-solid fa-eye"></i> View
                                    </a>';
      if ((($stat == '0' || ($fetch->created_by == NULL || $fetch->created_by == '' || $fetch->created_by == 0))
        || $stat == '3')) {
        $output .= '
                            <a href="' . $editUrl . '" class="btn btn-warning btn-xs mb-1 mr-1"><i class="fa-solid fa-pen"></i> Edit
                            </a>';
      }
      $output .= '</td>';
      $output .= '</td>';
    }
  } else {
    $output .= '<tr><td colspan="12" class="text-center">No record found</td></tr>';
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
