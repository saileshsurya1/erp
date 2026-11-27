<?php
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == ""){
    session_start();
    }
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if($_POST['page']){
if($_POST['page'] > 1)
{
  $start = (($_POST['page'] - 1) * $limit);
  $page = $_POST['page'];
}else{
  $start = 0;
}
} else if(isset($_SESSION['pgNum'])){
  if($_POST['start']==0){
    $start = 0;
  }else{
  $start = (($_SESSION['pgNum'] - 1) * $limit);
  $page = $_SESSION['pgNum'];
}

}else{
  $start = 0;
}

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$tab = $_POST['tab_ID'];
if($tab =='' && $pageName == 'approve_details'){
   $tab = 'pending_tab';
}
$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

// $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

$statement = mysqli_query($con, $query);
//$statement->execute();
 $total_data = mysqli_num_rows($statement);

// $statement = mysqli_query($con, $filter_query);
//$statement->execute();

// $total_filter_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";

    if ($total_data > 0) {
      $i = $start + 1;
      $sl = 0;
      if ($tab == "pending_tab"){
        while ($fetch = mysqli_fetch_object($statement)) {
              $url = "hr/attendance/hr_attendance_aprvl.php";
              $menuid = getMenuById($con, $url);
              $sessionid = $_SESSION['ERP_SESS_ID'];
              $stat = $stage_no = '';
              if($fetch->in_status == '2' && ($fetch->out_status == '2')){
                if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')){
                  $stat = $fetch->out_app_status;
                  $stage_no = $fetch->out_stage;
                }elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')){
                  $stat = $fetch->in_app_status;
                  $stage_no = $fetch->in_stage;
                }
              } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
                $stat = $fetch->in_app_status;
                $stage_no = $fetch->in_stage;
              } elseif ($fetch->out_status == '2' && ($fetch->out_app_status != '')) {
                $stat = $fetch->out_app_status;
                $stage_no = $fetch->out_stage;
              }
              $table = "hr_att_aprvl_history";
              $fieldname = "mstr_id";
              $refid = $fetch->mstr_emp_id;
              $refcolmn = "aprvl_status";
              $getfield = "remark";
              $empid = $fetch->mstr_emp_id;
              $deptid = getdeptid($con, $empid);
              $approver_array = array();
              $project_id = $subproj_id = $request_amount ='';
              $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
              $approver_array[] = $employeeid;
              //for status...
                if ($stat == '0') {
                  $status = 'Raised';
                } else if($stat == '8') {
                  $status = 'Auto Approved';
                } else {
                  $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                }
              //for stage...
              if ($stat == '0' || $stat == '2') {
                  $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
              } else {
                  $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
              }
                if($fetch->in_status=='2' && ($fetch->out_status == '2')){
                  if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')){
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                  }elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')){
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                  }
                } elseif($fetch->in_status=='2' && ($fetch->in_app_status != '')){
                  $type = 'IN';
                  $att_type = $type;
                  $created_on = date('d-m-Y',strtotime($fetch->pdate));
                  $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                } elseif($fetch->out_status=='2' && ($fetch->out_app_status != '')){
                  $type = 'OUT';
                  $att_type = $type;
                  $created_on = date('d-m-Y',strtotime($fetch->pdate));
                  $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                }
                  $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                  $created_by = $fetch->fullname;
                  $dept_name = $fetch->dept_name;
                  $organisation = $fetch->organisation;

                  $sessionid = $_SESSION['ERP_SESS_ID'];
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
          $approver_values = explode(',', $approver_array[0]);
          if (in_array($sessionid, $approver_values) ) {
            $all_prj_arr[] = array(
              "slno"=>$i,
              "att_type"=>$att_type,
              "created_on"=>$created_on,
              "applied_time"=>$applied_time,
              "entry_time"=>$entry_time,
              "empname"=>$empname,
              "dept_name"=>$dept_name,
              "created_by"=>$created_by,
              "organisation"=>$organisation,
              "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
              "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
              "action_html_all" => '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'&tab=pending" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>'
            );
            $i++;
          }
        }
      } else {
          while ($fetch = mysqli_fetch_object($statement)) {
            $url = "hr/attendance/hr_attendance_aprvl.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $stage_no = '';
            if ($fetch->in_status == '2' && ($tab == "all_tab")) 
            {
                $stat = $fetch->in_app_status;
                $stage_no = $fetch->in_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                $all_prj_arr[] = array(
                    "slno"=>$i,
                    "att_type"=>$att_type,
                    "created_on"=>$created_on,
                    "applied_time"=>$applied_time,
                    "entry_time"=>$entry_time,
                    "empname"=>$empname,
                    "dept_name"=>$dept_name,
                    "created_by"=>$created_by,
                    "organisation"=>$organisation,
                    "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                    "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                    "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                        <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                        '' .
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                );
                $i++;
            }
          
            if ($fetch->out_status == '2' && ($tab == "all_tab")) 
            {
                $stat = $fetch->out_app_status;
                $stage_no = $fetch->out_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                  $all_prj_arr[] = array(
                      "slno"=>$i,
                      "att_type"=>$att_type,
                      "created_on"=>$created_on,
                      "applied_time"=>$applied_time,
                      "entry_time"=>$entry_time,
                      "empname"=>$empname,
                      "dept_name"=>$dept_name,
                      "created_by"=>$created_by,
                      "organisation"=>$organisation,
                      "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                      "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                      "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                          <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                          '' .
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                  );
                  $i++;
            }

            if ($fetch->in_status == '2' && ($fetch->in_app_status == '1' || $fetch->in_app_status == '8') &&  ($tab == "aprv_tab")) 
            {
                $stat = $fetch->in_app_status;
                $stage_no = $fetch->in_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                $all_prj_arr[] = array(
                    "slno"=>$i,
                    "att_type"=>$att_type,
                    "created_on"=>$created_on,
                    "applied_time"=>$applied_time,
                    "entry_time"=>$entry_time,
                    "empname"=>$empname,
                    "dept_name"=>$dept_name,
                    "created_by"=>$created_by,
                    "organisation"=>$organisation,
                    "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                    "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                    "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                        <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                        '' .
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                );
                $i++;
            }
          
            if ($fetch->out_status == '2' && ($fetch->out_app_status == '1' || $fetch->out_app_status == '8') &&  ($tab == "aprv_tab")) 
            {
                $stat = $fetch->out_app_status;
                $stage_no = $fetch->out_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                  $all_prj_arr[] = array(
                      "slno"=>$i,
                      "att_type"=>$att_type,
                      "created_on"=>$created_on,
                      "applied_time"=>$applied_time,
                      "entry_time"=>$entry_time,
                      "empname"=>$empname,
                      "dept_name"=>$dept_name,
                      "created_by"=>$created_by,
                      "organisation"=>$organisation,
                      "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                      "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                      "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                          <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                          '' .
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                  );
                  $i++;
            }

            if ($fetch->in_status == '2' && ($fetch->in_app_status == '3') && ($tab == 'rchk_tab')) 
            {
                $stat = $fetch->in_app_status;
                $stage_no = $fetch->in_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                $all_prj_arr[] = array(
                    "slno"=>$i,
                    "att_type"=>$att_type,
                    "created_on"=>$created_on,
                    "applied_time"=>$applied_time,
                    "entry_time"=>$entry_time,
                    "empname"=>$empname,
                    "dept_name"=>$dept_name,
                    "created_by"=>$created_by,
                    "organisation"=>$organisation,
                    "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                    "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                    "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                        <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                        '' .
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                );
                $i++;
            }
          
            if ($fetch->out_status == '2' && ($fetch->out_app_status == '3') && ($tab == 'rchk_tab')) 
            {
                $stat = $fetch->out_app_status;
                $stage_no = $fetch->out_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                  $all_prj_arr[] = array(
                      "slno"=>$i,
                      "att_type"=>$att_type,
                      "created_on"=>$created_on,
                      "applied_time"=>$applied_time,
                      "entry_time"=>$entry_time,
                      "empname"=>$empname,
                      "dept_name"=>$dept_name,
                      "created_by"=>$created_by,
                      "organisation"=>$organisation,
                      "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                      "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                      "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                          <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                          '' .
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                  );
                  $i++;
            }

            if ($fetch->in_status == '2' && ($fetch->in_app_status == '4') && ($tab == 'hold_tab')) 
            {
                $stat = $fetch->in_app_status;
                $stage_no = $fetch->in_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                $all_prj_arr[] = array(
                    "slno"=>$i,
                    "att_type"=>$att_type,
                    "created_on"=>$created_on,
                    "applied_time"=>$applied_time,
                    "entry_time"=>$entry_time,
                    "empname"=>$empname,
                    "dept_name"=>$dept_name,
                    "created_by"=>$created_by,
                    "organisation"=>$organisation,
                    "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                    "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                    "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                        <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                        '' .
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'&tab=hold" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                );
                $i++;
            }
          
            if ($fetch->out_status == '2' && ($fetch->out_app_status == '4') && ($tab == 'hold_tab')) 
            {
                $stat = $fetch->out_app_status;
                $stage_no = $fetch->out_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                  $all_prj_arr[] = array(
                      "slno"=>$i,
                      "att_type"=>$att_type,
                      "created_on"=>$created_on,
                      "applied_time"=>$applied_time,
                      "entry_time"=>$entry_time,
                      "empname"=>$empname,
                      "dept_name"=>$dept_name,
                      "created_by"=>$created_by,
                      "organisation"=>$organisation,
                      "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                      "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                      "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                          <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                          '' .
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'&tab=hold" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                  );
                  $i++;
            }

            if ($fetch->in_status == '2' && ($fetch->in_app_status == '6') && ($tab == 'cncl_tab')) 
            {
                $stat = $fetch->in_app_status;
                $stage_no = $fetch->in_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                $all_prj_arr[] = array(
                    "slno"=>$i,
                    "att_type"=>$att_type,
                    "created_on"=>$created_on,
                    "applied_time"=>$applied_time,
                    "entry_time"=>$entry_time,
                    "empname"=>$empname,
                    "dept_name"=>$dept_name,
                    "created_by"=>$created_by,
                    "organisation"=>$organisation,
                    "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                    "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                    "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                        <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                        '' .
                        '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                );
                $i++;
            }
          
            if ($fetch->out_status == '2' && ($fetch->out_app_status == '6') && ($tab == 'cncl_tab')) 
            {
                $stat = $fetch->out_app_status;
                $stage_no = $fetch->out_stage;
                $table = "hr_att_aprvl_history";
                $fieldname = "mstr_id";
                $refid = $fetch->mstr_emp_id;
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                //for status...
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else if($stat == '8') {
                    $status = 'Auto Approved';
                  } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }
                //for stage...
                if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } else {
                    $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                }
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                      $sessionid = $_SESSION['ERP_SESS_ID'];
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
                  $all_prj_arr[] = array(
                      "slno"=>$i,
                      "att_type"=>$att_type,
                      "created_on"=>$created_on,
                      "applied_time"=>$applied_time,
                      "entry_time"=>$entry_time,
                      "empname"=>$empname,
                      "dept_name"=>$dept_name,
                      "created_by"=>$created_by,
                      "organisation"=>$organisation,
                      "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                      "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                      "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                          <a href="view_att_aprvl.php?id='.$fetch->id.'&action=edit&type='.$type.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>EDIT</b></a>' :
                          '' .
                          '<a href="view_att_aprvl.php?id='.$fetch->id.'&type='.$type.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
                  );
                  $i++;
            }
          }
      }
    }

    $ke = $sl = 0;
    $end = $limit * $page;
    if($total_data > 0){
      foreach ($all_prj_arr as $key => $value) {
        $sl++;
        if($ke>=$start && $ke<$end){
          $output .='<tr align="center">
                        <td>'.$sl.'</td>
                        <td><i><b>'.$value['att_type'].'</b></i></td>
                        <td>'.$value['created_on'].'</td>
                        <td>'.$value['created_by'].'</td>
                        <td>'.$value['dept_name'].'</td>
                        <td>'.$value['organisation'].'</td>
                        <td>'.$value['applied_time'].'</td>
                        <td>'.$value['entry_time'].'</td><td>';

                            if ($stat == '0') {
                              $output .= '<span style="color:#cf8e09"><b>'.$value['data_all'].'</b></span>';

                            }elseif ($stat == '6') {
                              $output .= '<span style="color:#ed063ed6"><b>'.$value['data_all'].'</b></span>';

                            }
                            elseif ($stat == '3') {
                              $output .= '<span style="color:#a74402"><b>'.$value['data_all'].'</b></span>';

                            } elseif ($stat == '1') {
                               $output .= '<span style="color:#419f0f"><b>'.$value['data_all'].'</b></span>';

                            }else{
                              $output .= '<span style="color:#696cff"><b>'.$value['data_all'].'</b></span>';
                            }
                         $output .= '</td><td class="text-center">'.$value['status_all'].'</td>
                        <td class="side oprtn">'.$value['action_html_all'].'</td>
                    </tr>';
        }
        $ke++;
      }
      if($sl==0){
        $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND ...</b></td><tr>";

      }
    }else{
      $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND ...</b></td><tr>";
    }



//changes end here

$string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";


$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($sl/$limit);
$previous_link = '';
$next_link = '';
$page_link = '';

//echo $total_links;

if($total_links > 4)
{
  if($page < 5)
  {
    for($count = 1; $count <= 5; $count++)
    {
      $page_array[] = $count;
    }
    $page_array[] = '...';
    $page_array[] = $total_links;
  }
  else
  {
    $end_limit = $total_links - 5;
    if($page > $end_limit)
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $end_limit; $count <= $total_links; $count++)
      {
        $page_array[] = $count;
      }
    }
    else
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $page - 1; $count <= $page + 1; $count++)
      {
        $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
    }
  }
}
else
{
  for($count = 1; $count <= $total_links; $count++)
  {
    $page_array[] = $count;
  }
}

for($count = 0; $count < count($page_array); $count++)
{
  if($page == $page_array[$count])
  {
    $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
    </li>
    ';

    $previous_id = $page_array[$count] - 1;
    if($previous_id > 0)
    {
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
    }
    else
    {
      $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
    }
    $next_id = $page_array[$count] + 1;
    if($next_id >= $total_links)
    {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
    }
    else
    {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
    }
  }
  else
  {
    if($page_array[$count] == '...')
    {
      $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
    }
    else
    {
      $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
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
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>



