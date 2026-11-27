<?php
require_once('../auth.php');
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
$tab = $_POST['tab_ID'];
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
       while ($fetch = mysqli_fetch_object($statement)) {
        // echo '<pre>';print_r($fetch);exit;
            $url = "hr/recruiter_assignment.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->cancel_aprval_status;
            $stage_no = $fetch->stage_no;
            $dts = date($datefomat, strtotime($dt));
            $table = "mnpwr_recruiter_cancel_history";
            $fieldname = "manpwr_req_assn_id";
            $refid = $fetch->manpwr_req_id;
            $refcolmn = "approval_status";
            $getfield = "stage_remark";
            $empid = $fetch->cancel_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = array();
            $project_id = $subproj_id = $request_amount ='';
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;
            //for status...
              if ($stat == '0') {
                  $status = 'Raised';
              } else {
                  $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
              }

              if(($stat == '1') && ($stage_no == '0')){
                     $data = 'OPEN';
                }
                else if(($stat == '0') || ($stat == '2')){
                    $url = 'hr/recruiter_assignment.php';
                    $menuid = getMenuById($con,$url);// provide menu id
                    $dept_id = getdeptid($con,$created_by);
                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$deptid,$request_amount,$empid);
                }else{

                    $data = statuswithother($con,'mnpwr_recruiter_cancel_history','manpwr_req_assn_id', $refid, $stat ,'action_by');
                }
                            //for data fetching...

                  $jrno = $fetch->jrno;
                  $id = $fetch->id;
                  $job_title = $fetch->job_title;

                  $dept_qry = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
                  $dept_ftch = mysqli_fetch_object($dept_qry);
                  $dept_name = $dept_ftch->dept_name;

                  // $lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->location);
                  // $lctn_ftch = mysqli_fetch_object($lctn_qry);
                  // $location = $lctn_ftch->lname;

                  $lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1' AND lname='$fetch->location'");
                  $lctn_ftch = mysqli_num_rows($lctn_qry);
                  // $lctn_ftch_a = mysqli_fetch_object($lctn_qry);
                  if ($lctn_ftch>0) {
                    $location = $fetch->location;
                  } else {
                    $lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1' AND id='$fetch->location'");
                    $lctn_ftch_a = mysqli_fetch_object($lctn_qry);
                    $location = $lctn_ftch_a->lname;
                  }


                  $category = $fetch->indept_prom;
                  $expected_ctc = $fetch->expected_ctc;
                  $experience = $fetch->experience;
                  $no_of_pos = $fetch->no_of_pos;
                  $is_job_des_added = $fetch->is_job_des_added;
                  $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                  $ftchnmres = mysqli_fetch_object($ftchnmqry);
                  $empname =  $ftchnmres->fullname;
                  $manpwr_req_id = $fetch->manpwr_req_id;
                  $created_on = date('d-m-Y', strtotime($fetch->req_date));
                  $cancel_by = $fetch->cancel_by;
                  $rectrqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->recruiter_id'");
                  $rectrres = mysqli_fetch_object($rectrqry);
                  $rectr_id = $rectrres->fullname;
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

       if ($pageName == "assn_aprval" && $tab == "all_tab"){
          $approver_values = explode(',', $approver_array[0]);
          if (in_array($sessionid, $approver_values) ) {
            $all_prj_arr[] = array(
              "slno"=>$i,
              "jrno"=>$jrno,
              "job_title"=>$job_title,
              "dept_name"=>$dept_name,
              "category"=>$category,
              "expected_ctc"=>$expected_ctc,
              "experience"=>$experience,
              "rectr_id"=>$rectr_id,
              "empname"=>$empname,
              "manpwr_req_id"=>$manpwr_req_id,
              "created_on"=>$created_on,
              "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
              "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
              "action_html_all" => '<a href="viewmanp.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>'
            );
            $i++;
          }

          }else if($pageName == "assn_list"){
            $all_prj_arr[] = array(
                  "slno"=>$i,
                  "id"=>$id,
                  "jrno"=>$jrno,
                  "job_title"=>$job_title,
                  "dept_name"=>$dept_name,
                  "location"=>$location,
                  "expected_ctc"=>$expected_ctc,
                  "experience"=>$experience,
                  "no_of_pos"=>$no_of_pos,
                  "is_job_des_added"=>$is_job_des_added,
                  "created_on"=>$created_on,
                  "empname"=>$empname,
                  "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                  "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                  "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                      '<a href="viewmanp.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                      <a href="manpreq.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>' :
                      '' .
                      '<a href="viewmanp.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
              );
              $i++;

          }else {
              $all_prj_arr[] = array(
                  "slno"=>$i,
                  "jrno"=>$jrno,
                  "job_title"=>$job_title,
                  "dept_name"=>$dept_name,
                  "location"=>$location,
                  "expected_ctc"=>$expected_ctc,
                  "experience"=>$experience,
                  "no_of_pos"=>$no_of_pos,
                  "is_job_des_added"=>$is_job_des_added,
                  "created_on"=>$created_on,
                  "empname"=>$empname,
                  "rectr_id"=>$rectr_id,
                  "manpwr_req_id"=>$manpwr_req_id,
                  "sts"=>$stat,
                  "stg"=>$stage_no,
                  "cancel_by"=>$cancel_by,
                  "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                  "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                  "action_html_all" => (($stat == '0' || $stat == '3') && $empid == $sessionid) ?
                      '<a href="viewmanp.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                      <a href="manpreq.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>' :
                      '' .
                      '<a href="viewmanp.php?id='.$fetch->mid.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>',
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
          if($pageName == "assn_list"){
            $output .='<tr>
                        <td>'.$sl.'</td>
                        <td>'.$value['jrno'].'</td>
                        <td>'.$value['empname'].'</td>
                        <td>'.$value['created_on'].'</td>
                        <td>'.$value['job_title'].'</td>
                        <td>'.$value['dept_name'].'</td>
                        <td>'.$value['location'].'</td>
                        <td>'.$value['experience'].'</td>
                        <td>'.$value['no_of_pos'].'</td>
                        <td class="fw-bolder text-center text-danger">'.$value['is_job_des_added'].'</td>';
                        $output .= '</td><td class="oprtn"><a href="view_recruiter_assignment.php?id='.$value["id"].'" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a></td></tr>';

          } else {
            $output .='<tr>
                        <td>'.$sl.'</td>
                        <td>'.$value['jrno'].'</td>
                        <td>'.$value['created_on'].'</td>

                        <td>'.$value['job_title'].'</td>
                        <td>'.$value['dept_name'].'</td>
                        <td>'.$value['location'].'</td>
                        <td>'.$value['experience'].'</td>
                        <td>'.$value['no_of_pos'].'</td>
                        <td>0</td>
                        <td class="text-center">'.$value['status_all'].'</td>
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
                        <td>'.$value['rectr_id'].'</td>';
                          if($sessionid == '24'){
                            $output .= '</td><td class="oprtn">';
                            if($tab == "all_tab"){
                              if(($value['sts'] == '1') && ($value['stg'] == '0')){
                                $output .= '<a href="view_cancel_manpwr_recruiter.php?id='.$value['manpwr_req_id'].'" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Cancel</b></a>';
                                $output .= '<a href="view_reassign_manpwr_recruiter.php?id='.$value['manpwr_req_id'].'" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ReAssign</b></a></td></tr>';
                              } else {
                                $output .= '<a href="view_manage_cancel_assignment.php?id='.$value['manpwr_req_id'].'" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><b><i class="fa-solid fa-eye"></i> VIEW</b></a>';
                              }
                            }
                            else {
                              if($pageName == "assn_mng" && $tab != "all_tab" && $value['sts'] != '3'){
                                $output .= '<a href="view_manage_cancel_assignment.php?id='.$value['manpwr_req_id'].'" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><b><i class="fa-solid fa-eye"></i> VIEW</b></a></td></tr>';
                              }else if($pageName == "assn_mng" && $value['cancel_by'] == $sessionid && $value['sts'] == '3'){
                                $output .= '<a href="view_cancel_manpwr_recruiter.php?id='.$value['manpwr_req_id'].'" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Recheck</b></a></td></tr>';
                              }
                            }
                          } else {
                            $output .= '</td><td class="oprtn"><a href="view_manage_cancel_assignment.php?id='.$value['manpwr_req_id'].'" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><b><i class="fa-solid fa-eye"></i> VIEW</b></a></td></tr>';
                          }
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



