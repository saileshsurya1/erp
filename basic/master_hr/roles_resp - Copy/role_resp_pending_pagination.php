<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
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
$pg_type = $_POST['pg_type'];
$pcount = $_POST['pcount'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['pg_type'] = $pg_type;

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

if ($pageName == "role_resp") {
      $url = "master_hr/roles_resp/pending_roles_resp.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
     if ($total_data > 0) {
            $i = $start + 1;
             $sl = 0;
             while ($fetch = mysqli_fetch_object($statement)) {
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $stat = $fetch->app_status;
                  $stage_no = $fetch->stage;
                  $dt = $fetch->created_on;
                  $datefomat = getdateformat($con); //D-M-Y
                  $dts = date($datefomat, strtotime($dt));
                  $table = "hr_emp_role_history";
                  $fieldname = "role_id";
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
                  //for status...                            
                    if ($stat == '0') {
                        $status = 'Raised';
                    } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    }
                  //for stage...
                     if ($stat == 0 || $stat == 2) {
                          $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                         
                      } else {
                          $data = statuswithother($con,'hr_emp_role_history','role_id',$fetch->x_id, $stat, 'action_by');
                      }
                  //for data fetching...
                      $emp_name = $fetch->emp_name;
                      $unique = $fetch->unique_id;
                      $dep = $fetch->dept_name ;
                      $org = $fetch->organisation ;
                      $prj = $fetch->pname ;
                      $sub_prj =$fetch->spname ;
                      if ($fetch->bu_name == 0) {
                        $bu_unit ="N/A" ;
                      } else {
                        $bu_unit = $fetch->unit_name;
                      }
                      $createdby =$fetch->c_by;
                      $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                       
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


             if ($pg_type == 'pending'){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values) ) {
                  $all_prj_arr[] = array(
                    "slno"=>$i,
                    "emp_name"=>$emp_name,
                    "unique"=>$unique,
                    "dep"=>$dep,
                    "org"=>$org,
                    "prj"=>$prj,
                    "sub_prj"=>$sub_prj,
                    "bu_unit"=>$bu_unit,
                    "created_by"=>$createdby,
                    "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                    "created_on"=>$created_on,
                    "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                    "action_html_all" =>'<a href="role_resp_view.php?view_id='.$fetch->x_id.'&unique='.$fetch->unique_id.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
                  );
                  $i++;
                }

              }else {
                    $all_prj_arr[] = array(
                        "slno"=>$i,
                    "emp_name"=>$emp_name,
                    "unique"=>$unique,
                    "dep"=>$dep,
                    "org"=>$org,
                    "prj"=>$prj,
                    "sub_prj"=>$sub_prj,
                    "bu_unit"=>$bu_unit,
                    "created_by"=>$createdby,
                    "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                    "created_on"=>$created_on,
                    "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                    "action_html_all" =>'<a href="role_resp_view.php?view_id='.$fetch->x_id.'&unique='.$fetch->unique_id.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
                    );
                    $i++;
                }

            }
          }

        $ke = $sl = 0;
        $end = $limit * $page;
        if($total_data > 0){
          foreach ($all_prj_arr as $key => $value) {
            $sl++;  
            if($ke>=$start && $ke<$end){
              $output .='<tr class="text-center">
                            <td>'.$sl.'</td>
                            <td>'.$value['emp_name'].'</td>
                            <td>'.$value['unique'].'</td>
                            <td>'.$value['dep'].'</td>
                            <td>'.$value['org'].'</td>
                            <td>'.$value['prj'].'</td>
                            <td>'.$value['sub_prj'].'</td>
                            <td>'.$value['bu_unit'].'</td>
                            <td>'.$value['created_by'].'</td>
                            <td >'.$value['status_all'].'</td>
                            <td>'.$value['created_on'].'</td>
                            <td class="text-left">'.$value['data_all'].'</td>
                            <td class="side">'.$value['action_html_all'].'</td>
                        </tr>';
            }
            $ke++;
          }
          if($sl==0){
            $output .='<tr><td colspan="9" style="color:red;"><center>Record Not Found</center></td></tr>';
          } 
        }else{
          $output .='<tr><td colspan="9" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
               
  }    

if ($pageName == "edit_role_resp") {
      $url = "master_hr/roles_resp/pending_roles_resp.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
     if ($total_data > 0) {
            $i = $start + 1;
             $sl = 0;
             while ($fetch = mysqli_fetch_object($statement)) {
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $stat = $fetch->app_status;
                  $stage_no = $fetch->stage;
                  $dt = $fetch->created_on;
                  $datefomat = getdateformat($con); //D-M-Y
                  $dts = date($datefomat, strtotime($dt));
                  $table = "hr_emp_role_history";
                  $fieldname = "role_edited";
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
                  //for status...                            
                    if ($stat == '0') {
                        $status = 'Raised';
                    } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    }
                  //for stage...
                     if ($stat == 0 || $stat == 2) {
                          $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                         
                      } else {
                          $data = statuswithother($con,'hr_emp_role_history','role_edited',$fetch->x_id, $stat, 'action_by');
                      }
                  //for data fetching...
                      $emp_name = $fetch->emp_name;
                      $unique = $fetch->unique_id;
                      $dep = $fetch->dept_name ;
                      $org = $fetch->organisation ;
                      $prj = $fetch->pname ;
                      $sub_prj =$fetch->spname ;
                      if ($fetch->bu_name == 0) {
                        $bu_unit ="N/A" ;
                      } else {
                        $bu_unit = $fetch->unit_name;
                      }
                      $createdby =$fetch->c_by;
                      $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                       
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


             if ($pg_type == 'pending'){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values) ) {
                  $all_prj_arr[] = array(
                    "slno"=>$i,
                    "emp_name"=>$emp_name,
                    "unique"=>$unique,
                    "dep"=>$dep,
                    "org"=>$org,
                    "prj"=>$prj,
                    "sub_prj"=>$sub_prj,
                    "bu_unit"=>$bu_unit,
                    "created_by"=>$createdby,
                    "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                    "created_on"=>$created_on,
                    "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                    "action_html_all" =>'<a href="edited_roleresp_view.php?view_id='.$fetch->x_id.'&unique='.$fetch->unique_id.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
                  );
                  $i++;
                }

              }else {
                    $all_prj_arr[] = array(
                    "slno"=>$i,
                    "emp_name"=>$emp_name,
                    "unique"=>$unique,
                    "dep"=>$dep,
                    "org"=>$org,
                    "prj"=>$prj,
                    "sub_prj"=>$sub_prj,
                    "bu_unit"=>$bu_unit,
                    "created_by"=>$createdby,
                    "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                    "created_on"=>$created_on,
                    "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                    "action_html_all" =>'<a href="edited_roleresp_view.php?view_id='.$fetch->x_id.'&unique='.$fetch->unique_id.'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
                    );
                    $i++;
                }

            }
          }

        $ke = $sl = 0;
        $end = $limit * $page;
        if($total_data > 0){
          foreach ($all_prj_arr as $key => $value) {
            $sl++;  
            if($ke>=$start && $ke<$end){
              $output .='<tr class="text-center">
                            <td>'.$sl.'</td>
                            <td>'.$value['emp_name'].'</td>
                            <td>'.$value['unique'].'</td>
                            <td>'.$value['dep'].'</td>
                            <td>'.$value['org'].'</td>
                            <td>'.$value['prj'].'</td>
                            <td>'.$value['sub_prj'].'</td>
                            <td>'.$value['bu_unit'].'</td>
                            <td>'.$value['created_by'].'</td>
                            <td >'.$value['status_all'].'</td>
                            <td>'.$value['created_on'].'</td>
                            <td class="text-left">'.$value['data_all'].'</td>
                            <td class="side">'.$value['action_html_all'].'</td>
                        </tr>';
            }
            $ke++;
          }
          if($sl==0){
            $output .='<tr><td colspan="9" style="color:red;"><center>Record Not Found</center></td></tr>';
          } 
        }else{
          $output .='<tr><td colspan="9" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
               
  }                           
    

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