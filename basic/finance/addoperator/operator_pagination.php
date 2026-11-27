<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('operatorajax.php');

?>
<?php

if (session_id() == "") {
  session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$tab_ID = $_POST['tab_ID'];
$limit = $_POST['limit'];

$page = 1;
if ($_POST['page']) {
  if ($_POST['page'] > 1) {
    $start = (($_POST['page'] - 1) * $limit);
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

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";

if ($total_data > 0) {
  $i = $start + 1;
  while ($fetch = mysqli_fetch_object($statement)) {
    $oprtr = $fetch->operatorname;

    $req_no     = !empty($fetch->req_no) ? $fetch->req_no : 'Not Available';
    $org        = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->orgid);
    $project    = getDtls($con, 'pname', 'prj_project', 'id', $fetch->prjid);

    $subproject = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->subprjid);
    $state      = getDtls($con, 'sname', 'prj_state', 'id', $fetch->stateid);
    $district   = getDtls($con, 'distname', 'prj_district', 'id', $fetch->distid);

    $block      = getDtls($con, 'blockname', 'prj_block', 'id', $fetch->blockid);
    $village    = getDtls($con, 'villagename', 'prj_village', 'id', $fetch->villageid);
    $gp         = getDtls($con, 'gpname', 'prj_gpanchayat', 'id', $fetch->gpid);

    $habitat    = getHabitatName($fetch->fId, $fetch->stateid, $fetch->distid, $fetch->blockid);
    $fullname   = getemployeedetails($con, $fetch->enteredby);
    $orgn_id    = $fetch->orgid;

    $created_by = $fetch->enteredby;
    $url        = 'finance/addoperator/operator_pending.php';
    $menuid     = getMenuById($con, $url);

    $dept_id    = getdeptid($con, $created_by);
    $stage_no   = $fetch->stage_no;
    $stat       = $fetch->approvalstatus;

    $createddate = $fetch->createdon;
    $requestamt  = '';
    $prj_id      = $fetch->prjid;

    $subprj_id   = $fetch->subprjid;
    $table       = 'prj_optr_approval_details';
    $fieldname   = 'optrid';

    $refid       = $fetch->operatorid;
    $refcolmn    = 'approvalstatus';
    $stage_nm    = 'stage_no';

    $getfield_id = "approvedby";
    $tblid       = 'operatorid';
    $getfield    = "remarks";

    $group_id_name = 'group_id';
    $where         = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid       = getDbResult($con, $group_id_name, $table, $where);

    $main_table_nm      = "prj_optr_master";
    $main_table_stat_nm = $refcolmn;
    $main_table_stg_nm  = "stage_no";

    // if($fetch->status == 1){
    //     $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  

    //     if ($stat == 0 || $stat == 2 ) {
    //          $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id,$requestamt, $created_by,$table,$fieldname,$getfield_id,$refcolmn,$tblid,$refid,$stage_nm,$orgn_id);
    //     }else {
    //         $data = statuswithother($con, 'prj_optr_approval_details', 'optrid', $refid, $stat, 'approvedby');
    //     }
    //     $statusall = '<span class= "badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>';
    // }else{
    //    $sql = mysqli_query($con,"SELECT operatorname FROM `prj_optr_master` WHERE replacedbyid = '$fetch->operatorid'");
    //    $sqlfetch = mysqli_fetch_object($sql);
    //    $status = 'This Operator is replaced by' .$sqlfetch->operatorname;
    //    $data = '';
    //    $statusall = $status;
    // }

    $StatusFun  = getStsandStsdtlsStyle($stat);
    $ststyle    = $StatusFun['ststyle'];
    $stsbatch   = $StatusFun['stsbatch'];
    $detststyle = $StatusFun['detststyle'];
    //for status color...  
    $st_style = '';

    switch ($stat) {
      case '0':
        $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
        break;
      case '6':
        $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
        break;
      case '3':
        $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
        break;
      case '1':
        $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
        break;
      default:
        $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
    }
    //for stage color...  

    $stg_cl = '';
    switch ($stat) {
      case '0':
        $stg_cl .= 'color:#cf8e09';
        break;
      case '6':
        $stg_cl .= 'color:#ed063ed6';
        break;
      case '3':
        $stg_cl .= 'color:#a74402';
        break;
      case '1':
        $stg_cl .= 'color:#419f0f';
        break;
      default:
        $stg_cl .= 'color:#696cff';
        break;
    }

    if ($fetch->status == 1) {

      if ($stat == 0 || $stat == 2) {
        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $orgn_id, $group_id_name, $groupid, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
      } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
      }
      // getting main table data for status and stage information
      list($status, $stage) = getMainTblData($con, $refid);

      if ($stage != $stage_no) {
        $stage_no = $stage;
        $stat     = $status;

        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $orgn_id, $group_id_name, $groupid, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
      }
      $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      $statusall = '<span class= "badgereview" style="' . $st_style . '"><b>' . $status . '</b></span>';
    } else if ($fetch->status == 0 && $stat == 6) {
      $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      $data      = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
      $statusall = '<span class= "badgereview" style="' . $st_style . '"><b>' . $status . '</b></span>';
    } else {
      $sql = mysqli_query($con, "SELECT operatorname FROM `prj_optr_master` WHERE replacedbyid = '$fetch->operatorid'");
      $sqlfetch = mysqli_fetch_object($sql);

      $status = 'This operator has been replaced by <b>' . htmlspecialchars($sqlfetch->operatorname) . '</b>.';
      $data = '';
      $statusall = '<div style="padding:10px; border:1px solid #f5c2c7; background-color:#f8d7da; color:#842029; border-radius:5px; font-family:Arial, sans-serif;">
            ' . $status . '
        </div>';
    }

    if ($tab_ID == 0) {
      $approver_array = [];
      $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_name, $groupid);
      $approver_array[] = $approvar;
      $approver_values = explode(',', $approver_array[0]);
      if (in_array($sessionid, $approver_values)) {

        $action_edit_all = '';
        if ($fetch->enteredby == $sessionid && $stat == 0) {
          $action_edit_all = '<a href="operator_edit.php?opid=' . base64_encode($refid) . '"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
        }
        $arr_asset_all[] = array(
          "req_no" => $req_no,
          "oprtnm" => $oprtr,
          "org" => $org,
          "prjnm" => $project,
          "subprjnm" => $subproject,
          "statenm" => $state,
          "districtnm" => $district,
          "blocknm" => $block,
          "villagenm" => $village,
          "gpnm" => $gp,
          "habitatnm" => $habitat,
          "created_by" => $fullname,
          "created_on" => date('d-m-Y H:i:s', strtotime($fetch->createdon)),
          "status_all" => $statusall,

          "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
          "action_html_all" => '<a href="operator_view.php?opid=' . base64_encode($refid) . '&pgnm=pending"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
          "action_edit_all" => $action_edit_all,
        );
      }
    } else {
      $action_edit_all = '';
      $action_html_all = '';
      $action_repl_all = '';

      if ($tab_ID == 3 && $fetch->enteredby == $sessionid) {
        $action_edit_all = '<a href="operator_edit.php?opid=' . base64_encode($refid) . '"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
      }
      if ($tab_ID == 44) {
        $action_view_all = '<a href="operator_view.php?opid=' . base64_encode($refid) . '&pgnm=pending"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
      } else {
        $action_view_all = '<a href="operator_view.php?opid=' . base64_encode($refid) . '"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';
      }
      if ($tab_ID == 11 && $stat == 1 && $fetch->status == 1) {
        $action_repl_all = '<a href="add_operator.php?opid=' . base64_encode($refid) . '"><button type="button" class="btn btn-info btn-xs mb-1"> Replace</button></a>';
      }

      $qry = mysqli_query($con, "SELECT approvalstatus FROM `prj_optr_approval_details` WHERE optrid=$refid AND approvalstatus != 0 ORDER BY `id` DESC LIMIT 1;");
      $qryfetch = mysqli_fetch_object($qry);
      if (($qryfetch->approvalstatus != 99) && ($stat == 0 || $stat == 3) && $tab_ID == 10) {
        $action_edit_all = '<a href="operator_edit.php?opid=' . base64_encode($refid) . '"><button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
      }
      $arr_asset_all[] = array(
        "req_no" => $req_no,
        "oprtnm" => $oprtr,
        "org" => $org,
        "prjnm" => $project,
        "subprjnm" => $subproject,
        "statenm" => $state,
        "districtnm" => $district,
        "blocknm" => $block,
        "villagenm" => $village,
        "gpnm" => $gp,
        "habitatnm" => $habitat,
        "created_by" => $fullname,
        "created_on" => date('d-m-Y H:i:s', strtotime($fetch->createdon)),
        "status_all" => $statusall,
        "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
        "action_html_all" => $action_view_all,
        "action_edit_all" => $action_edit_all,
        "action_repl_all" => $action_repl_all,
      );
    }
  }
}
$ke = $sl = 0;
$end = $limit * $page;
if ($total_data > 0) {
  foreach ($arr_asset_all as $key => $value) {
    $sl++;
    if ($ke >= $start && $ke < $end) {
      $output .= '<tr>
                <td>' . $sl . '</td>
                <td>' . customWrap($value['req_no']) . '</td>
                <td>' . customWrap($value['oprtnm']) . '</td>
                <td>' . customWrap($value['org']) . '</td>
                <td>' . customWrap($value['prjnm']) . '</td>
                <td>' . customWrap($value['subprjnm']) . '</td>
                <td>' . customWrap($value['statenm']) . '</td>
                <td>' . customWrap($value['districtnm']) . '</td>
                <td>' . customWrap($value['blocknm']) . '</td>
                <td>' . customWrap($value['villagenm']) . '</td>
                <td>' . customWrap($value['gpnm']) . '</td>
                <td>' . customWrap($value['habitatnm']) . '</td>
                <td>' . customWrap($value['created_by']) . '</td>
                <td>' . customWrap($value['created_on']) . '</td>
                <td>' . $value['status_all'] . '</td>
                <td>' . customWrap($value['data_all']) . '</td>
                <td class="side">' . $value['action_html_all'] . '&nbsp' . $value['action_edit_all'] . '&nbsp' . $value['action_repl_all'] . '</td>
                
                </tr>';
    }
    $ke++;
  }
} else {
  $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
}



//changes end here

//$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $sl . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 pt-1">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($sl / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';

//echo $total_links;

if ($total_links > 4) {
  if ($page < 5) {
    for ($count = 1; $count <= 5; $count++) {
      $page_array[] = $count;
    }
    $page_array[] = '...';
    $page_array[] = $total_links;
  } else {
    $end_limit = $total_links - 5;
    if ($page > $end_limit) {
      $page_array[] = 1;
      $page_array[] = '...';
      for ($count = $end_limit; $count <= $total_links; $count++) {
        $page_array[] = $count;
      }
    } else {
      $page_array[] = 1;
      $page_array[] = '...';
      for ($count = $page - 1; $count <= $page + 1; $count++) {
        $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
    }
  }
} else {
  for ($count = 1; $count <= $total_links; $count++) {
    $page_array[] = $count;
  }
}

for ($count = 0; $count < count($page_array); $count++) {
  if ($page == $page_array[$count]) {
    $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
    </li>
    ';

    $previous_id = $page_array[$count] - 1;
    if ($previous_id > 0) {
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
    } else {
      $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
    }
    $next_id = $page_array[$count] + 1;
    if ($next_id >= $total_links) {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
    } else {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
    }
  } else {
    if ($page_array[$count] == '...') {
      $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
    } else {
      $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
      ';
    }
  }
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;

//If any page you don't want to show pagination
if ($pageName == "PTI Apprv") {
  $response["pgHtml"] = '';
} else {
  $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>
