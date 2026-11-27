<?php
require_once('../../config.php');
require_once('../../auth.php');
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

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);

$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";
if ($pageName == "loan_sanction") {
      $url = "finance/loan_sanction/loansanction.php";
      $menuid = getMenuById($con, $url);

      if ($total_data > 0) {
            $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                  $stat = $fetch->finaldd_status;
                  $stage_no = $fetch->stage_no;
                  $table = "fin_loan_sanction_history_details";
                  $fieldname = "loan_sanc_id";
                  $refid = $fetch->id;
                  $refcolmn = "check_status";
                  $empid = $fetch->created_by;
                  $deptid = getdeptid($con, $empid);
                  $approver_array = [];
                  $project_id = '';
                  $subproj_id = '';
                  $request_amount = '';
                  $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                  $approver_array[] = $employeeid;
                  $getfield_id ="created_by";
                  $stagenocol = "stage_num";
                  $statuscol = "check_status";
                  $tblid = 'id';
                  /* function to get status */
                  $getfield = "remark";
                  $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  $color = 'color:green';

                  /* function to get next approver */
                  if ($stat == 1) {
                        $data = statuswithother($con, 'fin_loan_sanction_history_details', 'loan_sanc_id', $fetch->id, $stat, 'created_by');
                        $badgeClass = 'badgeapproved';
                        $bgColor = '#4ee1043d';
                        $fontColor = '#419f0f';
                        $color1 = 'primary';
                    } elseif ($stat == 0 || $stat == 2) {
                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid,$table, $fieldname, 'created_by', "check_status", "id",$refid, 'stage_num');
                         
                        $badgeClass = 'badgepending';
                        $bgColor = '#fbb10f3d';
                        $fontColor = '#cf8e09';
                        $color1 = '#e8a807';
                    } elseif ($stat == 6) {
                        $data = statuswithother($con, 'fin_loan_sanction_history_details', 'loan_sanc_id', $fetch->id, $stat, 'created_by');
                        $badgeClass = 'badgecancelled';
                        $bgColor = '#f5c0cd';
                        $fontColor = '#ed063ed6';
                        $color1 = 'red';
                    }
                    elseif ($stat == 4) {
                        $data = statuswithother($con, 'fin_loan_sanction_history_details', 'loan_sanc_id', $fetch->id, $stat, 'created_by');
                        $badgeClass = 'badgereview';
                        $bgColor = '#e7e7ff';
                        $fontColor = '#696cff';
                        $color1 = 'blue';
                    }
                    elseif ($stat == 3) {
                        $data = statuswithother($con, 'fin_loan_sanction_history_details', 'loan_sanc_id', $fetch->id, $stat, 'created_by');
                        $badgeClass = 'badgereview';
                        $bgColor = '#ffbe93';
                        $fontColor = '#a74402';
                        $color1 = '#fc5603';
                  }
                  
                  $cron_time_sql = mysqli_query($con, "SELECT created_at FROM `fin_loan_sanction` WHERE `id` = $fetch->id");
                  $fetch_time = mysqli_fetch_object($cron_time_sql);
                  if ($fetch_time) {
                      $dt = $fetch_time->created_at;
                      $dateformat = getdateformat($con); 
                      $dts = date($dateformat, strtotime($dt));
                      $your_array = explode(" ", $dt);
                  }
                  
                  if ($pg_type == 'pending') {

                        $loan_date = $fetch->do_sanc;
                        $loan_datefomat = getdateformat($con); //D-M-Y
                        $do_loan_dt = date($loan_datefomat, strtotime($loan_date));

                        $exp_loan_date = $fetch->do_exp;
                        $exp_loan_datefomat = getdateformat($con); //D-M-Y
                        $exp_loan_dt = date($exp_loan_datefomat, strtotime($exp_loan_date));

                        $rate = number_format($fetch->sanc_amt, 2);
                        $org = $fetch->org_id;
                        if($org != ''){
                              $organ = $fetch->org_id;
                              $org_sql = mysqli_query($con, "select organisation from prj_organisation where id = '$organ'");
                              $fetch_org = mysqli_fetch_object($org_sql);
                              $org_name = $fetch_org->organisation;
                        }else {
                              $org_name = "Organisation Not Available";
                        }

                        if ($fetch->fin_inst_type == 'Bank') {
                              $bnkid = $fetch->bank_nbfc_id;
                              if($bnkid){
                              $bnkqr = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$bnkid'");
                              $fthbnk = mysqli_fetch_object($bnkqr);
                              $inst_nm = $fthbnk->bankname;
                              }else{
                              $inst_nm = "Not Available";
                              }
                        } else {
                              $nbfcid = $fetch->bank_nbfc_id;
                              if($nbfcid){
                              $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'");
                              $fthnbfc = mysqli_fetch_object($nbfcqr);
                              $inst_nm = $fthnbfc->nbfcname;
                              }else{
                              $inst_nm = "Not Available";
                              }
                        }
                        if($fetch->letter_no){
                              $letter_no = $fetch->letter_no;
                        }else{
                              $letter_no = "Not Available";
                        }

                        if($fetch->branch_name){
                              $br_nm = $fetch->branch_name;
                        }else{
                              $br_nm = "Not Available";
                        }

                        if($fetch->fin_inst_type){
                              $br_type = $fetch->fin_inst_type;
                        }else{
                              $br_type = "Not Available";
                        }

                        $approver_values = explode(',', $approver_array[0]);
                        if (in_array($sessionid, $approver_values)) {
                              $output .= '<tr>';
                              $output .= '
                                    <td class="text-center">' . $i . '</td>';
                              $output .= '<td class="text-center">' . $org_name  . '</td>
                                    <td class="text-center">' . $fetch->sanc_id . '</td>
                                    <td class="text-center">' . $letter_no. '</td>
                                    <td class="text-center">' . $inst_nm . '</td>
                                    <td class="text-center">' . $br_nm . '</td>
                                    <td class="text-center">' . $br_type . '</td>
                                    <td class="text-center">' . 'Rs '. $rate . '</td>
                                    <td class="text-center">' . $do_loan_dt . '</td>
                                    <td class="text-center">' . $exp_loan_dt. '</td>
                                    <td class="text-center">' . $fetch->fullname. '</td>
                                    <td class="text-center">' . $dts." ".$your_array[1] . '</td>
                                    <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>
                                    <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>
                                    <td class="text-center">';

                              if (($fetch->finaldd_status == '0' || $fetch->finaldd_status == '3') && $fetch->created_by == $sessionid) {
                                    $output .= '<a href="edit_loan_limit.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                              }
                              $output .= '<a href="viewloanlimit.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';
                              $output .= '</td>
                                    </tr>';
                              $i++;
                        }
                  } else {
                        $loan_date = $fetch->do_sanc;
                        $loan_datefomat = getdateformat($con); //D-M-Y
                        $do_loan_dt = date($loan_datefomat, strtotime($loan_date));

                        $exp_loan_date = $fetch->do_exp;
                        $exp_loan_datefomat = getdateformat($con); //D-M-Y
                        $exp_loan_dt = date($exp_loan_datefomat, strtotime($exp_loan_date));

                        $rate = number_format($fetch->sanc_amt, 2);
                        $org = $fetch->org_id;
                        if($org != ''){
                              $organ = $fetch->org_id;
                              $org_sql = mysqli_query($con, "select organisation from prj_organisation where id = '$organ'");
                              $fetch_org = mysqli_fetch_object($org_sql);
                              $org_name = $fetch_org->organisation;
                        }else {
                              $org_name = "Organisation Not Available";
                        }

                        if ($fetch->fin_inst_type == 'Bank') {
                              $bnkid = $fetch->bank_nbfc_id;
                              if($bnkid){
                              $bnkqr = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$bnkid'");
                              $fthbnk = mysqli_fetch_object($bnkqr);
                              $inst_nm = $fthbnk->bankname;
                              }else{
                              $inst_nm = "Not Available";
                              }
                        } else {
                              $nbfcid = $fetch->bank_nbfc_id;
                              if($nbfcid){
                              $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'");
                              $fthnbfc = mysqli_fetch_object($nbfcqr);
                              $inst_nm = $fthnbfc->nbfcname;
                              }else{
                              $inst_nm = "Not Available";
                              }
                        }
                        if($fetch->letter_no){
                              $letter_no = $fetch->letter_no;
                        }else{
                              $letter_no = "Not Available";
                        }

                        if($fetch->branch_name){
                              $br_nm = $fetch->branch_name;
                        }else{
                              $br_nm = "Not Available";
                        }

                        if($fetch->fin_inst_type){
                              $br_type = $fetch->fin_inst_type;
                        }else{
                              $br_type = "Not Available";
                        }

                        $output .= '<tr>';
                        $output .= '
                              <td class="text-center">' . $i . '</td>';
                        $output .= '<td class="text-center">' . $org_name   . '</td> 
                              <td class="text-center">' . $fetch->sanc_id . '</td>
                              <td class="text-center">' . $letter_no. '</td>
                              <td class="text-center">' . $inst_nm . '</td>
                              <td class="text-center">' . $br_nm . '</td>
                              <td class="text-center">' . $br_type . '</td>
                              <td class="text-center">' . 'Rs '. $rate . '</td>
                              <td class="text-center">' . $do_loan_dt . '</td>
                              <td class="text-center">' . $exp_loan_dt. '</td>
                              <td class="text-center">' . $fetch->fullname . '</td>
                              <td class="text-center">' . $dts." ".$your_array[1] . '</td>
                              <td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>
                              <td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>
                              <td class="text-center">';
                              if (($fetch->finaldd_status == '0' || $fetch->finaldd_status == '3') && $fetch->created_by == $sessionid) {
                                    $output .= '<a href="edit_loan_limit.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                              }else if($fetch->finaldd_status == '1' && $fetch->do_exp < date("Y-m-d") &&  $fetch->created_by == $sessionid && $fetch->is_renew != '1'){
                                          $output .= '<a href="renewloanlimit.php?id=' . $fetch->id .' " class="btn btn-primary btn-xs mb-1 mr-1" style="text-decoration:none;"><b>Renew</b></a>';
                              }
                        $output .= '<a href="viewloanlimit.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i><b>View</b></a>';
                        $output .= '</td>
                              </tr>';
                        $i++;
                  }
            }
      } else {
            $noRes = "No Records Found";
            $output .= '<tr>';

            $output .= '<td class="text-center" colspan="15">' . $noRes . '</td>
      
                  </tr>';
      }
}
//Pagination 
if ($pg_type == 'pending') {

      $end = $limit * $page;
      $string = "Showing " . $start . " to " . $end . " of " . $pcount . " entries";
      $total_data = $pcount;
} else {
      $end = $limit * $page;
      $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
}


$output1 .= '
      <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
      <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
          <div class="pagination-container">
              <nav>
                  <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$sr_flink = '';
$sa_llink = '';
$previous_link = '';
$next_link = '';
$page_link = '';
$range = 2; // Number of pages to show before and after the current page

if ($total_links > ($range * 2)) {
      if ($page < $range + 1) {
            for ($count = 1; $count <= ($range * 2); $count++) {
                  $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
      } else {
            $end_limit = $total_links - $range;
            if ($page > $end_limit) {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                        $page_array[] = $count;
                  }
            } else {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $page - $range; $count <= $page + $range; $count++) {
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
                  $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                  $sr_flink = '<li class="page-item disabled"> <a class="page-link" href="#">First</a></li>';
                  $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            }
            $next_id = $page_array[$count] + 1;

            if ($next_id >= $total_links) {
                  $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                  $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {
                  $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                  $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
      } else {
            if ($page_array[$count] == '...') {
                  $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } else {
                  $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
                  $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
      }
}

$output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
$output1 .= '</ul>
        </nav>
    </div>
</div>';


$response["tbl"] = $output;

//If any page you don't want to show pagination
if ($pageName == " ") {
      $response["pgHtml"] = '';
} else {
      $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>