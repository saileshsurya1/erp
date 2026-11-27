<?php
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == ""){ session_start(); }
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
$mstr_id = $_POST['mstr_id'];

$sql = mysqli_query($con, "SELECT `id`, `status` FROM `hr_mstr_deductions` WHERE id='$mstr_id'");
$mstr_data = mysqli_fetch_object($sql);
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
            $stage_no=$fetch->approval_stage;
            $stat = $fetch->approval_status;
            $created_by = $fetch->raise_prsn;
            $url = "hr/deduction_new/mng_deduction_statement.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $table = "hr_deduction_history";
            $fieldname = "dedctn_id";
            $refid = '"'.$fetch->uniqueid.'"';
            $refcolmn = "approval_status";
            $getfield = "stage_remark";
            $deptid = getdeptid($con, $created_by);
            $creator_name = $fetch->fullname;
            $prj_id=$subprj_id=$requestamt='';
            //$approver =  checkbutton($con, $menuid, $stage_no, $stat, "", "", $deptid, "", "", "", "", "", "", $created_by);
            $approver=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$deptid,$requestamt,$created_by);

                //for status...
                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                }

                $project_id=$subproj_id=$request_amount='';
                if(($stat == '0') || ($stat == '2')){
                    $url = 'hr/deduction_new/mng_deduction_statement.php';
                    $menuid = getMenuById($con,$url);
                    $dept_id = getdeptid($con,$created_by);
                    $project_id = $subproj_id = $request_amount = '';
                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$dept_id,$request_amount,$created_by);
                }else {
                    $data = statuswithother($con,'hr_monthly_deduction_test','id', $fetch->id, $stat,'approve_by');
                }
                //for data fetching...

                $date1 = $fetch->month;
                $year = date('Y', strtotime($date1));

                $date2 = $fetch->month;
                $month = date('F', strtotime($date2));

                $organisation = $fetch->organisation;
                $lname = $fetch->lname;

                $chkempno = mysqli_query($con, "SELECT COUNT(*) AS empno, SUM(amount) AS sumamount, SUM(rchk_amount) AS sumrchkamount, SUM(verified_amount) AS sumverifiedamount, SUM(appr_amount) AS sumappramount FROM hr_monthly_deduction_list_test WHERE uniqueid='$fetch->uniqueid'");
                $chkempnoors = mysqli_fetch_object($chkempno);
                $no_of_emp = $chkempnoors->empno;

                $created_on = date('d-m-Y g:i A', strtotime($fetch->ddctn_date));

                if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount != '0.00') {
                  $amount = $chkempnoors->sumverifiedamount;
                } else if (($fetch->approval_status == '2' || $fetch->approval_status == '4' || $fetch->approval_status == '6') && $chkempnoors->sumverifiedamount == '0.00') {
                  $amount = $chkempnoors->sumamount;
                } else if($fetch->approval_status == '0' && $chkempnoors->sumverifiedamount == '0.00'){
                  $amount = $chkempnoors->sumamount;
                } else if ($fetch->approval_status == '1' && $chkempnoors->sumverifiedamount != '0.00') {
                  $amount = $chkempnoors->sumverifiedamount;
                } else if ($fetch->approval_status == '1' && $chkempnoors->sumamount != '0.00') {
                  $amount = $chkempnoors->sumamount;
                } else if ($fetch->approval_status == '2' && $chkempnoors->sumverifiedamount == '0.00') {
                  $amount = $chkempnoors->sumappramount;
                } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount != '0.00') {
                  $amount = $chkempnoors->sumrchkamount;
                } else if ($fetch->approval_status == '3' && $chkempnoors->sumrchkamount == '0.00') {
                  $amount = '0';
                } else {
                  $amount = $chkempnoors->sumamount;
                }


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
                         //print_r($approver);exit;

          if ($tab == "pending_tab"){
            $approvers_array = explode(",", $approver);
            if (in_array($sessionid, $approvers_array) ) {
              $all_prj_arr[] = array(
                  "slno"=>$i,
                  "year"=>$year,
                  "month"=>$month,
                  "organisation"=>$organisation,
                  "lname"=>$lname,
                  "no_of_emp"=>$no_of_emp,
                  "amount"=>$amount,
                  "creator_name"=>$creator_name,
                  "created_on"=>$created_on,
                  "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                  "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                  "action_html_all" =>'<a href="' . SITE_URL . '/basic/hr/deduction_new/approve_deduction.php?month=' . $fetch->month . '&org=' . $fetch->org_id . '&loc=' . $fetch->loc_id . '&ddoc_type=' . $fetch->deduction_id . '&stage=' . $stage_no . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b><i class="fa-solid fa-eye"></i> View</b></a>',
              );
              $i++;
            }

          } elseif($tab == "rchk_tab") {
              $all_prj_arr[] = array(
                  "slno"=>$i,
                  "year"=>$year,
                  "month"=>$month,
                  "organisation"=>$organisation,
                  "lname"=>$lname,
                  "no_of_emp"=>$no_of_emp,
                  "amount"=>$amount,
                  "created_on"=>$created_on,
                  "creator_name"=>$creator_name,
                  "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                  "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                  "action_html_all" => ($fetch->raise_prsn == $_SESSION['ERP_SESS_ID']) ?
                      '<a href="' . SITE_URL . '/basic/hr/deduction_new/actionpg_monthly_deduction.php?month=' . $fetch->month . '&org=' . $fetch->org_id . '&loc=' . $fetch->loc_id . '&ddoc_type=' . $fetch->deduction_id . '" style="text-decoration:none;" class="btn btn-success btn-xs"><b><i class="fa-solid fa-edit"></i> Edit</b></a> <a href="' . SITE_URL . '/basic/hr/deduction_new/view_monthly_deduction_details.php?month=' . $fetch->month . '&org=' . $fetch->org_id . '&loc=' . $fetch->loc_id . '&ddoc_type=' . $fetch->deduction_id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b><i class="fa-solid fa-eye"></i> View</b></a>' :
                      '' .
                      '<a href="' . SITE_URL . '/basic/hr/deduction_new/view_monthly_deduction_details.php?month=' . $fetch->month . '&org=' . $fetch->org_id . '&loc=' . $fetch->loc_id . '&ddoc_type=' . $fetch->deduction_id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b><i class="fa-solid fa-eye"></i> View</b></a>',
              );
              $i++;
          }else {
              $all_prj_arr[] = array(
                  "slno"=>$i,
                  "year"=>$year,
                  "month"=>$month,
                  "organisation"=>$organisation,
                  "lname"=>$lname,
                  "no_of_emp"=>$no_of_emp,
                  "amount"=>$amount,
                  "creator_name"=>$creator_name,
                  "created_on"=>$created_on,
                  "status_all" => '<span class="badgepending" style="' . $st_style . '">' . $status . '</span>',
                  "data_all" => '<span style="' . $stg_cl . '"><b>' . $data . '</b></span>',
                  "action_html_all" => ($pageName == 'ddctn_aprval') ?
                      '<a href="' . SITE_URL . '/basic/hr/deduction_new/approve_deduction.php?month=' . $fetch->month . '&org=' . $fetch->org_id . '&loc=' . $fetch->loc_id . '&ddoc_type=' . $fetch->deduction_id . '&stage=' . $stage_no . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b><i class="fa-solid fa-eye"></i> View</b></a>' :
                      '' .
                      '<a href="' . SITE_URL . '/basic/hr/deduction_new/view_monthly_deduction_details.php?month=' . $fetch->month . '&org=' . $fetch->org_id . '&loc=' . $fetch->loc_id . '&ddoc_type=' . $fetch->deduction_id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b><i class="fa-solid fa-eye"></i> View</b></a>',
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
          $output .='<tr>
                        <td>'.$sl.'</td>
                        <td>'.$value['year'].'</td>
                        <td>'.$value['month'].'</td>
                        <td>'.$value['organisation'].'</td>
                        <td>'.$value['lname'].'</td>
                        <td>'.$value['no_of_emp'].'</td>
                        <td>'.$value['amount'].'</td>
                        <td>'.$value['creator_name'].'</td>
                        <td>'.$value['created_on'].'</td>
                        <td class="text-center">'.$value['status_all'].'</td><td>';
                            if ($stat == '0') {
                              $output .= '<span style="color:#cf8e09"><b>'.$value['data_all'].'</b></span>';

                            } elseif ($stat == '6') {
                              $output .= '<span style="color:#ed063ed6"><b>'.$value['data_all'].'</b></span>';

                            } elseif ($stat == '3') {
                              $output .= '<span style="color:#a74402"><b>'.$value['data_all'].'</b></span>';

                            } elseif ($stat == '1') {
                               $output .= '<span style="color:#419f0f"><b>'.$value['data_all'].'</b></span>';

                            } else {
                              $output .= '<span style="color:#696cff"><b>'.$value['data_all'].'</b></span>';
                            }
                         $output .= '</td>';
                            if($mstr_data->status == '1'){
                              $output .= '<td class="side oprtn">'.$value['action_html_all'].'</td>';
                            }
                    $output .= '</tr>';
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



