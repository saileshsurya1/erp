<?php
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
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

  if ($pageName == "lo_details") {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->fullname . '</td>
                             <td>' . $fetch->lname . '</td>
                             <td>' . $fetch->loc_type . '</td>
                             <td class="text-center">';
            
                                    $stage_no = $fetch->stage;
                                    $stat = $fetch->app_status;
                                    $url = 'master_hr/new_mngloc.php';
                                    $menuid = getMenuById($con, $url);
                                    $table_name = "hr_location_history";
                                    $fieldname = "lo_id";
                                    $refid = $fetch->id;
                                    $refcolmn = "app_status";
                                    $getfield = "stage_remark";
                                    
                                    if ($stat == '0') {
                                        $status = 'Raised';
                                    } else {
                                        $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
                                    }
                                    
                                    if ($stat == '0') {
                                      $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;">' . $status . '</span>';

                                    }elseif ($stat == '6') {
                                      $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';

                                    }
                                    elseif ($stat == '3') {
                                      $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';

                                    } elseif ($stat == '1') {
                                       $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';

                                    }else{
                                      $output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status . '</span>';

                                    }
                                   




            $output .= '</td>
                          <td>' . $fetch->created_on . '</td>
                          <td>';
            
            $empid = $fetch->created_by;
            $url = "master_hr/new_mngloc.php";
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $empid);
            $stage_no = $fetch->stage;
            $stat = $fetch->app_status;
            
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            } else {
                $data = statuswithother($con, 'hr_location_history', 'lo_id', $fetch->id, $stat, 'action_by');
                $color = 'color:Green';
            }
            
                    
                              if ($stat == '0') {
                                $color = 'color:#cf8e09';
                                $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';

                              }elseif ($stat == '6') {
                                $color = 'color:#ed063ed6';
                                $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';

                              }
                              elseif ($stat == '3') {
                                $color = 'color:#a74402';
                                $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';

                              } elseif ($stat == '1') {
                                $color = 'color:#419f0f';
                                 $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';

                              }else{
                                $color = 'color:#696cff';
                                $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                              }


          $output .= '</td>
                          <td class="text-center viewp border-end-0 ">';
                              $app_status = $fetch->app_status;
                              $sessionid = $_SESSION['ERP_SESS_ID'];
                              
                              if (($app_status == '0' || $app_status == '3') && $fetch->created_by == $sessionid) {
                                  $output .= '<a href="edit_addloc.php?id=' . $fetch->id . '">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>  </td>';
                              }


            $output .= ' <td   class="text-center viewp border-start-0 "><a href="new_mngloc_view.php?id=' . $fetch->id . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
                             
                            
                      </tr>';
        }
    }
}


   
   
//changes end here 



//From here changes start as per requirment

  if ($pageName == "pending") { 
    if ($total_data > 0) {
       $i = $start + 1;
       while ($fetch = mysqli_fetch_object($statement)) {
                $output .= '<tr>
                             <td>' . $i++ . '</td>
                             <td>' . $fetch->fullname . '</td>
                             <td>' . $fetch->lname . '</td>
                             <td>' . $fetch->loc_type . '</td>
                             <td>';
                                    $stage_no = $fetch->stage;
                                    $stat = $fetch->app_status;
                                    $url = 'master_hr/new_mngloc.php';
                                    $menuid = getMenuById($con, $url);
                                    $table_name = "hr_location_history";
                                    $fieldname = "lo_id";
                                    $refid = $fetch->id;
                                    $refcolmn = "app_status";
                                    $getfield = "stage_remark";
                                    if ($stat == '0') {
                                        $status = 'Request Raised';
                                        $color = 'color:Orange';
                                    } else {
                                        $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
                                        $color = 'color:green';
                                    }

                $output .= '<b style="' . $color . '">' . $status . '</b>
                          </td>
                          <td>' . $fetch->created_on . '</td>
                          <td>';
                                    $empid = $fetch->created_by;
                                    $url = "master_hr/new_mngloc.php";
                                    $menuid = getMenuById($con, $url);
                                    $deptid = getdeptid($con, $empid);
                                    $stage_no = $fetch->stage;
                                    $stat = $fetch->app_status;
                                    if ($stat == 0 || $stat == 2) {
                                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                        $color = 'color:Red';
                                    } else {
                                        $data = statuswithother($con, 'hr_location_history', 'lo_id', $fetch->id, $stat, 'action_by');
                                        $color = 'color:Green';
                                    }

                $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                          </td>
                          <td class="text-center viewp">';
                          $app_status = $fetch->app_status;
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                if (( $app_status == '3') && $fetch->created_by == $sessionid) {
                             
                $output .= '<a href="edit_addloc.php?id='. $fetch->id .'"> <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-sharp fa-solid fa-clipboard-check"></i> Recheck</button></a>';

                           } 
                           
                $output .= '<a href="new_mngloc_view.php?id=' . $fetch->id . '">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>
                         </td>
     
                      </tr>';
            
            }
      }
}

   
   
//changes end here






//From here changes start as per requirment

 if ($pageName == "Holiday") { 
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {

              $resul_common = mysqli_query($con, "SELECT `id`,`unique_id` FROM `hr_common_holidays` WHERE `unique_id` = '$fetch->unique_id' ");
                $total_common_hld = mysqli_num_rows($resul_common);

                $resul_additional = mysqli_query($con, "SELECT `holiday_id`  FROM `hr_addional_holidays` WHERE `holiday_id` = '$fetch->x_id' ");
                
                $total_additional_hld = mysqli_num_rows($resul_additional);



            $output .= '<tr>
                         <td>' . $i++ . '</td>
                         <td>' . $fetch->lname . '</td>
                         <td>' . $fetch->year . '</td>
                         <td>' . $total_common_hld . '</td>
                         <td>' . $total_additional_hld . '</td>
                         <td>' . $fetch->fullname . '</td>
                         
                         <td>';
            $stage_no = $fetch->stage;
            $stat = $fetch->app_status;
            $url = 'master_hr/new_mngloc.php';
            $menuid = getMenuById($con, $url);
            $table_name = "hr_location_history";
            $fieldname = "lo_id";
            $refid = $fetch->id;
            $refcolmn = "app_status";
            $getfield = "stage_remark";
            if ($stat == '0') {
                $status = 'Request Raised';
                $color = 'color:Orange';
            } else {
                $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
                $color = 'color:green';
            }

            $output .= '<b style="' . $color . '">' . $status . '</b>
                      </td>
                      <td>' . $fetch->created_on . '</td>
                      <td>';
            $empid = $fetch->created_by;
            $url = "master_hr/new_mngloc.php";
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $empid);
            $stage_no = $fetch->stage;
            $stat = $fetch->app_status;
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                $color = 'color:Red';
            } else {
                $data = statuswithother($con, 'hr_location_history', 'lo_id', $fetch->id, $stat, 'action_by');
                $color = 'color:Green';
            }

            $output .= '<span style="' . $color . '"><b>' . $data . '</b>
                      </td>
                      <td class="text-center viewp">';

            $output .= ' 
                          <a href="new_attendance_view.php?view_id=' . $fetch->x_id . '&unique=' . $fetch->unique_id . '">
                              <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                          </a>
                      </td> 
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



<?php
function getCompanyName($con, $comid)
{
    $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->organisation;
}
?>