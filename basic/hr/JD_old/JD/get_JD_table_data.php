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
if($pageName == 'pending_details' && $tab == ''){
  $tab = "pending_tab";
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

    $data ="";
    if ($total_data > 0) {
      $i = $start + 1;
       $sl = 0;
       while ($fetch = mysqli_fetch_object($statement)) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            // if($pageName == 'managejd_details') {
            //   $url = "hr/managemanpower_approvallist_new.php";
            //   $manp_menuid = getMenuById($con, $url);
            //   $manp_stat = $fetch->apprv_status;
            //   $manp_stage_no = $fetch->aprove_stage;
            //   $manp_table = "hr_manpowerreq_message";
            //   $manp_fieldname = "manpwr_id";
            //   $manp_refid = $fetch->mid;
            //   $manp_refcolmn = "approval_status";
            //   $manp_getfield = "stage_remark";
            //   $manp_empid = $fetch->req_meb_id;
            //   $manp_deptid = getdeptid($con, $manp_empid);
            // } else {
              $url = "hr/JD/manage_jd.php";
              $menuid = getMenuById($con, $url);
              $stat = $fetch->status_for_approve;
              $stage_no = $fetch->stage_approve;
              $table = "hr_jd_action_msg";
              $fieldname = "jd_id";
              $refid = $fetch->uniqno;
              $refcolmn = "approval_status";
              $getfield = "stage_remark";
              $empid = $fetch->jd_req_by;
              $deptid = getdeptid($con, $empid);
            // }

            $approver_array = array();
            $project_id = $subproj_id = $request_amount ='';
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;


            // if($pageName == 'managejd_details') {
            //   //for mnapower status...
            //   if ($manp_stat == '0') {
            //       $status = 'Raised';
            //   } else {
            //       $status = getstatus($con, $manp_table, $manp_fieldname, $manp_refid, $manp_getfield, $manp_refcolmn);
            //   }
            // //for manpower stage...
            //   if ($manp_stat == '0' || $manp_stat == '2') {
            //     $data = payliststatuswith($con, $manp_menuid, $manp_stage_no, $manp_stat, '', '', $manp_deptid, '', $manp_empid);
            //   } else {
            //     $data = statuswithother($con, 'hr_manpowerreq_message', 'manpwr_id', $fetch->mid, $manp_stat, 'message_by');
            //   }
            // } else {
              //for status...
              if ($stat == '0') {
                  $status = 'Raised';
              } else {
                  $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
              }
              //for stage...
              if ($stat == '0' || $stat == '2') {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
              } else {
                $data = statuswithother($con, 'hr_jd_action_msg', 'jd_id', $fetch->uniqno, $stat, 'message_by');
              }
            // }
            //for data fetching...

                  $jrno = $fetch->jrno;
                  $jdno = $fetch->jdno;

                    
                  // $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
                  // $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                  // if($ftchnmres1->ref_id != 0){
                  //   $empname = $ftchnmres1->emp_name;
                  // } else {
                    $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                    $ftchnmres = mysqli_fetch_object($ftchnmqry);
                    $empname = $ftchnmres->fullname;
                  // }
                    
                  // $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                  // $ftchnmres = mysqli_fetch_object($ftchnmqry);
                  // $empname = $ftchnmres->fullname;

                  $comp_prfl = $fetch->comp_prfl;
                  $job_title = $fetch->jd_title;
                  $manp_job_title = $fetch->job_title;

                  $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->department);
                  $dept_ftch = mysqli_fetch_object($dept_qry);
                  $dept_name = $dept_ftch->dept_name;

                  $manp_dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
                  $manp_dept_ftch = mysqli_fetch_object($manp_dept_qry);
                  $manp_dept_name = $manp_dept_ftch->dept_name;

                  $lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->job_loc);
                  $lctn_ftch = mysqli_fetch_object($lctn_qry);
                  $location = $lctn_ftch->lname;
                  $manp_lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->location);
                  $manp_lctn_ftch = mysqli_fetch_object($manp_lctn_qry);
                  $manp_lctn_name = $manp_lctn_ftch->lname;

                  $shift_time = $fetch->shift_time;
                  $category = $fetch->indept_prom;
                  $experience = $fetch->experience;
                  $jd_experience = $fetch->jd_experience;
                  $expected_ctc = $fetch->expected_ctc;

                  // $jdqry = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->jd_req_by'");
                  // $jdqryres = mysqli_fetch_object($jdqry);
                  // if($jdqryres->ref_id != 0){
                  //   $jdby = $jdqryres->emp_name;
                  // } else {
                    $jdqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->jd_req_by'");
                    $jdqryres = mysqli_fetch_object($jdqry);
                    $jdby = $jdqryres->fullname;
                  // }

                  $created_on = date('d-m-Y g:i A', strtotime($fetch->jd_date));
                  $jr_date = date('d-m-Y g:i A', strtotime($fetch->jr_date));

                  $aprv_qry = mysqli_query($con,"SELECT created_on AS aprv_on FROM hr_jd_action_msg WHERE approval_status='1'  AND jd_id=".$fetch->uniqno);
                  $aprv_date_ftch = mysqli_fetch_object($aprv_qry);
                  $aprv_date = !empty($aprv_date_ftch->aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->aprv_on)) : '';

                  $first_aprv_qry = mysqli_query($con, "SELECT created_on AS first_aprv_on FROM hr_jd_action_msg WHERE approval_status='2' AND jd_id=" . $fetch->uniqno . " ORDER BY created_on ASC LIMIT 1");
                  $first_aprv_date_ftch = mysqli_fetch_object($first_aprv_qry);
                  $first_aprv_date = !empty($aprv_date_ftch->first_aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->first_aprv_on)) : '';

                  $manp_aprv_qry = mysqli_query($con,"SELECT created_on AS aprv_on FROM hr_manpowerreq_message WHERE approval_status='1'  AND manpwr_id=".$fetch->mnpwr_req_id);
                  $manp_aprv_date_ftch = mysqli_fetch_object($manp_aprv_qry);
                  $manp_aprv_date = !empty($manp_aprv_date_ftch->aprv_on) ? date('d-m-Y g:i A', strtotime($manp_aprv_date_ftch->aprv_on)) : '';

                  $manp_first_aprv_qry = mysqli_query($con, "SELECT created_on AS first_aprv_on FROM hr_manpowerreq_message WHERE approval_status='2' AND manpwr_id=" . $fetch->mnpwr_req_id . " ORDER BY created_on ASC LIMIT 1");
                  $manp_first_aprv_date_ftch = mysqli_fetch_object($manp_first_aprv_qry);
                  $manp_first_aprv_date = !empty($manp_first_aprv_date_ftch->first_aprv_on) ? date('d-m-Y g:i A', strtotime($manp_first_aprv_date_ftch->first_aprv_on)) : '';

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
                $mainQryJD = mysqli_query($con,"SELECT jrno FROM hr_job_description WHERE mnpwr_req_id = $fetch->manpwr_req_id");
                $jd_count = mysqli_num_rows($mainQryJD);
                $mainQryJDVls = mysqli_fetch_object($mainQryJD);

                $action_button = '';
                if($tab != 'JD_pending_tab'){
                  $action_button = '<a href="viewjob.php?id='.$fetch->mid.'&manp_tabId=jd_vw" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>';
                }
                else if(($fetch->is_job_des_added != 'Completed') && ($tab == 'JD_pending_tab') && ($jd_count > 0)){
                  $action_button = '<a href="#" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>JD Added</b></a>';
                } else {
                  $action_button = '<a href="jobdes.php?id='.$fetch->manpwr_req_id.'" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Add JD</b></a>';
                }

        if ($tab == "pending_tab"){
          $approver_values = explode(',', $approver_array[0]);
          if (in_array($sessionid, $approver_values) ) {
            $all_prj_arr[] = array(
              "slno"=>$i,
              "jrno"=>$jrno,
              "jdno"=>$jdno,
              "jr_date"=>$jr_date,
              "empname"=>$empname,
              "comp_prfl"=>$comp_prfl,
              "job_title"=>$job_title,
              "dept_name"=>$dept_name,
              "location"=>$location,
              "shift_time"=>$shift_time,
              "experience"=>$jd_experience,
              "jdby"=>$jdby,
              "created_on"=>$created_on,
              "aprv_date"=>$aprv_date,
              "first_aprv_date"=>$first_aprv_date,
              "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
              "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
              "action_html_all" => '<a href="viewjob.php?id='.$fetch->mnpwr_req_id.'" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>'
            );
            $i++;
          }

        } else if($pageName == 'managejd_details'){
            $all_prj_arr[] = array(
                  "slno"=>$i,
                  "jrno"=>$jrno,
                  "jdno"=>$jdno,
                  "manp_job_title"=>$manp_job_title,
                  "empname"=>$empname,
                  "comp_prfl"=>$comp_prfl,
                  "job_title"=>$job_title,
                  "manp_dept_name"=>$manp_dept_name,
                  "location"=>$manp_lctn_name,
                  "expected_ctc"=>$expected_ctc,
                  "experience"=>$experience,
                  "jdby"=>$jdby,
                  "jr_date"=>$jr_date,
                  "aprv_date"=>$manp_aprv_date,
                  "first_aprv_date"=>$manp_first_aprv_date,
                  "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                  "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                  "action_html_all" => $action_button,
              );
              $i++;
        } else {
              $all_prj_arr[] = array(
                  "slno"=>$i,
                  "jrno"=>$jrno,
                  "jdno"=>$jdno,
                  "jr_date"=>$jr_date,
                  "empname"=>$empname,
                  "comp_prfl"=>$comp_prfl,
                  "job_title"=>$job_title,
                  "dept_name"=>$dept_name,
                  "location"=>$location,
                  "shift_time"=>$shift_time,
                  "experience"=>$jd_experience,
                  "jdby"=>$jdby,
                  "created_on"=>$created_on,
                  "aprv_date"=>$aprv_date,
                  "first_aprv_date"=>$first_aprv_date,
                  "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                  "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                  "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                      '<a href="viewjob.php?id='.$fetch->mnpwr_req_id.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                      <a href="update_JD.php?id='.$fetch->mnpwr_req_id.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>' :
                      '' .
                      '<a href="viewjob.php?id='.$fetch->mnpwr_req_id.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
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
          if($pageName == 'managejd_details') {
            $output .='<tr>
                        <td>'.$sl.'</td>
                        <td>'.$value['jrno'].'</td>
                        <td>'.$value['jdno'].'</td>
                        <td>'.$value['manp_job_title'].'</td>
                        <td>'.$value['manp_dept_name'].'</td>
                        <td>'.$value['location'].'</td>
                        <td>'.$value['expected_ctc'].'</td>
                        <td>'.$value['experience'].'</td>
                        <td>'.$value['empname'].'</td>
                        <td>'.$value['jdby'].'</td>
                        <td class="text-center">'.$value['status_all'].'</td>
                        <td>'.$value['jr_date'].'</td>
                        <td>'.$value['first_aprv_date'].'</td>
                        <td>'.$value['aprv_date'].'</td>';
                        $output .= '
                        <td>';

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
                      $output .= '</td>
                        <td class="side">'.$value['action_html_all'].'</td>
                    </tr>';
          } else {
            $output .='<tr>
                        <td>'.$sl.'</td>
                        <td>'.$value['jrno'].'</td>
                        <td>'.$value['jdno'].'</td>
                        <td>'.$value['jr_date'].'</td>
                        <td>'.$value['empname'].'</td>
                        <td>'.$value['jdby'].'</td>
                        <td><p>'.$value['comp_prfl'].'</p></td>
                        <td>'.$value['job_title'].'</td>
                        <td>'.$value['dept_name'].'</td>
                        <td>'.$value['location'].'</td>
                        <td>'.$value['shift_time'].'</td>
                        <td class="text-center">'.$value['status_all'].'</td>
                        <td>'.$value['experience'].'</td>';
                        $output .= '
                        <td>';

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
                      $output .= '</td>
                        <td>'.$value['created_on'].'</td>
                        <td>'.$value['first_aprv_date'].'</td>
                        <td>'.$value['aprv_date'].'</td>
                        <td class="side">'.$value['action_html_all'].'</td>
                    </tr>';
          }
        }
        $ke++;
      }
      if($sl==0){
        $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";

      }
    }else{
      $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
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



