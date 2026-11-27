<?php
  require_once('../../auth.php');
  require_once('../../config.php');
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

$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();

$total_filter_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";

//From here changes start as per requirment

  if ($pageName == "leave_apply") { 
    if ($total_data > 0) {
       $i = $start + 1;
       $url = "hr/leave/leave_apply_list_all.php";
       $menuid = getMenuById($con, $url);
       while ($fetch = mysqli_fetch_object($statement)) {
              $sessionid = $_SESSION['ERP_SESS_ID'];
              $stat = $fetch->first_approve_status;
              $stage_no = $fetch->stage;
              $dt = $fetch->created_on;
              $datefomat = getdateformat($con); //D-M-Y
              $dts = date($datefomat, strtotime($dt));
              $table = "hr_leave_app_history";
              $fieldname = "lv_id";
              $refid = $fetch->x_id;
              $refcolmn = "app_status";
              $getfield = "stage_remark";
              $empid = $fetch->created_by;
              $deptid = getdeptid($con, $empid);
              $approver_array = array();
              $project_id = '';
              $subproj_id = '';
              $request_amount ='';
              $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
              $approver_array[] = $employeeid;

              //for stage...
                switch ($stat) {
                  case 0:
                  case 2:
                      $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                      break;
                  case 7:
                      $data = "Self canceled by $fetch->c_name";
                      break;
                  default:
                      $data = statuswithother($con, 'hr_leave_app_history', 'lv_id', $fetch->x_id, $stat, 'action_by');
                      break;
                }

              //for status...//for status color...//for stage color...  

                $st_style = '';
                $stg_cl = '';
                switch ($stat) {
                  case '0':
                    $status = 'Raised';
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    $stg_cl .= 'color:#cf8e09';
                      break;
                  case '6':
                    $status = 'Reject';
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                    $stg_cl .= 'color:#ed063ed6';
                      break;
                  case '7':
                    $status = 'Self Cancel';
                    $st_style .= '--bg-clr: #ff2f004f;--font-clr-white-rglr: #c91d12;--width100';
                    $stg_cl .= 'color:#c91d12';
                      break;
                  case '3':
                    $status = 'Recheck';
                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    $stg_cl .= 'color:#a74402';
                      break;
                  case '4':
                    $status = 'Hold';
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    $stg_cl .= 'color:#696cff';
                      break;
                  case '1':
                    $status = 'Final Stage';
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    $stg_cl .= 'color:#419f0f';
                      break;
                  default:
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    $stg_cl .= 'color:#696cff';
                }
              
              //for data fetching...
                    $created_by = $fetch->c_name;
                    $loc_name = $fetch->lname;
                    $loc_type = $fetch->type;
                    $dept = $fetch->dept_name;
                    $org = $fetch->organisation;
                    $rep = $fetch->r_name;
                    $req = $fetch->req_no;
                    $f_date =date('d-m-Y', strtotime($fetch->from_date));
                    $t_date =date('d-m-Y', strtotime($fetch->to_date));
                    $lv_dur =$fetch->lv_duration;
                    $t_lv =$fetch->t_lv_apply;
                    $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                    $sessionid = $_SESSION['ERP_SESS_ID'];
          
        
                $output .= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . $created_by . '</td>
                                <td>' . $loc_name . '</td>
                                <td>' . $loc_type . '</td>
                                <td>' . $dept . '</td>
                                <td>' . $org . '</td>
                                <td>' . $rep . '</td>
                                <td>' . $req . '</td>
                                <td>' . $f_date . '</td>
                                <td>' . $t_date . '</td>
                                <td>' . $lv_dur . '</td>
                                <td>' . $t_lv . '</td>
                                <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
                                <td>' . $created_on . '</td>
                                <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                                <td class="side">';
                                if (($stat == '0' || $stat == '3') && $empid == $sessionid) {

                      $output .='<a href="leave_apply.php?edit_id='.$fetch->x_id.'">
                                    <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                  </a>';

                                 } 
                      $output .='<a href="leave_view.php?view_id='.$fetch->x_id.'">
                                    <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                  </a>';
                      $output .='</td> 
                            </tr>';

            
            }
      }
}

   
   
//changes end here 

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
