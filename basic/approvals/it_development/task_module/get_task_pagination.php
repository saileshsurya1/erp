<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == "") {
      session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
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
$tab_listdata = $_POST['tab_listdata'];


$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['tab_listdata'] = $tab_listdata;

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";

  if ($pageName == "reporter_pend") { 
    if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {
            if($fetch->task_category == 1){
               $taskCat = 'Main Task';
               $req_no = '<a href="../../basic/it_development/task_module/view_task.php?id='.$fetch->id.'&taskId='.$fetch->task_id.'">'.$fetch->task_id.'</a>';
               $req_no = '<a href="javascript:void(0);" 
            onclick="window.open(\'../../basic/it_development/task_module/view_task.php?id=' . htmlspecialchars($fetch->id, ENT_QUOTES, 'UTF-8') . '&taskId=' . htmlspecialchars($fetch->task_id, ENT_QUOTES, 'UTF-8') . '\', 
            \'web\', \'width=800,height=600,top=100,left=100,scrollbars=yes,resizable=yes\')" 
            style="text-decoration:none; color:#337ab7;">
                <b><u>' . htmlspecialchars($fetch->task_id, ENT_QUOTES, 'UTF-8') . '</u></b>
            </a>';
           }else{
               $taskCat = 'Sub Task';
               $req_no = '<a href="javascript:void(0);" 
            onclick="window.open(\'../../basic/it_development/task_module/view_sub_task.php?id=' . htmlspecialchars($fetch->id, ENT_QUOTES, 'UTF-8') . '&taskId=' . htmlspecialchars($fetch->task_id, ENT_QUOTES, 'UTF-8') . '\', 
            \'web\', \'width=800,height=600,top=100,left=100,scrollbars=yes,resizable=yes\')" 
            style="text-decoration:none; color:#337ab7;">
                <b><u>' . htmlspecialchars($fetch->task_id, ENT_QUOTES, 'UTF-8') . '</u></b>
            </a>';
           }

           if (in_array($fetch->task_type, ['2', '3', '6'])) {
                $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '" . intval($fetch->modul) . "'");
                $ftchmod = mysqli_fetch_object($getmod);
                $module = $ftchmod ? $ftchmod->menu_nme : 'NA'; 

                $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '" . intval($fetch->sub_modul) . "'");
                $ftchsubmod = mysqli_fetch_object($getsubmod);
                $submodule = $ftchsubmod ? $ftchsubmod->menu_nme : 'NA'; 
            } else if (in_array($fetch->task_type, ['1', '4', '5' , '7'])) {
              $module = $fetch->modul ? $fetch->modul : 'NA';
              $submodule = $fetch->sub_modul ? $fetch->sub_modul : 'NA';
            }
   
           $create = date('d-m-Y H:i:s', strtotime($fetch->created_on));
           
           if($fetch->start_date == null) {
               $fdate = '';
           }else{
              $fdate = date('d-m-Y H:i:s', strtotime($fetch->start_date)); 
           }
           if($fetch->end_date == null) {
               $tdate = '';
           }else{
              $tdate = date('d-m-Y H:i:s', strtotime($fetch->end_date)); 
           }
           // if($fetch->exp_end_date == '0000-00-00 00:00:00') {
           //     $exp_end_date = '';
           // }else{
           //    $exp_end_date = date('d-m-Y H:i:s', strtotime($fetch->exp_end_date)); 
           // }

           if (!empty($fetch->modul)) {
                if (is_numeric($fetch->modul) && $fetch->modul != 0) {
                    $exp_start_date = date('d-m-Y H:i:s', strtotime($fetch->exp_start_date));
                    $exp_end_date = date('d-m-Y H:i:s', strtotime($fetch->exp_end_date)); 
                } elseif (is_string($fetch->modul)){
                    $exp_start_date = date('d-m-Y H:i:s', strtotime($fetch->exp_start_date));
                    $exp_end_date = date('d-m-Y H:i:s', strtotime($fetch->exp_end_date)); 
                }
             }else{
                $exp_start_date = date('d-m-Y', strtotime($fetch->exp_start_date));
                $exp_end_date = date('d-m-Y', strtotime($fetch->exp_end_date)); 
             }

           if($fetch->exp_start_date == '0000-00-00 00:00:00'){
               $exp_start_date = '';
           }
           if($fetch->exp_end_date == '0000-00-00 00:00:00'){
               $exp_end_date = '';
           }
          
   
           switch ($fetch->task_type) {
            case '1':
                $taskType = "New";
                break;
            case '2':
                $taskType = "Modification";
                break;
            case '3':
                $taskType = "Rectification";
                break;
            case '4':
                $taskType = "Complain";
                break;
            case '5':
                $taskType = "Right Change";
                break;
            case '6':
                $taskType = "Improvement";
                break;
            case '7':
                $taskType = "Backend Change";
                break;
            default:
                $taskType = "";
        }
           $statusfetch = ""; 
           $res_fetch_status = ""; 
   
           if ($fetch->status == '5') {
               $statusfetch = "TL Confirmation";
               $res_fetch_status = "green";  
           } elseif ($fetch->status == '1') {
               $statusfetch = "Live";
               $res_fetch_status = "green"; 
           } elseif ($fetch->status == '0') {
               $statusfetch = "To do";
               $res_fetch_status = "orange"; 
           } elseif ($fetch->status == '2') {
               $statusfetch = "Inprogress";
               $res_fetch_status = "orangered";
           } elseif ($fetch->status == '3') {
               $statusfetch = "Hold";
               $res_fetch_status = "darkred";
           }  elseif ($fetch->status == '8') {
               $statusfetch = "Live by TL";
               $res_fetch_status = "red";
           } elseif ($fetch->status == '18') {
               $statusfetch = "Assign For Retest";
               $res_fetch_status = "pink";
           } elseif ($fetch->status == '6') {
               $statusfetch = "Return To Developer by TL";
               $res_fetch_status = "lightblue"; 
           }elseif ($fetch->status == '11') {
               $statusfetch = "Return To Developer by Coor";
               $res_fetch_status = "lightblue"; 
           } elseif ($fetch->status == '7') {
               $statusfetch = "Testing Request";
               $res_fetch_status = "lightgreen"; 
           } elseif ($fetch->status == '9' || $fetch->status == '13') {
               $statusfetch = "Assign Testing";
               $res_fetch_status = "blue"; 
           } elseif ($fetch->status == '10') {
               $statusfetch = "Test By Self";
               $res_fetch_status = "cyan"; 
           } elseif ($fetch->status == '12') {
               $statusfetch = "Testing Completed";
               $res_fetch_status = "limegreen"; 
           }  elseif ($fetch->status == '14') {
               $statusfetch = "Test Reassign By Tester";
               $res_fetch_status = "brown"; 
           }elseif ($fetch->status == '15') {
               $statusfetch = "Test Reassign By Coor";
               $res_fetch_status = "brown"; 
           } elseif ($fetch->status == '16') {
               $statusfetch = "Test By Self";
               $res_fetch_status = "teal"; 
           } elseif ($fetch->status == '17') {
               $statusfetch = "Live by Coor";
               $res_fetch_status = "red";
           } elseif ($fetch->status == '19') {
               $statusfetch = "Bug Fixed";
               $res_fetch_status = "red";
           }  elseif ($fetch->status == '20') {
               $statusfetch = "R & D Closed";
               $res_fetch_status = "green";
           }
   
           $dev_stat = '<span style="color:' . $res_fetch_status . '"><b>' . $statusfetch . '</b></span>';
           $data = [
               "dev_stat" => $dev_stat,
           ];
   
           $test_stat = mysqli_query($con, "SELECT task_id, flow_id, status FROM it_dev_task_details WHERE task_id = $fetch->id AND flow_id = 4");
   
           $tester_stat = ''; 
           while ($test_stat_fetch = mysqli_fetch_object($test_stat)) {
               switch ($test_stat_fetch->status) {
                   case 12:
                       $tester_stat = 'Test Completed';
                       break;
                   case 13:
                       $tester_stat = 'Raise Test Bug';
                       break;
                   case 14:
                       $tester_stat = 'Testing Reassign';
                       break;
                   default:
                       $tester_stat = '';
                       break;
               }
           }
   
           $name=mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->reporter");
           $fullname = mysqli_fetch_object($name);
           $name1=mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->assigned_to");
           $fullname1 = mysqli_fetch_object($name1);
           
           $tester1 = mysqli_query($con, "SELECT x.tester_id FROM `it_dev_task_test_assign` x WHERE x.task_id = $fetch->id AND flag = 1 AND completed_status = 0 ORDER BY x.id");
   
           $tester_nm = [];
           while ($row = mysqli_fetch_object($tester1)) {
               $tester_nm[] = $row->tester_id;
           }
   
           if (!empty($tester_nm)) {
               $imploded_ids = implode(',', $tester_nm);
               $name_qry = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE id IN ($imploded_ids)");
   
               $names = [];
               while ($name_row = mysqli_fetch_object($name_qry)) {
                   $names[] = $name_row->fullname; 
               }
   
               if (!empty($names)) {
                   $names_string = implode(', ', $names);
                   $data_nm =   $names_string; 
               } 
           } 
   
   
           //echo "SELECT id,fullname FROM mstr_emp WHERE id=$imploded_ids";exit;
           //echo "<pre>";print_r($imploded_ids);exit;
   
           // $tester = mysqli_query($con, "SELECT x.task_id,x.tester_id,y.id,y.fullname FROM `it_dev_task_test_assign` x,mstr_emp y WHERE x.tester_id=y.id AND x.task_id = $fetch->id AND x.status = 9");
   
           // $tester_nm = [];
           // while ($row = mysqli_fetch_object($tester)) {
           //     $tester_nm[] = $row->fullname; // Collect all tester IDs
           // }
   
           // $imploded_ids = implode(',', $tester_nm); // Create a string of tester IDs
           //echo "<pre>";print_r($imploded_ids);exit;
   
   
           $test_coor = mysqli_query($con,"SELECT x.*,y.id,y.fullname FROM `it_dev_task_details` x,mstr_emp y WHERE x.created_by=y.id AND x.flow_id = 3 AND (x.action_id = 7 OR x.action_id = 8 OR x.action_id = 9) AND x.task_id = $fetch->id");
           $test_coor_name = mysqli_fetch_object($test_coor);
   
           $test_by_self = mysqli_query($con,"SELECT x.*,y.id,y.fullname FROM `it_dev_task_details` x,mstr_emp y WHERE x.created_by=y.id AND x.flow_id = 3 AND x.action_id = 8 AND x.task_id = $fetch->id");
           $test_by_self_name = mysqli_fetch_object($test_by_self);
   
           $dev_coor = mysqli_query($con,"SELECT x.*,y.id,y.fullname FROM `it_dev_task_details` x,mstr_emp y WHERE x.created_by=y.id AND x.flow_id = 5 AND x.action_id = 15 AND x.task_id = $fetch->id");
           $dev_coor_name = mysqli_fetch_object($dev_coor);
   
           $test_by_self_coor = mysqli_query($con,"SELECT x.*,y.id,y.fullname FROM `it_dev_task_details` x,mstr_emp y WHERE x.created_by=y.id AND x.flow_id = 5 AND x.action_id = 14 AND x.task_id = $fetch->id");
           $test_by_self_coor_name = mysqli_fetch_object($test_by_self_coor);
   
           // $bug_fix = mysqli_query($con,"SELECT x.*,y.id,y.fullname FROM `it_dev_task_details` x,mstr_emp y WHERE x.created_by=y.id AND x.flow_id = 4 AND x.action_id = 11 AND x.task_id = $fetch->id");
   
           // $bug_fix_name = mysqli_fetch_object($bug_fix);
   
           $bug_fix = mysqli_query($con,"SELECT x.*,y.id,y.fullname FROM `it_dev_task_test_assign` x,mstr_emp y WHERE x.tester_id=y.id AND x.flag = 1 AND x.completed_status=0 AND x.task_id = $fetch->id");
           $bug_fix_name = mysqli_fetch_object($bug_fix);
   
           // $next_tester = mysqli_query($con,"SELECT x.*,y.id,y.fullname FROM `it_dev_task_test_assign` x,mstr_emp y WHERE x.task_id = $fetch->id  AND x.tester_id=y.id AND x.flag =1 AND x.completed_status = 0 AND x.tester_id!=$bug_fix_name->created_by");
           
           // $next_tester_nm = mysqli_fetch_object($next_tester);
           $stat = $fetch->status;
           $status = '';
           $data = '';
   
           if ($fetch->id) {
               switch ($stat) {
                   case 5:
                       $status = 'TL Pend';
                       $data = 'Pending With ' . $fullname->fullname;
                       break;
                   case 6:
                   case 8:
                   case 11:
                   
                   case 17:
                       $status = 'Developer Pend';
                       $data = 'Pending With ' . $fullname1->fullname;
                       break;
                   case 7:
                       $status = 'Coordinator Pend';
                       $data = 'Pending With Coordinator';
                       break;
                   // case 9:
                   //     $status = 'Tester Pend';
                   //     $data = 'Pending With ' . $imploded_ids;
                   //     break;
                   case 9:
                   case 13:
                   case 14:
                   case 15:
                   case 16:
                       $status = 'Tester Pend';
                       $data = 'Pending With ' . $data_nm;
                       break;
                   case 12:
                       $status = 'Coordinator Pend';
                       $data = 'Pending With ' . $test_coor_name->fullname;
                       break;
                   case 18:
                       $status = 'Coordinator Pend';
                       $data = 'Pending With ' . $test_coor_name->fullname;
                       break;
                   case 10:
                       $status = 'Tester Pend';
                       $data = 'Pending With ' . $test_by_self_name->fullname;
                       break;
                   case 16:
                       $status = 'Tester Pend';
                       $data = 'Pending With ' . $test_by_self_coor_name->fullname;
                       break;
                   case 19:
                       $status = 'Tester Pend';
                       $data = 'Pending With ' . $data_nm;
                       //$data = 'Pending With ' . $next_tester_nm->fullname;
                       break;
                   case 1:
                   case 20:
                       $status = 'Completed';
                       $data = '';
                       break;
                   default:
                       $status = '';
                       $data = '';
                       break;
               }
           } else {
               $status = '';
               $data = '';
           }
   
           $st_style = '';
           $stg_cl = '';
               switch ($stat) {
                   case 5: case 6: case 7: case 8: case 9: case 10:
                   case 11: case 12: case 13: case 14: case 15:
                   case 16: case 17: case 18: case 19:
                       $st_style .= '--bg-clr: #f5c0cd; --font-clr-white-rglr: #FF0000; --width100';
                       $stg_cl .= 'color:#e3052e';
                       break;
                   case 1: case 20:
                       $st_style .= '--bg-clr: #4ee1043d; --font-clr-white-rglr: #419f0f; --width100';
                       $stg_cl .= 'color:#419f0f';
                       break;
                   default:
                       $st_style .= '';
                       $stg_cl .= '';
               }
   
               if($fetch->status == 0 || $fetch->status == 2 || $fetch->status == 3 || $fetch->status == 4){
                   $status = '<span class="" style="'.$st_style.'"><b>'.$status.'</b></span>';
               }else{
                   $status = '<span class="badgereview" style="'.$st_style.'"><b>'.$status.'</b></span>';
               }
           $action_html_all='';
               
           if(($fetch->status == 5 || $fetch->status == 7 || $fetch->status == 11 || $fetch->status == 9 || $fetch->status == 13 || $fetch->status == 15 || $fetch->status == 14 || $fetch->status == 10 || $fetch->status == 19 || $fetch->status == 18) && $pageFor == ''){
           $action_html_all = '<button type="button" id='.$fetch->id.' class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click('.$fetch->id.')" data-target="#myModal"><i class="fa-regular fa-file-check"></i> Action</button>';
           }
           if(($fetch->status == 12 ) && $pageFor == ''){
               $action_html_all = '<button type="button" id='.$fetch->id.' class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="reply_click1('.$fetch->id.')" data-target="#coorModal"><i class="fa-regular fa-file-check"></i> Action</button>';
           }
           // if($fetch->status == 13){
           //     $action_html_all = '<button type="button" id='.$fetch->id.' class="btn btn-danger btn-xs mb-1" data-toggle="modal" onClick="reply_click('.$fetch->id.')" data-target="#coorModal"><i class="fa-regular fa-file-check"></i> Testing Bugs</button>';
           // }
   
           $arr_asset_all[] = array(
               "req_no" =>$req_no,
               "task_cat" =>$taskCat,
               "req_ty" => '<b>' .$taskType . '</b>',
               "title" => preg_replace("/[^a-zA-Z0-9\s]/", "", $fetch->title),
               "module" => $module,  
               "submodule" => $submodule,
               "dev_stat" => $dev_stat,
               "test_stat" => $tester_stat,
               "assignee" => $fetch->assignee,  
               "exp_st_dt" => date('d-m-Y H:i:s', strtotime($fetch->exp_start_date)),  
               "exp_end_dt" => $exp_end_date,
               "st_dt" => $fdate,
               "status_all" => '<span class="" style="'.$st_style.'"><b>'.$status.'</b></span>',
               "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
               "reporter" => $fullname->fullname,
               "action_html_all" => $action_html_all,
           );

    }
}  
    $ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($arr_asset_all as $key => $value) {
            $sl++;
            if($ke>=$start && $ke<$end){
                $output .= '<tr>
                   <td>' . $sl . '</td>
                   <td>' . $value['req_no'] . '</td>
                   <td >' . $value['task_cat'] . '</td>
                   <td>' . $value['req_ty'] . '</td>
                   <td>' . $value['title'] . '</td>
                   <td>' . $value['module'] . '</td>
                   <td>' . $value['submodule'] . '</td>
                   <td >' .$value['dev_stat'] . '</td>
                   <td>' . $value['test_stat'] . '</td>
                   <td>' . $value['assignee'] . '</td>
                   <td class="wide">'. $value['exp_st_dt'] . '</td>
                   <td class="wide">' . $value['exp_end_dt'] . '</td>
                   <td class="wide">' . $value['st_dt'] . '</td>
                   <td>'.$value['status_all'].'</td>
                   <td>'.$value['data_all'].'</td>
                   <td>'.$value['reporter'].'</td>
                   <td>'.$value['action_html_all'].'</td>
                   </tr>';
            }
            $ke++;
        }

       if($sl==0){
            $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
          }
    }else{
          $output .= '<tr><td colspan="17" style="text-align: center; color: red;"><b>!! Record Not Found</b></td></tr>';
        }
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
