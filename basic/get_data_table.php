<?php
require_once('config.php');
include_once('approvalmatrixfunction.php');
include_once('basic/hr/attendance/function.php');

if (session_id() == "") {
  session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$pageName = $_POST['pageName'];
$limit = $_POST['limit'];
$page = 1;

if (isset($_POST['page'])) {
  if ($_POST['page'] > 1) {
    $start = (($_POST['page'] - 1) * $limit);
    $page = $_POST['page'];
  } else {
    $start = 0;
  }
} /*else if(isset($_SESSION['pgNum'])){
  if(isset($_POST['start'])==0){
    $start = 0;
  }else{
  $start = (($_SESSION['pgNum'] - 1) * $limit);
  $page = $_SESSION['pgNum'];
}
  
}*/ else {
  $start = 0;
}
if (isset($_REQUEST['action'])) {
  $action = $_REQUEST['action'];
  //if ($action=='getUserDetailsVls') {  
  $rows = $_REQUEST['rows'];
  //$rowsdata = explode('|', $rows);
  $limits = $_REQUEST['limit'];
  $limitsdata = explode('|', $limits);
  $limit = $limitsdata[1];
  $start = ($rows - 1) * $limit;
}

$response = array();
$query = $_POST['query'];


$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;


$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';




$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$filter_statement = mysqli_query($con, $filter_query);


//$statement->execute();

$output = "";
$output1 = "";

//From here changes start as per requirment
if ($total_data > 0) {
  $i = $start + 1;
  $url = "hr/attendance/hr_attendance_aprvl.php";
  $menuid = getMenuById($con, $url);
  while ($fetch = mysqli_fetch_object($filter_statement)) {
      
      $stat = $stage_no = $refid = $att_type = '';
      
      // Determine account status
      if ($fetch->account_status == 'in') {
          $att_type = 'IN';
          $stat = $fetch->in_app_status;
          $stage_no = $fetch->in_stage;
          $created_on = $fetch->min_entry_time != '0000-00-00 00:00:00' ? $fetch->min_entry_time : '00:00:00';
          $applied_time = $fetch->m_in_time;
          $refid = '"'.$fetch->refin.'"';
        } elseif ($fetch->account_status == 'out') {
          $att_type = 'OUT';
          $stat = $fetch->out_app_status;
          $stage_no = $fetch->out_stage;
          $created_on = $fetch->mout_entry_time != '0000-00-00 00:00:00' ? $fetch->mout_entry_time : '00:00:00';
          $applied_time = $fetch->m_out_time;
          $refid = '"'.$fetch->refout.'"';
        }
      $empid = $fetch->mstr_emp_id;
      $deptid = getdeptid($con, $empid);

      // $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);

      if ($stat == '0' || $stat == '2') {
           
        $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getapproval = mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
        if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
            // PEND WITH START FOR RA
            $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$empid' AND y.`auth_dept`='$deptid'");
            $emplid = [];
            foreach($splrsql as $value) {
                $emplid[] = $value['auth_emp_id'];
            }

            if (in_array(1, $emplid)) {
                array_push($emplid, 42);
            }

            $employeeid = implode(",", $emplid);
            $empdata = explode(',', $employeeid);

            $emparray = getEmpByName($con, $empdata);
            $data = "Pending With " . implode(", ", $emparray);
            // PEND WITH END FOR RA
        } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        } else {
            $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
            $dtlsparentid = $getapprovaldtls->id;
            $employeeid = [];
            if($getapprovaldtls->emp_type == 'IN'){

            $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
             $emplid = array();

              while ($row = mysqli_fetch_object($approval_empdtls)) {
                $emplid[] = $row->emp_id;
              }
              $employeeid[] = implode(",", $emplid);
           
            }else{
             $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$empid);    
            }
           // print_r($employeeid);
            if($getapprovaldtls->emp_type == 'RA' ){

                if (in_array(1, $employeeid)) {
                    array_push($employeeid, 42);
                }

                $employees = implode(",", $employeeid);
                $empdata = explode(',', $employees);

                $emparray = getEmpByName($con, $empdata);
                $data = "Pending With " . implode(", ", $emparray);
            }else{
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            } 
        }
    } else {
        $data = statuswithother($con, 'hr_att_aprvl_history', 'refid', $refid, $stat, 'created_by');
    }
      
      $stg_cl = getStageColor($stat);
      $output .= '<tr>';
      $output .= '<td>'.$i.'</td>';
      $output .= '<td>'.$att_type.'</td>';
      $output .= '<td>'.date('d-m-Y', strtotime($fetch->pdate)).'</td>';
      $output .= '<td>'.date('h:i:s A', strtotime($applied_time)).'</td>';
      $output .= '<td>'.date('d-m-Y h:i:s A', strtotime($created_on)).'</td>';
      $output .= '<td><span style="' . $stg_cl . '"><b>' . $data . '</b></span></td>';
      $output .= '<td align="center"><a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&type='.$att_type.'" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>';
      if(($stat == '0' || $stat == '3') && $empid == $sessionid){
      $output .= '<a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&action=edit&type='.$att_type.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>';
      }
      $output .= '</td></tr>';
      $i++;
  }

}

// Function to get stage color
function getStageColor($stat) {
  switch ($stat) {
      case '0': return 'color:#cf8e09';
      case '6': return 'color:#ed063ed6';
      case '3': return 'color:#a74402';
      case '1': return 'color:#419f0f';
      default: return 'color:#696cff';
  }
}

//changes end here 
if ($total_data > 0) {
  $start = $start + 1;
  $end = $limit * $page;
  $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

  $output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

  $total_links = ceil($total_data / $limit);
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
        $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">« Previous</a></li>';
      } else {
        $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">« Previous</a>
      </li>
      ';
      }
      $next_id = $page_array[$count] + 1;
      if ($next_id >= $total_links) {
        $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next »</a>
      </li>
        ';
      } else {
        $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next »</a></li>';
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
} else {
  $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND ...</b></td><tr>";
}

$response["tbl"] = $output;

$response["tTl"] = $total_data;

$response["pgHtml"] = $output1;
echo json_encode($response);
