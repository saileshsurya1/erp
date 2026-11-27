<?php
    require_once('../../config.php');
    require_once('../../auth.php');
    include('../../approvalmatrixfunction.php');
    if (session_id() == ""){
        session_start(); 
      }
  
  
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $tab_ID = $_POST['tab_ID'];
  $limit = $_POST['limit'];
  $page = 1;
  
  if(isset($_POST['page'])){
  if($_POST['page'] > 1)
  {
    $start = (($_POST['page'] - 1) * $limit);
    $page = $_POST['page'];
  }else{
    $start = 0;
  }
  } /*else if(isset($_SESSION['pgNum'])){
    if(isset($_POST['start'])==0){
      $start = 0;
    }else{
    $start = (($_SESSION['pgNum'] - 1) * $limit);
    $page = $_SESSION['pgNum'];
  }
    
  }*/else{
    $start = 0;
  }
  if(isset($_REQUEST['action'])){
  $action = $_REQUEST['action'];
  //if ($action=='getUserDetailsVls') {  
    $rows = $_REQUEST['rows'];
    //$rowsdata = explode('|', $rows);
    $limits = $_REQUEST['limit'];
    $limitsdata = explode('|', $limits);
    $limit = $limitsdata[1];
    $start = ($rows - 1)*$limit;
  }
  
  $response = array();
  $query = $_POST['query'];
  
  
  $_SESSION['maxRow']=$limit;
  $_SESSION['pgNum']=$page;
  $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
  $statement = mysqli_query($con, $query);
  $total_data = mysqli_num_rows($statement);
  
  $filter_statement = mysqli_query($con, $filter_query);
  
  //$statement->execute();
  
  
  $output ="";
  $output1 ="";
   
    if ($tab_ID == "pending") {
        $pending_data = mysqli_fetch_object($filter_statement);
        
        $i = 1;
        if ($pending_data->in_status='2'){
            $in_pending_result = mysqli_query($con, "SELECT x.*, y.reporting_person, z.fullname FROM hr_attendance_manual_mstr x JOIN hr_employee_service_register y ON x.srvc_reg_id=y.id JOIN mstr_emp z ON y.reporting_person=z.id WHERE x.mstr_emp_id='$sessionid' AND x.in_status='2' GROUP BY x.pdate ORDER BY x.pdate DESC");
            while ($fetch = mysqli_fetch_object($in_pending_result)) {
                if (($fetch->in_status='2') && ($fetch->in_app_status != '1' && $fetch->in_app_status != '8')) {
                    $stat = $fetch->in_app_status;
                    $stage_no = $fetch->in_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "mstr_id";
                    $refid = $fetch->mstr_emp_id;
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $project_id = $subproj_id = $request_amount = '';
                    if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id,$subproj_id, $deptid, $request_amount, $empid);
                    } else {
                        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                    }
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
                    $output .= '<tr>
                        <td>' . $i . '</td>
                        <td>IN</td>
                        <td>' . date('d-m-Y', strtotime($fetch->pdate)) . '</td>
                        <td>';

                    if ($fetch->min_entry_time != '0000-00-00 00:00:00') {
                        $etime1 = $fetch->min_entry_time;
                        $etime1p = date('h:i:s A', strtotime($etime1));
                        $output .= $etime1p;
                    } else {
                        $output .= '00:00:00';
                    }

                    $output .= '</td>
                        <td>';

                    $mintime1 = $fetch->m_in_time;
                    $mintime1p = date('h:i:s A', strtotime($mintime1));
                    $output .= $mintime1p;

                    $output .= '</td>
                        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                        <td class="text-center">
                            <a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&type=IN" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                        </td>
                    </tr>';

                    $i++;
                }
            }
        }
        if ($pending_data->out_status='2'){
            $out_pending_result = mysqli_query($con, "SELECT x.*, y.reporting_person, z.fullname FROM hr_attendance_manual_mstr x JOIN hr_employee_service_register y ON x.srvc_reg_id=y.id JOIN mstr_emp z ON y.reporting_person=z.id WHERE x.mstr_emp_id='$sessionid' AND x.out_status='2' GROUP BY x.pdate ORDER BY x.pdate DESC");
            while ($fetch = mysqli_fetch_object($out_pending_result)) {

                if (($fetch->out_status ='2') && ($fetch->out_app_status != '1' && $fetch->out_app_status != '8')) {
                    $stat = $fetch->out_app_status;
                    $stage_no = $fetch->out_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "mstr_id";
                    $refid = $fetch->mstr_emp_id;
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    if ($stat == '0' || $stat == '2') {
                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                    } else {
                        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                    }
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
                    $output .= '<tr>
                        <td>' . $i . '</td>
                        <td>OUT</td>
                        <td>' . date('d-m-Y', strtotime($fetch->pdate)) . '</td>
                        <td>';

                    if ($fetch->mout_entry_time != '0000-00-00 00:00:00') {
                        $etime1 = $fetch->mout_entry_time;
                        $etime1p = date('h:i:s A', strtotime($etime1));
                        $output .= $etime1p;
                    } else {
                        $output .= '00:00:00';
                    }

                    $output .= '</td>
                        <td>';

                    $mintime1 = $fetch->m_out_time;
                    $mintime1p = date('h:i:s A', strtotime($mintime1));
                    $output .= $mintime1p;

                    $output .= '</td>
                        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                        <td class="text-center">
                            <a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&type=OUT" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                        </td>
                    </tr>';

                    $i++;
                }
            }
        }
    } else {
        $i = 1;
        while ($fetch = mysqli_fetch_object($filter_statement)) {

            if ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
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
            $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
        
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
            if (in_array($fetch->in_app_status, array('1', '8'))) {
                $output .= '<tr>
                    <td>' . $i . '</td>
                    <td>IN</td>
                    <td>' . date('d-m-Y', strtotime($fetch->pdate)) . '</td>
                    <td>';

                if ($fetch->min_entry_time != '0000-00-00 00:00:00') {
                    $etime1 = $fetch->min_entry_time;
                    $etime1p = date('h:i:s A', strtotime($etime1));
                    $output .= $etime1p;
                } else {
                    $output .= '00:00:00';
                }

                $output .= '</td>
                    <td>';

                $mintime1 = $fetch->m_in_time;
                $mintime1p = date('h:i:s A', strtotime($mintime1));
                $output .= $mintime1p;

                $output .= '</td>
                    <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                    <td class="text-center">
                        <a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&type=IN" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                    </td>
                </tr>';

                $i++;
            }
            if (in_array($fetch->out_app_status, array('1', '8'))) {
                $output .= '<tr>
                    <td>' . $i . '</td>
                    <td>OUT</td>
                    <td>' . date('d-m-Y', strtotime($fetch->pdate)) . '</td>
                    <td>';

                if ($fetch->mout_entry_time != '0000-00-00 00:00:00') {
                    $etime1 = $fetch->mout_entry_time;
                    $etime1p = date('h:i:s A', strtotime($etime1));
                    $output .= $etime1p;
                } else {
                    $output .= '00:00:00';
                }

                $output .= '</td>
                    <td>';

                $mintime1 = $fetch->m_out_time;
                $mintime1p = date('h:i:s A', strtotime($mintime1));
                $output .= $mintime1p;

                $output .= '</td>
                    <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                    <td class="text-center">
                        <a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&type=OUT" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                    </td>
                </tr>';

                $i++;
            }
        }
    }








//changes end here 
if($total_data > 0) {
$start = $start + 1;
$end = $limit * $page;
$string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data/$limit);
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
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">« Previous</a></li>';
    }
    else
    {
      $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">« Previous</a>
      </li>
      ';
    }
    $next_id = $page_array[$count] + 1;
    if($next_id >= $total_links)
    {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next »</a>
      </li>
        ';
    }
    else
    {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next »</a></li>';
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
}

$response["tbl"] = $output;

$response["tTl"] = $total_data;

$response["pgHtml"] = $output1;

$response["tb"] = $tab_ID;
echo json_encode($response);
?>
